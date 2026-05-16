<?php
$site_key='6Lcyj9InAAAAAFMpBrzR-najGFDycGlpqnczhO5h';// change_site Key
$secret_key='6Lcyj9InAAAAAPJx51m4xEzmAEy9xfV9z-Y7tvAj'; //change secret_key

 ?>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
function validate_recruit()
 {

   var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
   var try_it = $("#try_it").val();
   var f_name = $("#f_name").val();
   var lname = $("#lname").val();
   var email = $("#email").val();
   var contact = $("#contact").val();
   var dob = $("#dob").val();
   var experience = $("#experience").val();
   var area = $("#area").val();
   var cctome= ($("#cctome:checked").length > 0)?1:0;


  if(f_name == "")
    {
     $("#f_name").focus();
     $("#ff").html("<font color='black'> Enter Your First Name.</font>");  
    }
    else if(lname == "")
    {
     $("#lname").focus();
     $("#ff").html("<font color='black'> Enter Your Last Name.</font>");  
    }
   else if(email == "" || !emailReg.test(email))
    {
     $("#email").focus();
     $("#ff").html("<font color='black'>Enter Your valid E-mail address.</font>");    
    }
   else if(contact == "" || contact.length != 10)
    {
     $("#contact").focus();
     $("#ff").html("<font color='black'> Enter Your Valid 10 Digit Contact Number.</font>");
    }
    else if(dob == "")
    {
     $("#dob").focus();
     $("#ff").html("<font color='black'>Enter Date of Birth.</font>"); 
    }   
   else if(experience == "")
    {
     $("#experience").focus();
     $("#ff").html("<font color='black'>Enter our work experience.</font>");
    }
   else if(area == "")
    {
     $("#area").focus();
     $("#ff").html("<font color='black'>Enter the post you want to apply.</font>");
    }
     else if(document.getElementById('g-recaptcha-response').value.replace(/ /gi,'') == "")
    {
     document.getElementById('ff').innerHTML='Check Google captcha if you are not robot.';
     document.getElementById('g-recaptcha-response').focus();
    }

   
  else 
    {
     $("#ff").html("<font color='red'><i class='fa fa-spinner fa-spin'></i> Wait, Validating...</font>");
                
  
      var form_data = new FormData();
          form_data.append("f_name" , f_name);
          form_data.append("lname" , lname);
          form_data.append("email" , email);
          form_data.append("contact" , contact);
          form_data.append("experience" , experience);
          form_data.append("area" , area);
          form_data.append("dob" , dob);
          form_data.append("try_it" , try_it);
          form_data.append("google-captcha" , $("#g-recaptcha-response").val());
          form_data.append("cctome" , cctome);
          
         
 $.ajax({
               url: "<?php echo base_url(); ?>index/career_submit_form", 
     		type: "POST" , 
     		dataType: "JSON",
     		data: form_data, 
     		cache: false , 
     		contentType: false , 
     		processData: false , 
     		success: function(data){
     			  
     			  if(data.response == true)
     			   {
     			    $("#ff").html("<font color='green'><b>"+ data.message +"</b></font>");
     			    
     			    $("#f_name").val("");
     			    $("#lname").val("");
     			    $("#email").val("");
     			    $("#contact").val("");
     			    $("#dob").val("");
     			    $("#experience").val("");
     			    $("#area").val("");
     			      $("#cctome").prop("checked" , false);
     			    
     			   }
     			  else
     			   {
     			    $("#ff").html("<font color='red'><b>"+ data.message +"</b></font>");
     			   }
 
     			   setTimeout(
                                function() 
                                {
                                $("#ff").html(" ");
                                }, 3000);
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
         else { NewString+=strString.charAt(a); document.getElementById('ff').innerHTML='';  }
       }
     if(strString!=NewString) {  obj.value=NewString; document.getElementById('ff').innerHTML='Please Fill Numbers Only..'; }
   }

</script>
<script src="https://www.google.com/recaptcha/api.js"></script>
 <form name='form_feed'  method='post'   enctype="multipart/form-data">
   <input type="hidden" id="try_it" name="try_it">
    <div class="row">
    
    
      
       <div class="col-sm-6 col-6">
        <input type="text" name="f_name"     id="f_name"  placeholder='First Name' class='form-control form-control1'  value=""/>
      </div>
      
       <div class="col-sm-6 col-6">
        <input type="text" name="lname"     id="lname"  placeholder='Last Name' class='form-control form-control1'  value=""/>
      </div>
	  
	   <div class="col-sm-6 col-12">
        <input type="text" name="email"    id="email" placeholder='Email-id'  class='form-control form-control1' value="" />
      </div>
	  
      <div class="col-sm-6 col-12">
        <input type="text" name="contact"  id="contact" placeholder='Contact No.' class='form-control form-control1' value="" onkeypress='return IsNumc_Phone(this);' onkeydown='return IsNumc_Phone(this);' onkeyup='return IsNumc_Phone(this);'  maxlength=14  autocomplete="off" />
      </div>
      
        <div class="col-sm-6 col-12">
        <input type="date" name="dob"    id="dob" placeholder='Date Of Birth'  class='form-control form-control1' value="" />
      </div>
	  
      <div class="col-sm-6 col-12">
        <input type="numder" name="experience"  id="experience" placeholder='Years Of Experience' class='form-control form-control1' value="" />
      </div>
     
    </div>
    <div class="row">
      <div class="col-sm-12 col-12">
        <textarea name="area" rows="3" cols="22" id="area" class='form-control form-control1'  placeholder='Applied for the post of'></textarea>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-4 col-md-4 col-sm-6 col-12">
        <div class="g-recaptcha" data-sitekey="<?php echo $site_key;?>" style="transform:scale(0.77);-webkit-transform:scale(0.77);transform-origin:0 0;-webkit-transform-origin:0 0; margin:5px;"> </div>
      </div>
     
	  
	        
			   <div class="col-lg-4 col-md-4 col-sm-4 col-12" id='ff' style="color:#FF0000;"></div>	
			   <div class="col-lg-4 col-md-4  col-sm-4 col-12 text-right">
		<div class="col-md-12 mb-2">
	        <input type="button" name="feedback" value="Submit" class="site-button"; id="feedback"  class="site-button"  style="border:0"  onclick='validate_recruit(this);'/>
		      
	        <input type="reset" name="btnClr" value="Reset" class="site-button"; id="btnClr"   class="site-button"  style="border:0"/>
		      
          </div>
		</div>


    </div>
   
  </form>
  <style>
  .site-button1, .site-button-secondry:hover {
    color: black;
    padding: 12px 30px;
    font-size: 15px;
    outline: 0;
    border: 0 solid transparent;
    line-height: 1.42857;
    border-radius: 3px;
    font-weight: 400;
}
  </style>
