<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Mail{
    
  public function sendMail($to,$from,$sub,$body,$cc='',$bcc='',$attachments='') {
  
require_once('PHPMailer/class.phpmailer.php');
$mail = new PHPMailer();
$mail->IsSMTP(); 

// --- GMAIL SMTP SETTINGS ---
$mail->Host          = 'smtp.gmail.com';               // Ab Google ka server use hoga
$mail->SMTPAuth      = true;                           
$mail->Username      = 'pandavhotels.info@gmail.com';  // Aapki nayi Gmail ID
$mail->Password      = 'hbmjmugcedulakdu';  // Login password nahi, App Password dalna
$mail->SMTPSecure    = 'tls';                          // Google ke liye TLS (Port 587) best hai
$mail->Port          = 587;                            // Port 465 se badal kar 587 kar diya
$mail->SMTPKeepAlive = true;                        
$mail->SMTPDebug     = 0;                           

// --- EMAIL DETAILS ---
$mail->SetFrom('pandavhotels.info@gmail.com', 'Pandav Hotels'); // Gmail ID hi sender honi chahiye
$mail->AddReplyTo($from);                                      // Customer ka reply is address par aayega
$mail->Subject = $sub;
      
      $mail->Body=("<html><body>".$body."</body></html>");
      //$mail->WordWrap = 50;
      $mail->IsHTML(true);
      if(!filter_var(trim($to), FILTER_VALIDATE_EMAIL)) { }
      else
      {
        if(trim($cc) != "")
         {
          $cc_arr = explode(",",$cc);
          foreach($cc_arr as $c_ar)
           {
            $mail->AddCC($c_ar);
           }
         }
        
        if(trim($bcc) != "")
         {
          $bcc_arr = explode(",",$bcc);
          foreach($bcc_arr as $bc_ar)
           {
            $mail->AddBCC($bc_ar);
           }
         }
        
        if(trim($to) != "")
         {
          $to_arr = explode(",",$to);
          foreach($to_arr as $t_ar)
           {
            $mail->AddAddress($t_ar);
           }
         }
        
        //$mail->AddAddress(trim($to));
        //$mail->AddStringAttachment($row["photo"], "YourPhoto.jpg");
        if($mail->Send()) {  } else { 
         mail($to , $sub , $body , "From:  ".$from."\r\nBcc:".$bcc."\r\nContent-Type: text/html; charset='iso-8859-1");
        }
        $mail->ClearAddresses();   // Clear all addresses and attachments for next loop
      }
  }

}
