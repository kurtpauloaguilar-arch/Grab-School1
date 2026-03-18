<?php
/**
 * PHPMailer SMTP class (minimal, based on PHPMailer 6.x).
 * This is included to enable SMTP on XAMPP without Composer.
 * @license https://www.gnu.org/licenses/lgpl-2.1.html GNU Lesser General Public License
 */

namespace PHPMailer\PHPMailer;

class SMTP
{
    const VERSION = '6.9.1';
    const CRLF = "\r\n";
    const DEFAULT_PORT = 25;

    const DEBUG_OFF = 0;
    const DEBUG_CLIENT = 1;
    const DEBUG_SERVER = 2;
    const DEBUG_CONNECTION = 3;
    const DEBUG_LOWLEVEL = 4;

    public $do_debug = self::DEBUG_OFF;
    public $Debugoutput = 'echo';
    public $Timeout = 300;
    public $Timelimit = 300;
    public $smtp_transaction_id_patterns = [
        'exim' => '/[\d]{3} OK id=(.*)/',
        'sendmail' => '/[\d]{3} 2\.0\.0 (.*) Message/',
        'postfix' => '/[\d]{3} 2\.0\.0 Ok: queued as (.*)/',
        'qmail' => '/[\d]{3} accepted message qp (.*)/',
        'sendgrid' => '/[\d]{3} Ok: queued as (.*)/',
    ];

    protected $smtp_conn;
    protected $error = ['error' => '', 'detail' => '', 'smtp_code' => '', 'smtp_code_ex' => ''];
    protected $helo_rply = null;
    protected $server_caps = null;
    protected $last_reply = '';

    public function __construct()
    {
    }

    public function connect($host, $port = null, $timeout = 30, $options = [])
    {
        static $streamok;
        if (null === $streamok) {
            $streamok = function_exists('stream_socket_client');
        }

        $this->setTimeout($timeout);
        $port = (int)($port ?: self::DEFAULT_PORT);
        $errno = 0;
        $errstr = '';

        if ($streamok) {
            $this->smtp_conn = @stream_socket_client(
                $host . ':' . $port,
                $errno,
                $errstr,
                $timeout,
                STREAM_CLIENT_CONNECT,
                stream_context_create($options)
            );
        } else {
            $this->smtp_conn = @fsockopen($host, $port, $errno, $errstr, $timeout);
        }

        if (!$this->smtp_conn) {
            $this->setError('Failed to connect to server', $errstr, (string)$errno, '');
            return false;
        }

        stream_set_timeout($this->smtp_conn, $this->Timeout);
        $announce = $this->get_lines();
        return (bool)preg_match('/^2\d\d/', $announce);
    }

    public function startTLS()
    {
        if (!$this->sendCommand('STARTTLS', 'STARTTLS', 220)) {
            return false;
        }
        $crypto_method = STREAM_CRYPTO_METHOD_TLS_CLIENT;
        if (defined('STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT')) {
            $crypto_method |= STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT;
        }
        $result = @stream_socket_enable_crypto($this->smtp_conn, true, $crypto_method);
        return (bool)$result;
    }

    public function authenticate($username, $password, $authtype = null, $realm = '', $workstation = '', $oauth = null)
    {
        if (!$this->server_caps) {
            $this->setError('Authentication requires EHLO/HELO first');
            return false;
        }
        if (!isset($this->server_caps['AUTH'])) {
            $this->setError('Server does not support authentication');
            return false;
        }

        $auth_mechanisms = array_map('strtoupper', $this->server_caps['AUTH']);
        $authtype = $authtype ? strtoupper($authtype) : '';

        if ($authtype === '' || !in_array($authtype, $auth_mechanisms, true)) {
            // prefer LOGIN then PLAIN
            if (in_array('LOGIN', $auth_mechanisms, true)) {
                $authtype = 'LOGIN';
            } elseif (in_array('PLAIN', $auth_mechanisms, true)) {
                $authtype = 'PLAIN';
            } else {
                $this->setError('No supported authentication mechanism found');
                return false;
            }
        }

        switch ($authtype) {
            case 'PLAIN':
                if (!$this->sendCommand('AUTH', 'AUTH PLAIN ' . base64_encode("\0" . $username . "\0" . $password), 235)) {
                    return false;
                }
                return true;
            case 'LOGIN':
                if (!$this->sendCommand('AUTH', 'AUTH LOGIN', 334)) {
                    return false;
                }
                if (!$this->sendCommand('USER', base64_encode($username), 334)) {
                    return false;
                }
                if (!$this->sendCommand('PASS', base64_encode($password), 235)) {
                    return false;
                }
                return true;
        }

        $this->setError('Unsupported authentication mechanism: ' . $authtype);
        return false;
    }

