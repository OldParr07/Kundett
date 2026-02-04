<?php
/**
 * Mail-konfiguration för webbshopen
 * Använder PHPMailer med Gmail SMTP
 */

// Installation: composer require phpmailer/phpmailer
// Eller ladda ned från: https://github.com/PHPMailer/PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!function_exists('sendOrderConfirmationEmail')) {
    function sendOrderConfirmationEmail($order_id, $user_email, $user_name, $order_total, $products) {
        try {
            // Skapa PHPMailer instance
            $mail = new PHPMailer(true);

            // Server-inställningar
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'din.gmail@gmail.com'; // 👈 Ändra detta
            $mail->Password   = 'din_app_password';     // 👈 App-lösenord från Gmail
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Avsändare och mottagare
            $mail->setFrom('din.gmail@gmail.com', 'SmickraUF Butik');
            $mail->addAddress($user_email, $user_name);

            // Mail-innehål
            $mail->isHTML(true);
            $mail->Subject = 'Orderbekräftelse #' . $order_id;
            
            $mail->Body = "
                <h2>Tack för din beställning, $user_name!</h2>
                
                <h3>Orderinformation:</h3>
                <p><strong>Ordernummer:</strong> #$order_id</p>
                <p><strong>Totalt belopp:</strong> " . number_format($order_total, 2, ',', ' ') . " kr</p>
                
                <h3>Produkter:</h3>
                <ul>
            ";
            
            foreach ($products as $product) {
                $mail->Body .= "<li>" . htmlspecialchars($product['name']) . " x" . $product['quantity'] . "</li>";
            }
            
            $mail->Body .= "
                </ul>
                
                <p>Vi kontaktar dig snart med leveransdetaljer.</p>
                
                <p>Med vänlig hälsning,<br>
                SmickraUF-teamet</p>
            ";
            
            $mail->send();
            return true;
            
        } catch (Exception $e) {
            error_log("Mail fel: " . $mail->ErrorInfo);
            return false;
        }
    }
}

if (!function_exists('sendAdminNotificationEmail')) {
    function sendAdminNotificationEmail($order_id, $customer_email, $order_total) {
        try {
            $mail = new PHPMailer(true);

            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'din.gmail@gmail.com';
            $mail->Password   = 'din_app_password';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('din.gmail@gmail.com', 'SmickraUF System');
            $mail->addAddress('admin@dinemail.com'); // 👈 Admin-email

            $mail->isHTML(true);
            $mail->Subject = 'NY BESTÄLLNING: #' . $order_id;
            
            $mail->Body = "
                <h2>Ny beställning mottagen!</h2>
                <p><strong>Ordernummer:</strong> #$order_id</p>
                <p><strong>Kundemail:</strong> $customer_email</p>
                <p><strong>Belopp:</strong> " . number_format($order_total, 2, ',', ' ') . " kr</p>
                <p><a href='http://localhost/Kundett/admin.php'>Visa beställning i admin</a></p>
            ";
            
            $mail->send();
            return true;
            
        } catch (Exception $e) {
            error_log("Admin mail fel: " . $mail->ErrorInfo);
            return false;
        }
    }
}
?>
