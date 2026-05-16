<?php

  public function sendmail_func_book($body,$to,$from,$sub,$cc='',$bcc='',$attachments='')

  {
      $mail= new PHPMailer();

      //$mail->IsSMTP();

      //$mail->Host          = "email-smtp.us-west-2.amazonaws.com";

      //$mail->SMTPAuth      = true;

      //$mail->SMTPSecure    = "tls";

      //$mail->Port          = 587;

      //$mail->Username      = "AKIAWBAKBAKHBTLKMZVT";

      //$mail->Password      = "BCvC/WdSy76CYnYVZ95i+8TRBO+fsesQrNkVzfgyxCE9";

      $mail->SetFrom('noreply@synques.in' , "Pandav Hotels"); // CHANGE THIS ACCORDING TO PROJECT NAME

      $mail->AddReplyTo($from);

      $mail->Subject       = $sub;

      

      $mail->Body          = ("<html><body>".$body."</body></html>");

      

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

        

        $mail->AddAddress(trim($to));

        

        if($mail->Send()) {  } else {

         mail($to , $sub , $body , "From:  ".$from."\r\nBcc:".$bcc."\r\nContent-Type: text/html; charset='iso-8859-1");

        }

        $mail->ClearAddresses();

      }

          	 

  }

}

//sendmail_func_book("hihihi","anand@synques.in","order@mdb.com","HIBY");		

?>

<?php

/*defined('BASEPATH') OR exit('No direct script access allowed');



class Phpmail

{

  public function sendmail_func_book($body,$to,$from,$sub,$cc='',$bcc='',$attachments='')

  {

  

  

     require_once('PHPMailer/Exception.php');

     require_once('PHPMailer/PHPMailer.php');

     require_once('PHPMailer/SMTP.php');

$mail = new PHPMailer();

$mail->isSMTP();
// --- GOOGLE SMTP SETTINGS ---
$mail->Host          = 'smtp.gmail.com';                // Google ka server
$mail->SMTPAuth      = true;
$mail->SMTPSecure    = 'tls';                           // Google ke liye TLS (Port 587)
$mail->Port          = 587;                             // Port badal kar 587 kar diya hai

// --- GMAIL ACCOUNT DETAILS ---
$mail->Username      = 'pandavhotels.info@gmail.com';   // Aapki nayi Gmail ID
$mail->Password      = 'hbmjmugcedulakdu';       // 16-digit App Password (binna space ke)

$mail->SMTPKeepAlive = true;
$mail->SMTPDebug     = false;

// --- EMAIL SENDER & RECEIVER ---
$mail->setFrom('pandavhotels.info@gmail.com', 'Pandav Hotels'); // Gmail ID se hi match hona chahiye
$mail->addReplyTo($from); // Taki customer ko reply wahin mile jo usne form mein bhara hai

$mail->Subject = $sub;

      $mail->Body          = ("<html><body>".$body."</body></html>");

      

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

        

        $mail->AddAddress(trim($to));

        

        if($mail->Send()) {  } else {

         mail($to , $sub , $body , "From:  ".$from."\r\nBcc:".$bcc."\r\nContent-Type: text/html; charset='iso-8859-1");

        }

        $mail->ClearAddresses();

      }

          	 

  }

}

//sendmail_func_book("hihihi","anand@synques.in","order@mdb.com","HIBY");	*/	

?>

