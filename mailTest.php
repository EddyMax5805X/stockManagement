<?php
    require_once '\xampp\htdocs\EdnilsonP_EPI_Project\resources\PHPMailer-master\src\PHPMailer.php';
    require_once '\xampp\htdocs\EdnilsonP_EPI_Project\resources\PHPMailer-master\src\SMTP.php';
    require_once '\xampp\htdocs\EdnilsonP_EPI_Project\resources\PHPMailer-master\src\Exception.php';

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;

    $mail = new PHPMailer(true);
    try {
        //Server settings
        $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
        $mail->isSMTP();                                            // Send using SMTP
        $mail->Host       = 'smtp.gmail.com';                       // Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
        $mail->Username   = 'edy.ednilson.paulo@gmail.com';
        $mail->Password   = 'mszj ttfv dhpa ftcu';                     // SMTP password
        $mail->Port       = 587;                                    // TCP port to connect to

        //Recipients
        $mail->setFrom('edy.ednilson.paulo@gmail.com');
        $mail->addAddress('ednilsonpaulosambo@gmail.com');     // Add a recipient

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = 'Here is the subject';
        $mail->Body    = 'This is the HTML message body <b>é bold.pt!</b>';
        $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

        if($mail->send()){
            echo 'Message has been sent';
        } else {
            echo 'Message could not be sent.';
            echo 'Mailer Error: ' . $mail->ErrorInfo;
        }
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}"; 
    }
?>