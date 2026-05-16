<?php

defined('BASEPATH') OR exit('No direct script access allowed');



class Index extends CI_Controller {



	

	public function __construct()

	 {

	  parent::__construct();

	  

	  $_SESSION['page_start_time'] = microtime(true);

	 }

	

	

	public function index($page="index", $param="")

	 {

	 

	 

	  $title = ucfirst(APP_TITLE);

	   if(!file_exists(APPPATH.'views/web/pages/'.$page.'.php'))

           {

	    show_404();

	   }

	  if($page == "terms-conditions"){$title = "Terms Conditions |".$title;}

	  $data["title"] = $title;

	  

	  if($_SERVER["REQUEST_URI"] == "/machan"){ redirect("pandav-retreat/machan"); }

	  

	  $data["page"] = $page;

	  

	  $this->load->view('web/template/header', $data);

	  $this->load->view('web/template/main', $data);

	  $this->load->view('web/template/css-styles', $data);

	  if($page=="index1"){$this->load->view('web/template/menu1', $data);}

		 else{$this->load->view('web/template/menu', $data);}

	  

	  $this->load->view('web/pages/'.$page, $data);

	  $this->load->view('web/template/footer', $data);

	  $this->load->view('web/template/js-scripts', $data);

	 }

	 

	 public function contact_form_submit(){

	 



         $data = array();

         if($this->input->is_ajax_request()){

         

          $user_name = (isset($_POST["full_name"]))?$this->input->post("full_name" , TRUE):"";

          $email_add = (isset($_POST["email"]))?$this->input->post("email" , TRUE):"";

          $contact_num = (isset($_POST["contactc"]))?$this->input->post("contactc" , TRUE):0;

         // $msubject = (isset($_POST["msubject"]))?$this->input->post("msubject" , TRUE):"";

          $msg_comment = (isset($_POST["message"]))?$this->input->post("message" , TRUE):"";

          $cctome = (isset($_POST['cctome']) == FALSE)?"":$this->input->post('cctome', TRUE); 

          

          

          if(trim($user_name) == "")

	     {

	      $data["response"] = FALSE;

	      $data["message"] = "enter your name.";

	     }

            else if(trim($contact_num) == "" || strlen($contact_num) != 10)

	     {

	      $data["response"] = FALSE;

	      $data["message"] = "Enter your contact no.";

	     }

	    else if(trim($email_add) == "" || filter_var($email_add , FILTER_VALIDATE_EMAIL) == FALSE)

	     {

	      $data["response"] = FALSE;

	      $data["message"] = "Enter your valid email-id.";

	     }

	    else if(trim($msg_comment) == "")

	     {

	      $data["response"] = FALSE;

	      $data["message"] = "Enter your message.";

	     }

	    else if(preg_match('/http|www/i' , $user_name) || preg_match('/http|www/i' , $email_add) || preg_match('/http|www/i' , $contact_num) || preg_match('/http|www/i' , $msg_comment) ) 

		   {

		     $data["response"] = false;

		     $data["message"] = "URL not Allowed in Message. Please do not try to spam.";

		     }

	     else{

	     

	     $this->load->model("users_m");

	     

	     $insert_data=array(

			"user_name"=>$user_name,

			"email_add"=>$email_add,

			"contact_num"=>$contact_num,

			"msg_comment"=>$msg_comment);

			

			$r = $this->users_m->contact_form($insert_data);

			

			

			  

			

		     	if($r > 0)

			 {

			  

	            $this->load->library('mail');

	            $subject="Pandav-hotels | Contact ";

	            $message="";

	            $message.="<table border=0 cellspacing=0 cellpadding=3>";

		    $message.="<tr><td>Name</td><td>: ".$user_name."</td></tr>";

		    $message.="<tr><td>E-mail</td><td>: ".$email_add."</td></tr>";

		    $message.="<tr><td>Contact</td><td>: ".$contact_num."</td></tr>";

		    $message.="<tr><td>Message</td><td>: ".$msg_comment."</td></tr>";

	            $message.="<tr><td><BR><BR><BR><BR><BR><i>With best regards<br>[This is an auto-generated mail. Please do not reply.]</i></td></tr></table>";

		    

		    $this->mail->sendMail(APP_ADMIN_MAIL,$email_add,$subject,$message,'',APP_BCC_MAIL ,'');//sendMail($message,APP_ADMIN_MAIL,$email_add,$subject,"", APP_BCC_MAIL);

		    

		  if($cctome==1){  $this->mail->sendMail($email_add,APP_ADMIN_MAIL,$subject,$message,'','' ); }

	          

			  $data["response"] = TRUE;

			  $data["message"] = "Your form has been sent Successfully.";		  

	     

	     }

	 }   

	}

      echo json_encode($data);

        }

        

        

        

