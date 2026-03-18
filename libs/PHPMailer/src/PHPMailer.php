<?php
/**
 * PHPMailer class (trimmed SMTP-focused implementation).
 * Enough for sending plain-text SMTP mail for this project without Composer.
 * @license https://www.gnu.org/licenses/lgpl-2.1.html GNU Lesser General Public License
 */

namespace PHPMailer\PHPMailer;

class PHPMailer
{
    const VERSION = '6.9.1';

    public $Priority = 3;
    public $CharSet = 'UTF-8';
    public $ContentType = 'text/plain';
    public $Encoding = '8bit';
    public $ErrorInfo = '';

    public $From = '';
    public $FromName = '';
    public $Subject = '';
    public $Body = '';
    public $AltBody = '';

    public $Mailer = 'mail';
    public $Host = 'localhost';
    public $Port = 25;
    public $SMTPSecure = '';
    public $SMTPAuth = false;
    public $Username = '';
    public $Password = '';

    protected $to = [];
    protected $ReplyTo = [];
    protected $smtp;

    public function __construct($exceptions = null)
    {
        // exceptions flag ignored in this trimmed build; we still throw on hard errors
    }

    public function isSMTP()
    {
        $this->Mailer = 'smtp';
    }

    public function isHTML($isHtml = true)
    {
        $this->ContentType = $isHtml ? 'text/html' : 'text/plain';
    }

    public function setFrom($address, $name = '')
    {
        $this->From = $address;
        $this->FromName = $name;
        return true;
    }

    public function addAddress($address, $name = '')
    {
        $this->to[] = [$address, $name];
        return true;
    }

    public function addReplyTo($address, $name = '')
    {
        $this->ReplyTo = [$address, $name];
        return true;
    }

    public function send()
    {
        if ($this->Mailer !== 'smtp') {
            return $this->mailSend();
        }
        return $this->smtpSend();
    }

    protected function mailSend()
    {
        $to = $this->addrListToString($this->to);
        $headers = $this->createHeader();
        $ok = @mail($to, $this->Subject, $this->Body, $headers);
        if (!$ok) {
            $this->ErrorInfo = 'mail() failed';
        }
        return $ok;
    }

    protected function smtpSend()
    {
        if (empty($this->to)) {
            throw new Exception('No recipient addresses');
        }
        if ($this->From === '') {
            throw new Exception('From address is required');
        }

        $this->smtp = new SMTP();

        $host = $this->Host;
        $port = (int)$this->Port;

        // Handle implicit SSL ("ssl") by using tls:// wrapper
        $connectHost = $host;
        if ($this->SMTPSecure === 'ssl') {
            $connectHost = 'ssl://' . $host;
        }

        if (!$this->smtp->connect($connectHost, $port, 30, [])) {
            $err = $this->smtp->getError();
            throw new Exception($err['error'] . ' ' . $err['detail']);
        }

        if (!$this->smtp->hello('localhost')) {
            $err = $this->smtp->getError();
            throw new Exception($err['error'] . ' ' . $err['detail']);
        }

        if ($this->SMTPSecure === 'tls') {
            if (!$this->smtp->startTLS()) {
                $err = $this->smtp->getError();
                throw new Exception('STARTTLS failed: ' . $err['detail']);
            }
            // Must EHLO again after STARTTLS
            if (!$this->smtp->hello('localhost')) {
                $err = $this->smtp->getError();
                throw new Exception($err['error'] . ' ' . $err['detail']);
            }
        }

        if ($this->SMTPAuth) {
            if (!$this->smtp->authenticate($this->Username, $this->Password)) {
                $err = $this->smtp->getError();
                throw new Exception('SMTP auth failed: ' . ($err['detail'] ?: $err['error']));
            }
        }

        if (!$this->smtp->mail($this->From)) {
            $err = $this->smtp->getError();
            throw new Exception('MAIL FROM failed: ' . $err['detail']);
        }

        foreach ($this->to as $addr) {
            if (!$this->smtp->recipient($addr[0])) {
                $err = $this->smtp->getError();
                throw new Exception('RCPT TO failed: ' . $err['detail']);
            }
        }

        $data = $this->createHeader() . "\r\n" . $this->normalizeBreaks($this->Body);
        if (!$this->smtp->data($data)) {
            $err = $this->smtp->getError();
            throw new Exception('DATA failed: ' . $err['detail']);
        }

        $this->smtp->quit(true);
        return true;
    }

    protected function createHeader()
    {
        $headers = [];
        $headers[] = 'Date: ' . date('r');
        $headers[] = 'From: ' . $this->formatAddress([$this->From, $this->FromName]);
        $headers[] = 'To: ' . $this->addrListToString($this->to);
        if (!empty($this->ReplyTo)) {
            $headers[] = 'Reply-To: ' . $this->formatAddress($this->ReplyTo);
        }
        $headers[] = 'Subject: ' . $this->encodeHeader($this->Subject);
        $headers[] = 'MIME-Version: 1.0';
        $headers[] = 'Content-Type: ' . $this->ContentType . '; charset=' . $this->CharSet;
        $headers[] = 'Content-Transfer-Encoding: ' . $this->Encoding;
        return implode("\r\n", $headers);
    }

    protected function addrListToString(array $list)
    {
        $parts = [];
        foreach ($list as $addr) {
            $parts[] = $this->formatAddress($addr);
        }
        return implode(', ', $parts);
    }

    protected function formatAddress(array $addr)
    {
        [$email, $name] = $addr;
        $email = trim((string)$email);
        $name = trim((string)$name);
        if ($name === '') {
            return $email;
        }
        return $this->encodeHeader($name) . ' <' . $email . '>';
    }

    protected function encodeHeader($str)
    {
        $str = (string)$str;
        // RFC 2047 for UTF-8
        if (preg_match('/[^\x20-\x7E]/', $str)) {
            return '=?' . $this->CharSet . '?B?' . base64_encode($str) . '?=';
        }
        // basic injection protection
        return str_replace(["\r", "\n"], '', $str);
    }

    protected function normalizeBreaks($text)
    {
        $text = (string)$text;
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        return str_replace("\n", "\r\n", $text);
    }
}

