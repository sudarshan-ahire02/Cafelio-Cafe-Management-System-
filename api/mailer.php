<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
//Composer-installed libraries
require __DIR__ . '/../vendor/autoload.php';

if (file_exists(__DIR__ . '/../config.php')) {
    require_once __DIR__ . '/../config.php';
}

function sendOTP($email, $otp, $name, $context = 'register')
{
     
    $mail = new PHPMailer(true);

    try {
        // setup SMTP
        $mail->isSMTP();
        $mail->Host = defined('SMTP_HOST') ? SMTP_HOST : 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        
        //SMTP credentials
        
        $mail->Username = defined('SMTP_USER') ? SMTP_USER : '';
        $mail->Password = defined('SMTP_PASS') ? SMTP_PASS : '';

       

        $mail->SMTPSecure = 'tls';
        $mail->Port = defined('SMTP_PORT') ? SMTP_PORT : 587;
        $mail->isHTML(true);
        // bypass SSL for local testing
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ];

        $mail->setFrom($mail->Username, defined('SMTP_FROM_NAME') ? SMTP_FROM_NAME : 'Cafelio');
        $mail->addAddress($email, $name);

        // set email subject and body
        if ($context === 'reset') {
            $mail->Subject = 'Reset your Cafelio password';
            $subtitle = 'Password Reset Request';
            $intro = "Hello " . $name . ",<br>Use the code below to reset your password.";
        } else {
            $mail->Subject = 'Verify your Cafelio account';
            $subtitle = 'Account Verification';
            $intro = "Hello " . $name . ",<br>Use the code below to complete your registration.";
        }

        // email HTML template
        $mail->Body = '
        <div style="font-family: Arial, sans-serif; background:#faf6f0; padding:40px 20px;">
            <div style="max-width:480px; margin:auto; background:#ffffff; padding:40px; border-radius:18px; text-align:center; box-shadow: 0 10px 30px rgba(44,26,14,0.08); border:1px solid #f2ebe0;">
                
                <h2 style="color:#4a2c17; margin-bottom:12px; font-family: Georgia, serif; font-size: 28px;">Cafelio</h2>
                <p style="font-size:15px; color:#c8a26b; text-transform:uppercase; letter-spacing:1px; margin-top:0;">' . $subtitle . '</p>

                <p style="color:#2c1a0e; font-size:16px; margin-top:30px;">' . $intro . '</p>

                <div style="margin:30px 0;">
                    <span style="
                        display:inline-block;
                        font-size:32px;
                        letter-spacing:8px;
                        padding:16px 24px;
                        background:#f2ebe0;
                        border-radius:12px;
                        font-weight:700;
                        color:#4a2c17;
                        border: 1px solid #e8d5b0;
                    ">
                        ' . $otp . '
                    </span>
                </div>

                <p style="color:#888; font-size:14px; margin-bottom:30px;">
                    This code will expire in 10 minutes.<br>
                </p>

                <hr style="margin:20px 0; border:none; border-top:1px solid #f2ebe0;">

                <p style="font-size:12px; color:#aaa; line-height:1.5;">
                    If you did not attempt to sign up, you can safely ignore this email.
                </p>

            </div>
        </div>
        ';

        if (!$mail->send()) {
            return false;
        }

        return true;

    }
    catch (Exception $e) {
        return false;
    }
}
