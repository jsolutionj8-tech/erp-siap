
<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
 
class Email {
    public function Email() {
        require_once('PHPMailer/swift_required.php');
    }
}