 public function career_submit_form(){



           

         $data=array();            



         if($this->input->is_ajax_request()){

                

                   $fname = (isset($_POST['f_name']) == FALSE)?"":$this->input->post('f_name', TRUE);

	            $lname = (isset($_POST['lname']) == FALSE)?"":$this->input->post('lname', TRUE);

	            $email = (isset($_POST['email']) == FALSE)?"":$this->input->post('email', TRUE);

	            $contact = (isset($_POST['contact']) == FALSE)?"":$this->input->post('contact', TRUE);

	            $experience = (isset($_POST['experience']) == FALSE)?"":$this->input->post('experience', TRUE);

	            $area = (isset($_POST['area']) == FALSE)?"":$this->input->post('area', TRUE);

	            $dob = (isset($_POST['dob']) == FALSE)?"":$this->input->post('dob', TRUE);

	        

	            

	           

	             if(preg_match('/http|www/i' , $fname) || preg_match('/http|www/i' , $lname) || preg_match('/http|www/i' , $email) || preg_match('/http|www/i' , $contact) || preg_match('/http|www/i' , $experience) || preg_match('/http|www/i' , $area) || preg_match('/http|www/i' , $dob)) 

		   {

		     $data["response"] = false;

		     $data["message"] = "URL not Allowed in Message. Please do not try to spam.";

		   } 

		  else

		   {

		      $master_array["fname"]=$fname;

	            $master_array["lname"]=$lname;

	            $master_array["email"]=$email;

	            $master_array["contact"]=$contact;

	            $master_array["experience"]=$experience;

	            $master_array["area"]=$area;

	            $master_array["dob"]=$dob;	           

	            $master_array["eat"]=date("Y-m-d H:i:s");

	            

	            $this->load->model("users_m");

		    $ID = $this->users_m->add_in_table_by_name("career_submit_form" , $master_array);

                    

 

	  

	            

	            $this->load->library('mail');

	            $subject="Pandav-hotels | Applied for the post ".$area;

	            $message="";

	            $message.="<table border=0 cellspacing=0 cellpadding=3>";

		    $message.="<tr><td>First_name</td><td>: ".$fname."</td></tr>";

		    $message.="<tr><td>Last_name</td><td>: ".$lname."</td></tr>";

		    $message.="<tr><td>Email</td><td>: ".$email."</td></tr>";

		    $message.="<tr><td>Contact</td><td>: ".$contact."</td></tr>";

		    $message.="<tr><td>Experience</td><td>: ".$experience."</td></tr>";

		    $message.="<tr><td>Apply_post</td><td>: ".$area."</td></tr>";

		    $message.="<tr><td>Date of Birth</td><td>: ".$dob."</td></tr>";

		    $message.="<tr><td><BR><BR><BR><BR><BR><i>With best regards<br>[This is an auto-generated mail. Please do not reply.]</i></td></tr></table>";

		    

		    $this->mail->sendMail(APP_ADMIN_MAIL_C,$email,$subject,$message,'',APP_BCC_MAIL ,'');

		    //if($cctome==1){ $this->mail->sendmail($message,$email,APP_ADMIN_MAIL_C,$subject,$message,'','' ); }		  

		    

		    

		     $data['response']=TRUE;

                     $data['message']="Your Form has been sent Successfully ! ";    

		   } 

                  

                 }   

	    

	    echo json_encode($data); 

      }  

	

	

}

