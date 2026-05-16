<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Mail {
    
    public function sendMail($to, $from, $sub, $body, $cc='', $bcc='', $attachments='') {
        
        // Error reporting on rakhein taaki koi dikkat ho toh dikhe
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        error_reporting(E_ALL);

        // Isme FCPATH add kar do, taaki ye root folder se file uthaye 
        require_once(FCPATH . 'PHPMailer/class.phpmailer.php');
        $mail = new PHPMailer();
        $mail->IsSMTP(); 

        // --- GMAIL SMTP SETTINGS ---
        $mail->Host          = 'smtp.gmail.com';               // Google server
        $mail->SMTPAuth      = true;    
        $mail->Username      = 'pandavhotels.info@gmail.com';  // Aapki Gmail ID
        $mail->Password      = 'hbmjmugcedulakdu';             // Aapka App Password
        $mail->SMTPSecure    = 'tls';                          // Port 587 ke liye TLS
        $mail->Port          = 587; 
        $mail->SMTPKeepAlive = true;
        $mail->SMTPDebug     = 0;                           

        $mail->SetFrom('pandavhotels.info@gmail.com', 'Pandav Hotels'); 
        $mail->AddReplyTo($from); 
        
        // FIX: Yahan $subject ko badalkar $sub kar diya hai jo function se aa raha hai
        $mail->Subject = $sub; 

        $mail->Body = "<html><body>" . $body . "</body></html>";
        $mail->IsHTML(true);

        if(!filter_var(trim($to), FILTER_VALIDATE_EMAIL)) { 
            // Email galat hai toh kuch nahi karega
        } else {
            // CC handling
            if(trim($cc) != "") {
                $cc_arr = explode(",", $cc);
                foreach($cc_arr as $c_ar) { $mail->AddCC(trim($c_ar)); }
            }
            
            // BCC handling
            if(trim($bcc) != "") {
                $bcc_arr = explode(",", $bcc);
                foreach($bcc_arr as $bc_ar) { $mail->AddBCC(trim($bc_ar)); }
            }
            
            // To (Receiver) handling
            if(trim($to) != "") {
                $to_arr = explode(",", $to);
                foreach($to_arr as $t_ar) { $mail->AddAddress(trim($t_ar)); }
            }
            
            // Mail bhejte waqt error check
            if(!$mail->Send()) {
                // Agar PHPMailer fail hua toh normal mail function (back-up)
                mail($to, $sub, $body, "From: " . $from . "\r\nBcc:" . $bcc . "\r\nContent-Type: text/html; charset='iso-8859-1'");
            }
            
            $mail->ClearAddresses();
        }
    }
}