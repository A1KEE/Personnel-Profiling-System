<?php
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require 'phpmailer/src/Exception.php';
    require 'phpmailer/src/PHPMailer.php';
    require 'phpmailer/src/SMTP.php';
    require 'db.php';

    if(isset($_POST['send'])){

        $email = $_POST['email'];
        $newPass = $_POST['newPass'];

        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;
        $mail->Username = 'automail.sdo@gmail.com';
        $mail->Password = 'rhbvoivvyxvbbwzl';
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        $mail->setFrom('automail.sdo@gmail.com');

        $mail->addAddress($email);

        $mail->isHTML(true);

        $mail->Subject = 'Password Reset';

        $mail->Body = "Your new password is : ".$newPass;

        $mail->send();


        // UPDATE PASSSWORD DB
        $q = "UPDATE `users` SET `pass`='$newPass' WHERE email='$email'";
        $con->query($q);
        // 

        echo "<script>
        confirm('New password is send to your email Please Log in.')
        document.location.href = 'index.php';
        </script>";


        
    }

?>