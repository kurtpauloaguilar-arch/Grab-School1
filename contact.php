<?php
$pageTitle = 'Contact - Grab School';
$activePage = 'contact';
include('partials-front/menu.php');

function contact_clean(string $value): string {
    $value = trim($value);
    $value = str_replace(["\r", "\n"], ' ', $value); // prevent header injection
    return $value;
}

if (empty($_SESSION['csrf_contact'])) {
    $_SESSION['csrf_contact'] = bin2hex(random_bytes(16));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = contact_clean((string)($_POST['name'] ?? ''));
    $email = contact_clean((string)($_POST['email'] ?? ''));
    $message = trim((string)($_POST['message'] ?? ''));
    $csrf = (string)($_POST['csrf_contact'] ?? '');

    $errors = [];
    // CSRF: Enforce when both tokens exist; be lenient if session resets (common on local XAMPP setups).
    if ($csrf !== '' && !empty($_SESSION['csrf_contact']) && !hash_equals($_SESSION['csrf_contact'], $csrf)) {
        $errors[] = 'Invalid request. Please refresh the page and try again.';
    }
    if ($name === '' || mb_strlen($name) > 120) {
        $errors[] = 'Please enter your name (max 120 characters).';
    }
    if ($email === '' || mb_strlen($email) > 180 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email.';
    }
    if ($message === '' || mb_strlen($message) > 2000) {
        $errors[] = 'Please enter a message (max 2000 characters).';
    }

    if (!$errors) {
        $subject = 'New contact message from Grab School site';
        $bodyText =
            "You received a new message from the contact form:\n\n" .
            "Name: {$name}\n" .
            "Email: {$email}\n\n" .
            "Message:\n{$message}\n\n" .
            "Sent from: " . (SITEURL ?? '') . "contact.php\n";

        $sent = false;
        $sendError = '';

        // Prefer SMTP via PHPMailer (works on XAMPP). Falls back to PHP mail().
        $phpMailerBase = __DIR__ . '/libs/PHPMailer/src/';
        $smtpConfigured =
            defined('MAIL_TRANSPORT') &&
            MAIL_TRANSPORT === 'smtp' &&
            defined('MAIL_USERNAME') &&
            defined('MAIL_PASSWORD') &&
            defined('MAIL_FROM_EMAIL') &&
            MAIL_USERNAME !== '' &&
            MAIL_PASSWORD !== '' &&
            (MAIL_FROM_EMAIL !== '' || MAIL_USERNAME !== '');

        if (file_exists($phpMailerBase . 'PHPMailer.php') && $smtpConfigured) {
            try {
                require_once $phpMailerBase . 'Exception.php';
                require_once $phpMailerBase . 'PHPMailer.php';
                require_once $phpMailerBase . 'SMTP.php';

                $mail = new PHPMailer\PHPMailer\PHPMailer(true);
                $mail->isSMTP();
                $mail->Host = MAIL_HOST;
                $mail->Port = (int)MAIL_PORT;
                $mail->SMTPAuth = true;
                $mail->Username = MAIL_USERNAME;
                $mail->Password = MAIL_PASSWORD;
                if (!empty(MAIL_ENCRYPTION)) {
                    $mail->SMTPSecure = MAIL_ENCRYPTION;
                }

                $fromEmail = MAIL_FROM_EMAIL !== '' ? MAIL_FROM_EMAIL : MAIL_USERNAME;
                $fromName = MAIL_FROM_NAME !== '' ? MAIL_FROM_NAME : 'Contact Form';

                $mail->setFrom($fromEmail, $fromName);
                $mail->addAddress(CONTACT_TO_EMAIL, CONTACT_TO_NAME);

                // Use reply-to so the receiver can reply to the student
                $mail->addReplyTo($email, $name);

                $mail->Subject = $subject;
                $mail->Body = $bodyText;
                $mail->AltBody = $bodyText;
                $mail->isHTML(false);

                $sent = $mail->send();
            } catch (Throwable $e) {
                $sent = false;
                $sendError = $e->getMessage();
            }
        } else {
            // Basic fallback. Note: usually not configured on XAMPP by default.
            if (defined('MAIL_TRANSPORT') && MAIL_TRANSPORT === 'smtp' && !$smtpConfigured) {
                $sendError = 'SMTP is enabled but not configured. Please set MAIL_USERNAME, MAIL_PASSWORD (Gmail App Password), and MAIL_FROM_EMAIL in config/constants.php.';
                // Add safe diagnostics (no secrets)
                $sendError .= ' [MAIL_USERNAME=' . (defined('MAIL_USERNAME') && MAIL_USERNAME !== '' ? 'set' : 'empty');
                $sendError .= ', MAIL_PASSWORD=' . (defined('MAIL_PASSWORD') && MAIL_PASSWORD !== '' ? 'set' : 'empty');
                $sendError .= ', MAIL_FROM_EMAIL=' . (defined('MAIL_FROM_EMAIL') && MAIL_FROM_EMAIL !== '' ? 'set' : 'empty') . ']';
            }
            $headers = [];
            $headers[] = 'MIME-Version: 1.0';
            $headers[] = 'Content-Type: text/plain; charset=UTF-8';
            $headers[] = 'From: ' . (MAIL_FROM_NAME ?: 'Contact Form') . ' <' . (MAIL_FROM_EMAIL ?: 'no-reply@localhost') . '>';
            $headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
            $headers[] = 'X-Mailer: PHP/' . phpversion();

            $sent = @mail(CONTACT_TO_EMAIL, $subject, $bodyText, implode("\r\n", $headers));
            if (!$sent) {
                if ($sendError === '') {
                    $sendError = 'Mail transport is not configured on this server.';
                }
            }
        }

        if ($sent) {
            $_SESSION['contact_flash'] = ['type' => 'success', 'text' => 'Message sent successfully. We will get back to you soon.'];
            // rotate CSRF token after success
            $_SESSION['csrf_contact'] = bin2hex(random_bytes(16));
        } else {
            $msg = 'Failed to send message. Please try again later.';
            if ($sendError !== '') {
                $msg .= ' (' . $sendError . ')';
            }
            $_SESSION['contact_flash'] = ['type' => 'error', 'text' => $msg];
        }

        header('Location: contact.php');
        exit;
    } else {
        $_SESSION['contact_flash'] = ['type' => 'error', 'text' => implode(' ', $errors)];
        header('Location: contact.php');
        exit;
    }
}
?>

