<?php
/**
 * PHPMailer Exception class.
 * PHP Version 5.5+
 * @license https://www.gnu.org/licenses/lgpl-2.1.html GNU Lesser General Public License
 */

namespace PHPMailer\PHPMailer;

class Exception extends \Exception
{
    public function errorMessage()
    {
        return $this->getMessage();
    }
}

