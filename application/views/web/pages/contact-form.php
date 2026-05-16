<?php

$site_key='6LcTfmEsAAAAAPFYUeh7MlzM-rm6ozuPNwtobTsC';// change_site Key

$secret_key='6LcTfmEsAAAAAInfv53aLSPTZQXwFPJbQJeUMJQz'; //change secret_key



 ?>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>

function validate_feedback()

 {

 var feedback = $("#feedback").val();

        var full_name = $("#full_name").val();

        var email = $("#email").val();

        var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;

        var contactc = $("#contactc").val();

        var hear_about_us = $("#hear_about_us").val(); 

        var message = $("#message").val();

        var try_it = $("#try_it").val();

        var cctome= ($("#cctome:checked").length > 0)?1:0;

        

      if(full_name == "") 

       {

        $("#full_name").focus();

        $("#error").html("<font color='red'>Enter Your Full Name!</font>");

       }

      else if(email == "") 

       {

        $("#email").focus();

        $("#error").html("<font color='red'>Enter Your Email Id!</font>");

       }

      else if(!emailReg.test(email)) 

       {

        $("#email").focus();

        $("#error").html("<font color='red'>Enter Your Valid Email Id!</font>");

       }

      else if(contactc == "" || contactc.length != 10) 

       {

        $("#contactc").focus();

        $("#error").html("<font color='red'>Enter Your Valid Contact Number!</font>");

       }

       else if (hear_about_us == "")

       {

        $("#hear_about_us").focus();

        $("#error").html("<font color='red'>Please let us know how you heard about us!</font>");



       }

      else if(message == "") 

       {

        $("#message").focus();

        $("#error").html("<font color='red'>Enter Your Message!</font>");

       }

   

   else if(document.getElementById('g-recaptcha-response').value.replace(/ /gi,'') == "")

    {

     document.getElementById('error').innerHTML='Check Google captcha if you are not robot.';

     document.getElementById('g-recaptcha-response').focus();

    }

   else

      {

         $("#error").html("<font color='blue'><b><i class='fa fa-spinner fa-spin'></i> Wait, Validating...</b></font>");   
  
          $(feedback).prop("disabled" , true);

       // let myForm = document.getElementById('form_feed');

        let formData = new FormData;

        formData.append("feedback", feedback);

        formData.append("full_name", full_name);

        formData.append("email", email);

        formData.append("contactc", contactc);

        formData.append("hear_about_us", hear_about_us);

        formData.append("message", message);

        formData.append("try_it" , try_it);

        formData.append("google-captcha" , $("#g-recaptcha-response").val());

        formData.append("cctome" , cctome);

        

       $.ajax({

            url: "<?php echo base_url(); ?>index/contact_form_submit", 

            type: "POST" , 

            dataType: "JSON",

            data: formData , 

            cache: false , 

            contentType: false,

            processData: false,

            success: function(data){

            

                if(data.response == true)

                {   

                   // $("#error").html("<font color='green'><b>"+ data.message +"</b></font>");

                    $("#full_name").val("");

                    $("#email").val("");

                    $("#contactc").val("");

                    $("#hear_about_us").val("");

                    $("#message").val("");

                    $("#cctome").prop("checked" , false);

                   

                   window.open('<?php echo base_url(); ?>succesfull-submission');

                   

                }

                else{

                
                $("#error").html("<font color='red'><b>"+ data.message +"</b></font>");

                }

                $(feedback).prop("disabled" , false);  

                setTimeout(function() {

                        $('#error').html('');

                    }, 2500);

            }

 });

      }

 }



 function IsNumc_Phone(obj)

   {

      var strValidChars = "1234567890";

      var strString=obj.value;

      var expStrng=strString.split("");

      var strStringLength=expStrng.length;

      var NewString='';

      for(var a=0;a<strStringLength;a++)

       {

         if(strValidChars.indexOf(strString.charAt(a)) == -1){}

         else { NewString+=strString.charAt(a); document.getElementById('error').innerHTML='';  }

       }

     if(strString!=NewString) {  obj.value=NewString; document.getElementById('error').innerHTML='Please Fill Numbers Only..'; }

   }


</script>

<script src="https://www.google.com/recaptcha/api.js"></script>

 <form name='form_feed'  method='post'   enctype="multipart/form-data">

   <input type="hidden" id="try_it" name="try_it">

    <div class="row">

      <div class="col-sm-12 col-12">

        <input type="text" name="full_name"  id="full_name"  placeholder='Full Name' class='form-control form-control1'  value="" style="outline:none"/>

      </div>

	  

	   <div class="col-sm-12 col-12">

        <input type="text" name="email"    id="email" placeholder='Email-id'  class='form-control form-control1' value="" />

      </div>

	  

      <div class="col-sm-12 col-12">

        <input type="text" name="contactc"  id="contactc" placeholder='Contact No.' class='form-control form-control1' value="" onkeypress='return IsNumc_Phone(this);' onkeydown='return IsNumc_Phone(this);' onkeyup='return IsNumc_Phone(this);'  maxlength=14  autocomplete="off" />

      </div>



  <div class="col-sm-12 col-12">

  <select name="hear_about_us" id="hear_about_us" class="form-control form-control1">

    <option value="">How did you hear about us?</option>

    <option value="Google">Google</option>

    <option value="Facebook">Friend</option>

    <option value="Instagram">Instagram</option>

    <option value="Word of Mouth">Word of Mouth</option>

    <option value="Other">Other</option>

  </select>

</div>

    </div>

    <div class="row">

      <div class="col-sm-12 col-12">

        <textarea name="message" rows="3" cols="22" id="message" class='form-control form-control1'  placeholder='Your Message'></textarea>

      </div>

    </div>

	  <div class="row"><div class="col-lg-12">&nbsp;</div></div>



    <div class="row">

      <div class="col-lg-8 col-md-8 col-sm-8 col-12">

        <div class="g-recaptcha" data-sitekey="<?php echo $site_key;?>" style="transform:scale(0.77);-webkit-transform:scale(0.77);transform-origin:0 0;-webkit-transform-origin:0 0; margin:5px;"> </div>

      </div>

    
	        <div class="col-lg-4 col-md-4 col-sm-4 col-12 text-right">



		<div class="col-md-12 mb-2">

	        <input type="button" name="feedback" value="Submit" class="site-button"; id="feedback"  class="btn-theme-colored3 mt-3"  style="border:0"  onclick='validate_feedback(this);'/>

		      

          </div>

		</div>



	   <div class="col-lg-12 col-md-12 col-sm-12 col-12" id='error' style="color:#FF0000;"></div>

    </div>

   

  </form>