<section class="contact">
    <div class="container">
        <div class="section-header">
            <h2>Contact Us</h2>
        </div>

        <?php if (!empty($_SESSION['contact_flash'])): ?>
            <?php $flash = $_SESSION['contact_flash']; unset($_SESSION['contact_flash']); ?>
            <div class="card" style="margin: 12px 0; border-left: 6px solid <?php echo ($flash['type'] === 'success') ? '#22c55e' : '#ef4444'; ?>;">
                <p style="margin:0; padding: 12px 14px;">
                    <?php echo htmlspecialchars((string)$flash['text']); ?>
                </p>
            </div>
        <?php endif; ?>

        <?php if (!empty($_GET['debug_mail'])): ?>
            <div class="card" style="margin: 12px 0;">
                <p style="margin:0; padding: 12px 14px;">
                    <strong>Mail debug (safe):</strong><br>
                    MAIL_TRANSPORT=<?php echo htmlspecialchars(defined('MAIL_TRANSPORT') ? (string)MAIL_TRANSPORT : 'not defined'); ?><br>
                    MAIL_USERNAME=<?php echo (defined('MAIL_USERNAME') && MAIL_USERNAME !== '') ? 'set' : 'empty'; ?><br>
                    MAIL_PASSWORD=<?php echo (defined('MAIL_PASSWORD') && MAIL_PASSWORD !== '') ? 'set' : 'empty'; ?><br>
                    MAIL_FROM_EMAIL=<?php echo (defined('MAIL_FROM_EMAIL') && MAIL_FROM_EMAIL !== '') ? 'set' : 'empty'; ?><br>
                    CONTACT_TO_EMAIL=<?php echo htmlspecialchars(defined('CONTACT_TO_EMAIL') ? (string)CONTACT_TO_EMAIL : 'not defined'); ?><br>
                </p>
            </div>
        <?php endif; ?>

        <div class="grid three">
            <div class="card">
                <div class="food-info">
                  <a href="https://maps.app.goo.gl/8J14MMFz1fCqruSz7" target="_blank">
                    <h3>📍 Location </h3>
                    </a>
                    <p class="muted">Arellano University Juan Sumulong Campus</p>
                    
                </div>
            </div>

            <div class="card">
                <div class="food-info">
                 <a href="tel:09474309028">
                    <h3>📞 Phone</h3>
                    </a>
                    <p class="muted">09474309028</p>
                </div>
            </div>

            <div class="card">
                <div class="food-info">
                <a href="mailto:grabschool@gmail.com">
                    <h3>📧 Email</h3>
                    </a>
                    <p class="muted">grabschool3@gmail.com</p>
                </div>
            </div>
        </div>

        <div class="card" style="margin-top: 20px;">
            <h3>Send a Message</h3>
            <form class="pickup-form" method="post" action="contact.php" autocomplete="on">
                <input type="hidden" name="csrf_contact" value="<?php echo htmlspecialchars($_SESSION['csrf_contact']); ?>">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Student Name</label>
                        <input type="text" id="name" name="name" placeholder="E.g. Aguilar, Kurt" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="message">Message</label>
                    <input type="text" id="message" name="message" placeholder="Type your message..." required>
                </div>

                <button class="btn primary" type="submit">Send Message</button>
            </form>
        </div>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>

