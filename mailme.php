<?php //require_once 'includes/vendor/autoload.php';

// Create the Transport
$transport = (new Swift_SmtpTransport('hgws12.win.hostgator.com', 465, 'ssl'))
  ->setUsername('admin@pgschool.elizadeuniversity.edu.ng')
  ->setPassword('ElizadeAdmin_666')
;

// Create the Mailer using your created Transport
$mailer = new Swift_Mailer($transport);
$body = '<!DOCTYPE html>
    <html lang="en">
    <body>
      <div class="wrapper">
        <p>Congratulations!! Welcome to <b>ELIZADE UNIVERSITY POSTGRADUATE PORTAL</b><br/>
        <p>Your account has been created successfully, you can login with your credentials 
        after you have verify your email address by pressing the url below:.</p>
        <a href="https://pgschool.elizadeuniversity.edu.ng/login.php">Verify Your Email Address!</a>
      </div>
    </body>

    </html>';
// Create a message
$message = (new Swift_Message('Elizade Verification'))
  ->setFrom(['admin@pgschool.elizadeuniversity.edu.ng' => 'ELIZADE'])
  ->setTo('adusunkanmi333@gmail.com')
  ->setBody($body, 'text/html')
  ;

// Send the message
$result = $mailer->send($message); 

echo ($result == true) ? 'Message Sent' : 'Not Sent';
?>