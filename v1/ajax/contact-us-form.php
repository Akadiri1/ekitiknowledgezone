<?php


$request_headers = getallheaders();
if($_SERVER['REQUEST_METHOD'] !=="POST"){
   http_response_code(502);
   die;
}

if( !in_array($request_headers['Host'],["mckodev.com.ng","192.168.33.23","bizup.abb","Mckodev.attendout.com"]) ){
  http_response_code(502);
  die;
}


$json = file_get_contents('php://input');

// Converts it into a PHP object
$data = json_decode($json,true);
// die(var_dump($data));

$result = [];

// print_r($data);
// die;

extract($data);



$subject = "Contact - Mckodev";
$to = $email;

$userMessage = "Dear $name, We are glad to receive your message, we'll get in touch with you soonest.";




try {

require APP_PATH.'/phpm/PHPMailerAutoload.php';

// If necessary, modify the path in the require statement below to refer to the
// location of your Composer autoload.php file.
// require 'phpm/PHPMailerAutoload.php';


// Instantiate a new PHPMailer
$mail = new PHPMailer;

// Tell PHPMailer to use SMTP
$mail->isSMTP();

// Replace sender@example.com with your "From" address.
// This address must be verified with Amazon SES.
$mail->setFrom($site_email, $site_name);
$mail->AddReplyTo($site_email, $site_name);

// Replace recipient@example.com with a "To" address. If your account
// is still in the sandbox, this address must be verified.
// Also note that you can include several addAddress() lines to send
// email to multiple recipients.
$mail->addAddress($to);

// Replace smtp_username with your Amazon SES SMTP user name.
$mail->Username = $site_email;

// Replace smtp_password with your Amazon SES SMTP password.
$mail->Password = $site_email_password;
 // die(var_dump($mail->Password));

// Specify a configuration set. If you do not want to use a configuration
// set, comment or remove the next line.
// $mail->addCustomHeader('X-SES-CONFIGURATION-SET', 'ConfigSet');

// If you're using Amazon SES in a region other than US West (Oregon),
// replace email-smtp.us-west-2.amazonaws.com with the Amazon SES SMTP
// endpoint in the appropriate region.
$mail->Host = $site_email_smtp_host;

// The subject line of the email
$mail->Subject = $subject;

// The HTML-formatted body of the email
$mail->Body = $userMessage;




// Tells PHPMailer to use SMTP authentication
$mail->SMTPAuth = true;
// $mail->SMTPDebug = 3;

// Enable TLS encryption over port 587
$mail->SMTPSecure = $site_email_smtp_secure_type;
$mail->Port = $site_email_smtp_port;

// Tells PHPMailer to send HTML-formatted email
$mail->isHTML(true);

// The alternative email body; this is only displayed when a recipient
// opens the email in a non-HTML email client. The \r\n represents a
// line break.
$mail->AltBody = "Do not send a reply to this mail";



$mail2admin = new PHPMailer;

// Tell PHPMailer to use SMTP
$mail2admin->isSMTP();

// Replace sender@example.com with your "From" address.
// This address must be verified with Amazon SES.
$mail2admin->setFrom($site_email, $site_name);
$mail2admin->AddReplyTo($to);

// Replace recipient@example.com with a "To" address. If your account
// is still in the sandbox, this address must be verified.
// Also note that you can include several addAddress() lines to send
// email to multiple recipients.
$mail2admin->addAddress($site_email);

// Replace smtp_username with your Amazon SES SMTP user name.
$mail2admin->Username = $site_email;

// Replace smtp_password with your Amazon SES SMTP password.
$mail2admin->Password = $site_email_password;
 // die(var_dump($mail2admin->Password));

// Specify a configuration set. If you do not want to use a configuration
// set, comment or remove the next line.
// $mail2admin->addCustomHeader('X-SES-CONFIGURATION-SET', 'ConfigSet');

// If you're using Amazon SES in a region other than US West (Oregon),
// replace email-smtp.us-west-2.amazonaws.com with the Amazon SES SMTP
// endpoint in the appropriate region.
$mail2admin->Host = $site_email_smtp_host;

// The subject line of the email
$mail2admin->Subject = $subject;

// The HTML-formatted body of the email
$mail2admin->Body = "<h3>Welcome</h3>
     <img src='https://reformersafrica.org/img.jpg'>
     <p>Message from Mckodev Tech Lab </p>";

 if (isset($name) && !empty($name)) {
     $mail2admin->Body.="<p>Name: ".$name."</p>";
 }
 if (isset($email) && !empty($email)) {
     $mail2admin->Body.="<p>Email: ".$email."</p>";
 }
 if (isset($message) && !empty($message)) {
     $mail2admin->Body.="<p>Message: ".$message."</p>";
 }



// Tells PHPMailer to use SMTP authentication
$mail2admin->SMTPAuth = true;
// $mail2admin->SMTPDebug = 3;

// Enable TLS encryption over port 587
$mail2admin->SMTPSecure = $site_email_smtp_secure_type;
$mail2admin->Port = $site_email_smtp_port;

// Tells PHPMailer to send HTML-formatted email
$mail2admin->isHTML(true);

// The alternative email body; this is only displayed when a recipient
// opens the email in a non-HTML email client. The \r\n represents a
// line break.
$mail2admin->AltBody = "Do not send a reply to this mail";

if($mail->send() && $mail2admin->send()) {

  $result['success'] = "Message Sent Successfully, we'll get in touch with you soonest.";
}else{

  $result['failed'] = "Sorry, an error occured, please try again.";

}

} catch (\Exception $e) {
  // echo $e->getMessage;
  $result['failed'] = "Sorry, an error occured, please try again.";

}



$result = json_encode($result);
echo $result;

 ?>
