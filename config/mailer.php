<?php

    // PHP Mailer Configurations
    define("MAILER_HOST", "smtp.gmail.com");
    define("MAILER_NAME", "Groove Monkey Bistro Support Team");
    define("MAILER_USERNAME", ""); // Enter your gmail
    define("MAILER_PASSWORD", ""); // Enter your generated app password
    define("MAILER_PORT", 587);

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require "PHPMailer/src/Exception.php";
    require "PHPMailer/src/PHPMailer.php";
    require "PHPMailer/src/SMTP.php";

    function verify_account($email, $full_name, $link) {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->SMTPAuth = true;
            $mail->Host = MAILER_HOST;

            $mail->Username = MAILER_USERNAME;
            $mail->Password = MAILER_PASSWORD;
            $mail->SMTPSecure = "tls";
            $mail->Port = MAILER_PORT;

            $mail->setFrom(MAILER_USERNAME, MAILER_NAME);
            $mail->addAddress($email, $full_name);

            $mail->isHTML(true);
            $mail->Subject = "Groove Monkey Bistro: Verify Account";
            $mail->Body = "
                Greetings, <b>$full_name</b>! <br><br>

                Thank you for joining <b>Groove Monkey Bistro</b>! To complete your account setup, please verify your email by clicking the link below:<br><br>

                Click Here to Verify Your Account: <br>
                <a href='$link' target='_blank'>✅ Verify My Account</a><br><br>
            
                Once your email is verified, you'll be able to log in and start ordering your favorite dishes right away.<br><br>

                We’re excited to have you on board!<br><br>

                Regards, <br>
                <b>Groove Monkey Bistro Support Team</b>
            ";

            $mail->send();

            return ["success" => true, "message" => "Email sent successfully."];
        } 
        
        catch (Exception $e) {
            error_log("Error: " . $mail->ErrorInfo);
            return ["success" => false, "message" => "Error in sending email! Please try again."];
        }
    }

    function send_reset_password_link($email, $full_name, $link) {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->SMTPAuth = true;
            $mail->Host = MAILER_HOST;

            $mail->Username = MAILER_USERNAME;
            $mail->Password = MAILER_PASSWORD;
            $mail->SMTPSecure = "tls";
            $mail->Port = MAILER_PORT;

            $mail->setFrom(MAILER_USERNAME, MAILER_NAME);
            $mail->addAddress($email, $full_name);

            $mail->isHTML(true);
            $mail->Subject = "Groove Monkey Bistro";
            $mail->Body = "
                Greetings, <b>$full_name</b>! <br><br>

                We received a request to reset the password for your <b>Groove Monkey Bistro</b> account. 
                To continue, please click the link below to create a new password:<br><br>

                Click here to reset your password: <br>
                <a href='$link' target='_blank'><b>Reset My Password</b></a><br><br>

                After opening the link, follow these steps:<br>
                1. Enter your <b>New Password</b>.<br>
                2. Confirm your <b>New Password</b>.<br>
                3. Click <b>Reset Password</b> to finish the process.<br><br>

                <b>Important:</b><br>
                • This password reset link will expire in <b>5 minutes</b> for security reasons.<br>
                • If you did not request a password reset, please ignore this email.<br><br>

                Thank you for choosing <b>Groove Monkey Bistro</b>.<br><br>

                Regards, <br>
                <b>Groove Monkey Bistro Support Team</b>
            ";

            $mail->send();

            return ["success" => true, "message" => "Email sent successfully."];
        } 
        
        catch (Exception $e) {
            error_log("Error: " . $mail->ErrorInfo);
            return ["success" => false, "message" => "Error in sending email! Please try again."];
        }
    }

    function notifyNewUser($email, $full_name, $username, $password, $userType) {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->SMTPAuth = true;
            $mail->Host = MAILER_HOST;

            $mail->Username = MAILER_USERNAME;
            $mail->Password = MAILER_PASSWORD;
            $mail->SMTPSecure = "tls";
            $mail->Port = MAILER_PORT;

            $mail->setFrom(MAILER_USERNAME, MAILER_NAME);
            $mail->addAddress($email, $full_name);

            $mail->isHTML(true);
            $mail->Subject = "Groove Monkey Bistro: Account Creation";
            $mail->Body = "
                Greetings, <b>$full_name</b>! <br><br>

                We are pleased to inform you that your <strong>Groove Monkey Bistro</strong> account has been successfully created.

                <br><br>

                Your assigned role: <strong>$userType</strong>

                <br><br> 

                Your login credentials: <br>
                Username: <strong>$username</strong> <br>
                Password: <strong>$password</strong>

                <br><br>

                Security Reminder: <br>
                For security reasons, we highly encourage you to change your password immediately after logging in. Do not share your credentials with anyone.

                <br><br>

                Regards, <br>
                <b>Groove Monkey Bistro Support Team</b>
            ";

            $mail->send();

            return ["success" => true, "message" => "Email sent successfully."];
        } 
        
        catch (Exception $e) {
            error_log("Error: " . $mail->ErrorInfo);
            return ["success" => false, "message" => "Error in sending email! Please try again."];
        }
    }
    
?>