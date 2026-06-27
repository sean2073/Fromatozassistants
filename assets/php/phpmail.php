<?php
echo "I'm in the phpmail php file.";
// Import PHPMailer classes into the global namespace
// These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '/home/seabyf/PHPMailer/src/Exception.php';
require '/home/seabyf/PHPMailer/src/PHPMailer.php';
require '/home/seabyf/PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);                              // Passing `true` enables exceptions
try {
    //Server settings
    $mail->SMTPDebug = 2;                                 // Enable verbose debug output
    $mail->isSMTP();                                      // Set mailer to use SMTP
    $mail->Host = 'smtp.dreamhost.com';                  // Specify main and backup SMTP servers
    $mail->SMTPAuth = true;                               // Enable SMTP authentication
    $mail->Username = 'info@mtolivebaptistchurch.net' ;      // SMTP username
    $mail->Password = 'mobc2020';                           // SMTP password
    $mail->SMTPSecure = 'ssl';                            // Enable SSL encryption, TLS also accepted with port 465
    $mail->Port = 465;                                    // TCP port to connect to

    //Recipients
    $mail->setFrom('info@mtolivebaptistchurch.net', 'Contact Form');          //This is the email your form sends From
    $mail->addAddress('froma2zassistants@gmail.com', 'thatbrowngurl@gmail.com'); // Add a recipient address
    $mail->addAddress('thatbrowngurl@gmail.com');               // Name is optional
   // $mail->addReplyTo({$_POST['userEmail-address']});
   $mail->addReplyTo($_POST['userEmail-address']);
    //$mail->addCC('cc@example.com');
    //$mail->addBCC('bcc@example.com');

    //Attachments
    //$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
    //$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name

    //Content
    $mail->isHTML(true);                                  // Set email format to HTML
    $mail->Subject = 'Interest in booking a discovery call from fromatozassistants.com';
  //  $mail->Body    = 'Body text goes here';
     $mail->Body = <<<EOT
<strong>Email: </strong>{$_POST['userEmail-address']}
 <br>
<strong>Name:</strong> {$_POST['name']}
<br>
<strong>Company:</strong> {$_POST['company-name']}
<br>
<strong>Services:</strong> {$_POST['services']}
<br>
<strong>Role:</strong> {$_POST['role']}
<br>
<strong>Help:</strong> {$_POST['help']}

EOT;
    //$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo 'Message could not be sent.';
    echo 'Mailer Error: ' . $mail->ErrorInfo;
}
?>