    public function hello($host = '')
    {
        $this->server_caps = null;
        $this->helo_rply = null;
        if ($host === '') {
            $host = 'localhost';
        }
        // Try EHLO first
        if ($this->sendHello('EHLO', $host)) {
            return true;
        }
        // Fallback to HELO
        return $this->sendHello('HELO', $host);
    }

    protected function sendHello($hello, $host)
    {
        if (!$this->sendCommand($hello, $hello . ' ' . $host, 250)) {
            return false;
        }
        $this->helo_rply = $this->last_reply;
        if ($hello === 'EHLO') {
            $this->parseHelloFields($this->helo_rply);
        }
        return true;
    }

    protected function parseHelloFields($data)
    {
        $this->server_caps = [];
        $lines = explode(self::CRLF, trim($data));
        array_shift($lines); // remove first line
        foreach ($lines as $line) {
            if ($line === '') {
                continue;
            }
            $line = preg_replace('/^\d{3}[ -]/', '', $line);
            $parts = preg_split('/\s+/', $line);
            $cap = strtoupper(array_shift($parts));
            $this->server_caps[$cap] = $parts ?: true;
        }
    }

    public function mail($from)
    {
        return $this->sendCommand('MAIL FROM', 'MAIL FROM:<' . $from . '>', 250);
    }

    public function recipient($to)
    {
        return $this->sendCommand('RCPT TO', 'RCPT TO:<' . $to . '>', [250, 251]);
    }

    public function data($msg_data)
    {
        if (!$this->sendCommand('DATA', 'DATA', 354)) {
            return false;
        }
        $msg_data = str_replace(["\r\n", "\r"], "\n", $msg_data);
        $lines = explode("\n", $msg_data);
        foreach ($lines as $line) {
            if (isset($line[0]) && $line[0] === '.') {
                $line = '.' . $line;
            }
            $this->client_send($line . self::CRLF);
        }
        $this->client_send('.' . self::CRLF);
        $reply = $this->get_lines();
        return (bool)preg_match('/^2\d\d/', $reply);
    }

    public function quit($close_on_error = true)
    {
        $this->sendCommand('QUIT', 'QUIT', 221);
        $this->close();
        return true;
    }

    public function close()
    {
        if (is_resource($this->smtp_conn)) {
            fclose($this->smtp_conn);
        }
        $this->smtp_conn = null;
        $this->server_caps = null;
        $this->helo_rply = null;
        $this->last_reply = '';
        return true;
    }

    public function getError()
    {
        return $this->error;
    }

    protected function setError($message, $detail = '', $smtp_code = '', $smtp_code_ex = '')
    {
        $this->error = [
            'error' => $message,
            'detail' => $detail,
            'smtp_code' => $smtp_code,
            'smtp_code_ex' => $smtp_code_ex,
        ];
    }

    public function setTimeout($timeout)
    {
        $this->Timeout = (int)$timeout;
        if (is_resource($this->smtp_conn)) {
            stream_set_timeout($this->smtp_conn, $this->Timeout);
        }
    }

    public function sendCommand($command, $commandstring, $expect)
    {
        $this->client_send($commandstring . self::CRLF);
        $reply = $this->get_lines();
        $this->last_reply = $reply;

        $code = (int)substr($reply, 0, 3);
        $expectCodes = (array)$expect;
        if (!in_array($code, $expectCodes, true)) {
            $this->setError($command . ' failed', $reply, (string)$code, '');
            return false;
        }
        return true;
    }

    protected function client_send($data)
    {
        if (!is_resource($this->smtp_conn)) {
            return 0;
        }
        return fwrite($this->smtp_conn, $data);
    }

    public function get_lines()
    {
        if (!is_resource($this->smtp_conn)) {
            return '';
        }
        $data = '';
        while ($str = fgets($this->smtp_conn, 515)) {
            $data .= $str;
            if (isset($str[3]) && $str[3] === ' ') {
                break;
            }
        }
        return $data;
    }
}

