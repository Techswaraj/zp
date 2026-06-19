<!DOCTYPE html>
<?php 
 
 $diplaykhateno = ''; 
					   $diplayname =''; 
                       $diplaymobileno ='';
           			   $dob =''; 
                       $doj ='';
                       $address ='';  
					   $position = '';
					   $salary='';
					   $profilepic = '';
					    $witnessname = '';
		 $witnessposition ='';
		 $loanamtword = '';
		   $loanamt ='';
		    $jobtype ='';
			  $totalsalary  = '';
			   $extrasalary =''; 
			 $displayform= "0";
					   
ob_start();  
session_start(); 
$no_visible_elements=true;
//require_once('header.php');
 require('config.php');   
 
 ?> 
 
<!--[if (gte IE 9)|!(IE)]><!--><html class="not-ie" lang="en"> <!--<![endif]-->
<head>
	<!-- Basic Meta Tags -->
  <meta charset="utf-8">
  <title>अहिल्यानगर जिल्हा परिषद सर्व्हन्टस को- ऑप. क्रेडिट सोसायटी लि.अहिल्यानगर| संपर्क </title>
	<meta name="description" content="अहिल्यानगर जिल्हा परिषद सर्व्हन्टस को- ऑप. क्रेडिट सोसायटी लि.अहिल्यानगर">
	<meta name="keywords" content="अहिल्यानगर जिल्हा परिषद सर्व्हन्टस को- ऑप. क्रेडिट सोसायटी लि.अहिल्यानगर">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!--[if (gte IE 9)|!(IE)]>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Type" content="text/html;charset=utf-8">
  <![endif]--> 

  <!-- Favicon
  <link href="img/favicon.ico" rel="icon" type="image/png"> -->

  <!-- Styles -->
  <link href="../css/styles.css" rel="stylesheet">
  <link href="../css/bootstrap-override.css" rel="stylesheet">

  <!-- Font Avesome Styles -->
  <link href="../css/font-awesome/font-awesome.css" rel="stylesheet">
	<!--[if IE 7]>
		<link href="css/font-awesome/font-awesome-ie7.min.css" rel="stylesheet">
	<![endif]-->

  <!-- FlexSlider Style -->
  <link rel="stylesheet" href="../css/flexslider.css" type="text/css" media="screen">

	<!-- Internet Explorer condition - HTML5 shim, for IE6-8 support of HTML5 elements -->
	<!--[if lt IE 9]>
		<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
	<![endif]-->
<link href="loan_css.css" rel="stylesheet">	
			 <script type="text/javascript" src="http://code.jquery.com/jquery-1.8.3.min.js" ></script>


</head>       
<body>
<!-- Header -->
  <header id="header">
    <div class="container">
      <div class="row t-container">

        <!-- Logo -->
          <div class="span3">
          <div class="logo">
            <a href="../index.html"><img src="../img/logo1.png" alt=""></a>
          </div>            
        </div>

        <div class="span9">
          <div class="row space60"></div>
             <nav id="nav" role="navigation">
               	<a href="#nav" title="Show navigation">Show navigation</a>
	            <a href="#" title="Hide navigation">Hide navigation</a>
	            <ul class="clearfix">
	           <li><a href="../index.html" title="">मुख्यपान</a></li>
                <li><a href="../about-us.html" title=""> <span>सोसायटीबद्दल</span></a> 
              <ul> <!-- Submenu -->
                      <li><a href="../sanchalak.html" title="">संचालक मंडळ</a></li> </ul>			
                <li ><a href="../services.html" title="">कर्जाचे प्रकार</a></li>
                <li ><a href="../deposit.html" title="">ठेवीचे प्रकार</a>
				<li><a href="../photos.php" title="">फोटो दालन</a></li>
				<li><a href="../vasulipatrak.html" title="">वसुली पत्रक </a></li>
	           <li><a href="../contact.html" title="">संपर्क</a></li>
          <div class="ic-j1"><i class="icon-user"></i></div><li><a href="../admin/login.php" title="">सभासद लॉगीन</a></li>
  			           
               </li>
	           </ul>
          </nav>
         </div> 
      </div> 
       <div class="row space40"></div>
  </div> 
</header>
<!-- Header End -->
<section id="titlebar">
	<!-- Container -->
	<div class="container">
	
		<div class="eight columns">
			<h3 class="left">ऑनलाईन अर्ज </h3>
		</div>
		
		<div class="eight columns">
			<nav id="breadcrumbs">
				<ul>
					<li>You are here:</li>
					<li><a href="#">Home</a></li>
					<li>ऑनलाईन अर्ज </li>
				</ul>
			</nav>
		</div>

	</div>
	<!-- Container / End -->
</section>
<!-- content -->
<!-- Content -->
  <div id="content">
    <div class="container">
      <div class="row" style="margin-top:60px";>
        
        <div class="span7">
		<div class= "loan-banner">
          <h3 style="background: #B4312C;width: 100%;color:#ffffff;">शैक्षणिक व तातडीचे कर्जासाठी आता ऑनलाईन अर्ज करा. </h3>      

  <div class="alert alert-info">
                <button type="button" class="close" data-dismiss="alert"></button>
<p>
स्टेप १ - खाते क्रमांक आणि मोबाईल क्रमांकाची पडताळणी करा.<br>
स्टेप २- त्यानंतर  अर्ज करण्यासाठी सबंधित सर्व माहिती भरा. माहिती चुकीची असेल तर दुरुस्त करून पाठवा
 
          </p>
                <strong>
महत्वाचे !</strong> जर तुमचे मोबाईल क्रमांक किंवा खाते क्रमांक चुकीचे  असल्यास  / मोबाईल क्रमांक बदलला  असल्यास   /  किंवा तुमचे वेबसाईट वर अकांउट नसेल , 
तर  कृपया सोसायटी मध्ये संपर्क करावा .आणि <b>तुमचे  अकांउट अद्यावत  करून घ्यावे. अन्यथा आपल्याला ऑनलाईन अर्ज करता येणार नाही.<br><br></b>
              </div>

 
        </div> 
</div>        
         <div class="span5">
		 <div class="error"></div>       			
		<form method="post" id="frm-mobile-verification"> 
<?php 	

if(array_key_exists('checkmobileno', $_POST)) { 
               
		      $Varkhateno=mysql_real_escape_string($_POST['khateno']); 
              $Mobileno=mysql_real_escape_string($_POST['mobileno']); 
                 $result=mysql_query("SET NAMES utf8");          		 
         		 
         	     $result = mysql_query("SELECT * FROM members WHERE userId='".$Varkhateno."' AND userMobile = '".$Mobileno."' ");
                 $count=mysql_num_rows($result); 
         				
                 if($count == 1) 
                 {  
             			 $userMobile = $_POST['mobileno'];
	               	  
                               $otp = rand(100000, 999999);  
							   setcookie('otp' , $otp);
                              // $message = "Your One Time Password is " . $otp ."\n- ZP Society Ahilyanagar"; 	    
                              
                               $message = "YOUR OTP IS $otp From:- Z.P. SOCIETY, Ahilyanagar"; 	  
							   //$msg1=urlencode($message);
							   $template_id='191607';
							  // $username="zpsocnagar";
                              // $password ="Shri@9876";
                               $sender="ZPSOCE";


                       //$url="http://login.bulksmsgateway.in/unicodesmsapi.php?username=zpsocnagar&password=Shri@9876&mobilenumber=$userMobile&senderid=ZPSCSL&message=".$msg1."&fl=0&dc=8&type=3";	
                       //$url="http://login.bulksmsgateway.in/unicodesmsapi.php?username=zpsocnagar&password=Shri@9876&mobilenumber=$userMobile&senderid=ZPSOCE&message=$msg1&type=3&template_id=1507161709536786308";	
//$url="http://api.bulksmsgateway.in/sendmessage.php?user=".urlencode($username)."&password=".urlencode($password)."&mobile=".urlencode($userMobile)."&sender=".urlencode($sender)."&message=".urlencode($message)."&type=".urlencode('3')."&template_id=".urlencode($template_id);

$url = "https://www.bulksmsplans.com/api/send_sms"
     . "?api_id=APIqpGzb4ru123803"
     . "&api_password=1MwbLHcn"
     . "&sms_type=Transactional"
     . "&sms_encoding=unicode"
     . "&sender="      . urlencode($sender)
     . "&number="      . urlencode($userMobile)
     . "&message="     . urlencode($message)
     . "&template_id=" . urlencode($template_id);
                        
	               		$curl = curl_init();
                   
	               			  curl_setopt_array($curl, array(
	               			  CURLOPT_RETURNTRANSFER => 1,
	               			  CURLOPT_URL => $url,
	                             ));   
			         	 curl_exec($curl);   
						
					
					?>
					<div class="alert alert-success">
					                <strong> खाते क्रमांक आणि मोबाईल नंबर बरोबर आहे  .  खाली   OTP टाका . </strong>
					  <button type="button" class="close" data-dismiss="alert">×</button>
              
              </div>					
					 <?php					   
                 }  
         		else
         		{
         			   ?>
					<div class="alert alert-error">                
                <strong> खाते क्रमांक किंवा मोबाईल नंबर चुकीचा आहे</strong>
				<button type="button" class="close" data-dismiss="alert">×</button>
              </div>					
					
					 <?php
         		}
				
  }   
   

 if(array_key_exists('verifybtn', $_POST))  
{ 
    
    $mobileOtpnew=mysql_real_escape_string($_POST['mobileOtp']); 
    $otpval = $_COOKIE['otp'];
    
    //var_dump($mobileOtpnew);
    //var_dump($otpval);
 
   if ( $otpval  == $mobileOtpnew )
   { 
			  ?>
					<div class="alert alert-success">                
                <strong> Your Mobile Number is Verified! खालील  फॉर्म भरा..</strong>
				<button type="button" class="close" data-dismiss="alert">×</button>
              </div>					
					
					 <?php
              //echo   "Your mobile number is verified!";
					 $displayform = 1; 
				 
				 $Varkhateno=mysql_real_escape_string($_POST['khateno']); 
              $Mobileno=mysql_real_escape_string($_POST['mobileno']); 
                 $result=mysql_query("SET NAMES utf8");          		 
         		 
         	     $result = mysql_query("SELECT * FROM members WHERE userId='".$Varkhateno."' AND userMobile = '".$Mobileno."' ");
                 $count=mysql_num_rows($result); 
				 
				 $row=mysql_fetch_array($result); 
					  
					   $diplaykhateno = $row['userId']; 
					   $diplayname =$row['userName']; 
                       $diplaymobileno =$row['userMobile'];   	
           			   $dob =$row['dob'];  
                       $doj =$row['doj'];  
                       $address =$row['address'];   
					   $position = $row['occupation'];
					   $salary = $row['salary'];	
                       $profilepic = $row['profilepic'];
					   
					    $result1=mysql_query("SET NAMES utf8");          		 
         		  
				 
         	     $result1 = mysql_query("SELECT * FROM account_dtls WHERE userId='".$Varkhateno."' AND sh_3 != 0 order by ID desc limit 1");
                 $count=mysql_num_rows($result1); 
				 
				 $row1=mysql_fetch_array($result1); 
				 
				    $sharescnt = $row1['sh_3']; 

               } 
				
				else {

           // echo "Mobile number verification failed";
   ?>
					<div class="alert alert-error">                
                <strong> You have entered wrong OTP.</strong>
				<button type="button" class="close" data-dismiss="alert">×</button>
              </div>					
					
					 <?php
             }
}
 
?>
		<div class="form-heading">तुमचा खाते क्रमांक आणि मोबाईल नंबर टाका</div>
     <div class="form-row">
          
		   <input type="text" name="khateno" id="khateno" class="form-input" placeholder="खाते क्रमांक "
value=  "<?php if (isset($_POST['khateno'])) echo $_POST['khateno']; ?>" 		   style ="padding: 20px 20px;width: 100%;
    box-sizing: border-box; border-radius: 3px;border: #E0E0E0 1px solid;" required >            
			<!--<input type="submit" name="checkkhateno" class="button" value="Verify Your Khate Number" /> -->
				
			</div> 
 
		    <div class="form-row">
            <input type="text" name="mobileno" id="mobileno" value=  "<?php if (isset($_POST['mobileno'])) echo $_POST['mobileno']; ?>" 	  class="form-input" placeholder="मोबाईल नंबर" style ="padding: 20px 20px;width: 100%;
    box-sizing: border-box; border-radius: 3px;border: #E0E0E0 1px solid;" required >
         <input type="submit" name="checkmobileno" class="btnSubmit" value="खाते क्रमांक आणि मोबाईल नंबर तपासा" />
         </div>
		  			 
					 
		 <div class="form-row">
		<input type="number"    name = "mobileOtp" class="form-input" placeholder="Enter the OTP" style ="padding: 20px 20px;width: 100%;
    box-sizing: border-box; border-radius: 3px;border: #E0E0E0 1px solid;">		
	</div>

	<div class="row">
		<input id="verify" name ="verifybtn" type="submit" class="btnVerify" value="सबमिट OTP" >		
	</div>
	
            </div>
		 </div>		
						

			</form>			
        </div>
        </div> 
	 
	 
      <div class="row space30"></div> 
	  
<div class="<?php echo  $displayform == 1  ? 'show' : 'hidden';?>"  id = "loanform">
<div class="row" style="margin-left: 30px;">
             	 
        <h3 class="form-heading">खालील तपशील संपूर्ण भरा,जर तुमची माहिती चुकीची असेल तर दुरुस्त करून पाठवा. </h3> 
  <div class="span2" style="background: white;" >
         <div id="photo" style="padding: 95px 30px 0px 30px;">
							  <img id="profpic" src=" ../<?php echo $profilepic ?>" height="100px" width="100px">							
							  </div>
							  <p style="text-align:center;">  अर्जदाराचा फोटो </p>
	 <form method='POST'  enctype="multipart/form-data">  

							  <!--div style="padding: 5px 10px 5px 10px;background-color:#fcf287">
							<p>सहीचा  फोटो  अपलोड करा </p>
							<p style="font-size:12px;">सूचना: सहीचा  फोटो  .png .jpg या फॉर्मट मधेच अपलोड करावा . सही साठी कोरा पांढरा कागद वापरावा. </p>
							<div class="uploader" id="uniform-fileInput" style="width: 152px;">
							  <input class="input-file uniform_on" id="file" name="file" type="file" size="19" style="opacity: 0;">
							  <span class="filename">No file selected</span><span class="action" style="width: 47px;">Choose</span>
							  </div>
							  <button type="submit" name ="uploadimg" class="btn btn-primary" id="sendfile"> अपलोड </button>
							   </div-->  
							   </form>
							   <?php
							     if(array_key_exists('uploadimg', $_POST))
								 {
									extract($_POST);
$UploadedFileName=$_FILES['file']['name'];

if($UploadedFileName!='')
{
  $upload_directory = "/uploadimg/";  
 
  $TargetPath=time().$UploadedFileName;
 
  if(move_uploaded_file($_FILES['file']['tmp_name'], $upload_directory.$TargetPath))
  {    
echo "moved";
    //$QueryInsertFile="INSERT INTO TableName SET ImageColumnName='$TargetPath'"; 
    // Write Mysql Query Here to insert this $QueryInsertFile   .                   
  }
}
 }
  ?>
        </div>  
         <div class="span10">
        <div> 
		<form class="form-loan" name="ajax-form" id="ajax-form" action="welcome_get.php" method="get"  target="print_popup" onsubmit="window.open('about:blank','print_popup','width=1000,height=800');">
		<div class="row">
		<div class="span2">		
		<label for="name" class="form-lable">मी अर्जदार</label>
		</div>
		 <div class="span1">
		 
            <input name="khatenoNew" id="khatenoNew" class="form-loan-input" type="text" placeholder="खाते क्रमांक " required  value="<?php echo $diplaykhateno ?>">
			 </div>
            <div class="span3">
            <input name="username" id="username" class="form-loan-input" type="text" placeholder="अर्जदाराचे  नाव  " required  value="<?php echo $diplayname ?>">
			 </div>
			<div class="span1">		
	            <label for="name" class="form-lable">मोबा.नं : </label>
		     </div>
			   <div class="span3">
            <input name="mobileno" id="mobileno"  class="form-loan-input" type="number" placeholder="मोबा.नं :  " required  value="<?php echo  $diplaymobileno ?>">
			 </div>
			 </div> 
			 
			 <div class="row">
			 	<div class="span2">		
	<label for="name" class="form-lable">जन्मतारीख  </label>
		</div>
			   <div class="span2">
            <input name="dob" id="dob" class="form-loan-input" type="text" placeholder="जन्मतारीख"   value="<?php echo $dob ?>">
			 </div>
		              <div class="span2">		
					  <label for="name" class="form-lable">कायमचा पत्ता  :  </label>
						</div>
		                 <div class="span4">
                        <input name="address" id="address" class="form-loan-input" type="text" placeholder="कायमचा पत्ता  :   "   value="<?php echo $address ?>">
			 </div>            
			 </div>
			 
			 <div class="row">
		<div class="span2">		
		<label for="name" class="form-lable">खाते अगर विभाग </label>
		</div>
		 <div class="span2">
            <input name="division" id="division" class="form-loan-input" type="text" placeholder="खाते अगर विभाग " required >
			 </div>
             <div class="span1">		
		<label for="name" class="form-lable">हुद्दा  </label>
		</div>
            <div class="span2">
            <input name="position" id="position" class="form-loan-input" type="text" required placeholder="हुद्दा " value="<?php echo $position ?>">
			 </div>
			 <div class="span1">		
		<label for="name" class="form-lable">नोकरी वर्षे </label>
		</div>
		 <div class="span1">
            <input name="year" id="year" class="form-loan-input" type="text" placeholder="नोकरी वर्षे">
			 </div>
            <div class="span1">
            <input name="month" id="month" class="form-loan-input" type="text" placeholder="महिने  ">
			 </div>
		
			 </div>
			 
			  <div class="row">
			<div class="span2">		
	<label for="name" class="form-lable">दरमहाचा मुळ पगार  रु. </label>
		</div>
			   <div class="span2">
            <input name="salary" id="salary" class="form-loan-input" type="text" required placeholder="दरमहा पगार  ">
			 </div>
			<div class="span2">		
	<label for="name" class="form-lable">अधिक महागाई रु. </label>
		</div>
			   <div class="span1">
            <input name="extrasalary" id="extrasalary" class="form-loan-input" required type="text" placeholder="अधिक महागाई रु. ">
			 </div>
			 <div class="span1">		
	<label for="name" class="form-lable">एकूण रु. </label>
		</div>
			   <div class="span2">
            <input name="totalsalary" id="totalsalary" class="form-loan-input" required type="text" placeholder="एकूण रु. ">
			 </div>
			 </div>
			 
			   <div class="row">
		<div class="span3">		
		<label for="name" class="form-lable">नोकरी कायम अगर टेम्पररी </label>
		</div>
		 <div class="span2">
            <input name="jobtype" id="jobtype" class="form-loan-input"  required type="text" placeholder="नोकरी कायम अगर टेम्पररी " value="कायम">
			 </div>
         <div class="span3">		
	<label for="name" class="form-lable">शेअर्स घेतले असल्यास किती रु.  </label>
		</div>
			   <div class="span2">
            <input name="sharescnt" id="sharescnt" class="form-loan-input" type="text" required placeholder="शेअर्स"  value = "<?php echo  $sharescnt ?>">
			 </div>
		
			 </div>
			 
			   <div class="row">
		<div class="span2">		
		<label for="name" class="form-lable">कर्ज मागणी  रक्कम रु. </label>
		</div>
		 <div class="span2">
            <input  type="text" name="loanamt" id="loanamt"  class="form-loan-input" required placeholder="कर्ज मागणी  रक्कम रु." onchange="loanamtword.innerHTML=convertNumberToWords(this.value)" >		
			 </div>
     
			<div class="span2">		
	<label for="name" class="form-lable">अक्षरी रु. </label>
		</div>
			   <div class="span4">
            <input   type="text" name="loanamtword" id="loanamtword" class="form-loan-input" placeholder="अक्षरी रु.  ">
			 </div>
			 </div>

			   <div class="row">
			   <div class="span2">		
	<label for="name" class="form-lable">कर्जाचा प्रकार </label>
		</div>
			   <div class="span2" >
            <select  name="loantype" id="loantype" class="form-loan-input" required style="height: 60px;">
                 <option value="1">तातडी कर्ज </option>
                 <option value="2">शैक्षणिक </option>                
				 </select>
			 </div>
			<div class="span2">		
	<label for="name" class="form-lable">कर्ज मागणी कारण </label>
		</div>
			   <div class="span4" >
            <textarea  name="reason" id="reason" class="form-loan-input" placeholder="कर्ज मागणी कारण " required style="height: 50px;" required> </textarea>
			 </div>
			 </div>
			<div class="row">
			  <div class="span2">		
	<label for="name" class="form-lable">बँक अकांउट नं </label>
		</div>
			   <div class="span3" >
            <input   type="text" name="bankaccountnumber" id="bankaccountnumber" class="form-loan-input" placeholder="बँक अकांउट " >
			 </div>
			 <div class="span2">		
	<label for="name" class="form-lable">बँक नाव </label>
		</div>
			   <div class="span3" >
            <input   type="text" name="bankname" id="bankname" class="form-loan-input" placeholder="बँक नाव  " >
			 </div>
			
			 </div>
			 
			   <div class="row">
			  <div class="span2">		
	<label for="name" class="form-lable">बँक शाखा</label>
		</div>
			   <div class="span3" >
            <input   type="text" name="bankbranch" id="bankbranch" class="form-loan-input" placeholder="बँक शाखा " >
			 </div>
			
			<div class="span2">		
	<label for="name" class="form-lable">IFDC कोड </label>
		</div>
			   <div class="span3" >
            <input   type="text" name="ifsccode" id="ifsccode" class="form-loan-input" placeholder="IFDC कोड  " >
			 </div>
			 </div>
         <div class="row">
		 <div class="span2">		
		<label for="name" class="form-lable">जामिनादाराचा  खाते क्रमांक</label>
		</div>	
		  <div class="span3">
            <input name="witnesskhateno" id="witnesskhateno" class="form-loan-input" type="text" required placeholder=" जामिनादाराचा खाते क्रमांक" value="">
			 </div>
		<div class="span2">		
		<label for="name" class="form-lable">जामिनादाराचे नाव </label>
		</div>		
            <div class="span3">
            <input name="witnessname" id="witnessname" class="form-loan-input" type="text" placeholder="जामिनादाराचे   नाव  " value="">
			 </div>
		
			 
					  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
			
<script>
$( document ).ready(function() {
	var totalvalue ;
 
         $('input[id="witnesskhateno"]').on('change', function() 
		 {  

             var name = document.getElementsByName('witnesskhateno')[0].value; 
			 
			 
             var myData = 'recordToView='+ name;

		    jQuery.ajax({
			type: "POST",
			url: "getwitnessdata.php",
			dataType:"text",
			data:myData ,
			success:function(response){ 
				var myvar = response.toString();
				var arr = myvar.split('`'); 				
				 var position = arr[0];  				
				 var name = arr[1];  				
				 var add = arr[2]; 
				 
				  $("#witnessposition").val(position);
				   $("#witnessname").val(name);
				    $("#witnessaddress").val(add);
	
			}
               });
			   

			  			
          });
		  
		   $('input[id="salary"]').on('change', function() 
		 {  

             var name = document.getElementsByName('salary')[0].value; 			 		 
             var myData = 'recordToView='+ name; 
		 
     	 jQuery.ajax({
			type: "POST",
			url: "utf.php",
			dataType:"text",
			data:myData ,
			success:function(response){ 
				var myvar = response.toString();
				var arr = myvar.split('`'); 				
				 var salary = arr[0];  					 
				   $("#salary").val(salary);  
	
			}
               });			    
		 });
			   
			   
			   
        $('input[id="extrasalary"]').on('change', function() 
		 {  

             var name = document.getElementsByName('extrasalary')[0].value; 			 		 
             var myData = 'recordToView='+ name; 
		 
     	 jQuery.ajax({
			type: "POST",
			url: "utf.php",
			dataType:"text",
			data:myData ,
			success:function(response){ 
				var myvar = response.toString();
				var arr = myvar.split('`'); 				
				 var extrasalary = arr[0];  			 
				  $("#extrasalary").val(extrasalary); 
	
			}
               });
			     
		  var value1 = document.getElementsByName('salary')[0].value; 	
          var myData1 = 'recordToView='+ value1; 		 
			    jQuery.ajax({
			type: "POST",
			url: "marathi_to_english_utf.php",
			dataType:"text",
			data:myData1 ,
			success:function(response){ 
				var myvar = response.toString(); 				
			     var    value1new = myvar; 
	totalvalue = parseInt(value1new);	 

				 }
               });
			   
			 	 var value2 = document.getElementsByName('extrasalary')[0].value;
            var myData2 = 'recordToView='+ value2; 						 
			    jQuery.ajax({
			type: "POST",
			url: "marathi_to_english_utf.php",
			dataType:"text",
			data:myData2 ,
			success:function(response){ 
				var myvar = response.toString(); 		
				var   value2new = myvar;
        totalvalue =  (parseInt(totalvalue) + parseInt(value2new)).toString();				
			     $("#totalsalary").val(totalvalue);	 
				   var value3 = document.getElementsByName('totalsalary')[0].value;
			var myData3 = 'recordToView='+ value3; 
			    jQuery.ajax({
			type: "POST",
			url: "utf.php",
			dataType:"text",
			data:myData3 ,
			success:function(response){ 
				var myvar = response.toString();
				var arr = myvar.split('`'); 				
				 var totalsalary = arr[0];  
				 $("#totalsalary").val(totalsalary);	
				 }
               });  
				 }
               });   
			 
			
			  
				 
		
		  });
});

function convertNumberToWords(amount) {		
    var words = new Array();
    words[0] = '';
    words[1] = 'one';
    words[2] = 'two';
    words[3] = 'three';
    words[4] = 'four';
    words[5] = 'five';
    words[6] = 'six';
    words[7] = 'seven';
    words[8] = 'eight';
    words[9] = 'nine';
    words[10] = 'ten';
    words[11] = 'eleven';
    words[12] = 'twelve';
    words[13] = 'thirteen';
    words[14] = 'fourteen';
    words[15] = 'fifteen';
    words[16] = 'sixteen';
    words[17] = 'seventeen';
    words[18] = 'eighteen';
    words[19] = 'ninteen';
    words[20] = 'twenty';
    words[30] = 'thirty';
    words[40] = 'fourty';
    words[50] = 'fifty';
    words[60] = 'sixty';
    words[70] = 'seventy';
    words[80] = 'eighty';
    words[90] = 'ninety';
   	
    amount = amount.toString();
    var atemp = amount.split(".");
    var number = atemp[0].split(",").join("");
    var n_length = number.length;
	var words_string = ""; 
    if (n_length <= 9) {
        var n_array = new Array(0, 0, 0, 0, 0, 0, 0, 0, 0);
        var received_n_array = new Array();
        for (var i = 0; i < n_length; i++) {
            received_n_array[i] = number.substr(i, 1);
        }
        for (var i = 9 - n_length, j = 0; i < 9; i++, j++) {
            n_array[i] = received_n_array[j];
        }
        for (var i = 0, j = 1; i < 9; i++, j++) {
            if (i == 0 || i == 2 || i == 4 || i == 7) {
                if (n_array[i] == 1) {
                    n_array[j] = 10 + parseInt(n_array[j]);
                    n_array[i] = 0;
                }
            }
        }
        value = "";
        for (var i = 0; i < 9; i++) {
            if (i == 0 || i == 2 || i == 4 || i == 7) {
                value = n_array[i] * 10;
            } else {
                value = n_array[i];
            }
            if (value != 0) {
                words_string += words[value] + " ";
            }
            if ((i == 1 && value != 0) || (i == 0 && value != 0 && n_array[i + 1] == 0)) {
                words_string += "core ";
            }
            if ((i == 3 && value != 0) || (i == 2 && value != 0 && n_array[i + 1] == 0)) {
                words_string += "lacks ";
            }
            if ((i == 5 && value != 0) || (i == 4 && value != 0 && n_array[i + 1] == 0)) {
                words_string += "thousand ";
            }
            if (i == 6 && value != 0 && (n_array[i + 1] != 0 && n_array[i + 2] != 0)) {
                words_string += "hundred";
            } else if (i == 6 && value != 0) {
                words_string += "hundred";
            }
        }
        words_string = words_string.split("").join("");
		
    }
	 $("#loanamtword").val(words_string + "Rs. Only "); 

}
	
		
		</script>
			 </div>
		
			    <div class="row">
					<div class="span2">		
	<label for="name" class="form-lable">जामिनादाराचा हुद्दा </label>
		</div>
			   <div class="span3">
            <input name="witnessposition" id="witnessposition" class="form-loan-input" type="text" placeholder="हुद्दा " value="">
			 </div> 
		<div class="span2">		
		<label for="name" class="form-lable">जामिनादारचा पत्ता  </label>
		</div>		
            <div class="span3">
            <input name="witnessaddress" id="witnessaddress" class="form-loan-input" type="text" placeholder="जामिनादारचा पत्ता   " value="">
			 </div>
		
			 </div>
  <div class="row">
  	<div class="span5">		
		</div>	
	<div class="span5">		
	  <div class="form-row">
         <input type="submit" name="checkmobileno" class="btnSubmit" value="तपासा" style="background: #4cb7ff;padding:21px 14px 35px 18px;border: #47abef 1px solid;border-radius: 3px;width: 100%;
    color: #FFF;"/>
</div>


		</div>	
     </div>	
			 </form>	

	 
			 
	<?php
          if(array_key_exists('savedata', $_POST))
		 {                
	       IF ( (!empty($_POST['khatenoNew'])))
		   {
			     $query=mysql_query("SET NAMES utf8"); 
	        
		      $Varkhateno=($_POST['khatenoNew']);	
              $loantype =  ($_POST['loantype']);			  
			  $profilepic="p/".$Varkhateno.".jpg";
			  $username=($_POST['username']);
			  $mobileno=($_POST['mobileno']);
			  $dob=($_POST['dob']); 
			  $position=($_POST['position']);
			  $address=($_POST['address']);
			  $salary=($_POST['salary']);
			  $division=($_POST['division']);
			  $year = ($_POST['year']);
			  $month = ($_POST['month']);
			  $extrasalary = ($_POST['extrasalary']); 
			  $totalsalary = ($_POST['totalsalary']); 
			  $jobtype = ($_POST['jobtype']);
			  $sharescount = ($_POST['sharescnt']);			     
			  $loanamt =  ($_POST['loanamt']);  
			  $loanamtword =  ($_POST['loanamtword']); 
			  $reason = ($_POST['reason']);			  
			  $witnessname =  ($_POST['witnessname']); 
			  $witnessposition =  ($_POST['witnessposition']); 
			  $witnessaddress =  ($_POST['witnessaddress']); 
			   $bankaccountnumber =  ($_POST['bankaccountnumber']); 
              $bankname =  ($_POST['bankname']); 
              $bankbranch =  ($_POST['bankbranch']); 
              $ifsccode =  ($_POST['ifsccode']); 			  
				
				echo $_POST['bankaccountnumber'];
				
				echo $_POST['bankname'];
				
				echo $_POST['bankbranch'];
				
				echo $_POST['ifsccode'];
				
			  $query = "INSERT INTO loanapplication(loantype,khateno,username,mobileno,profilepic,bithdate ,position,address,salary,division,jobcompletedyear
			  ,jobcompletedmonth,extrasalary,totalsalary,jobtype,sharescount,loanamt,loanamtword,reason,witnessname,witnessposition,witnessaddress,bankaccountnumber,bankname,
			  bankbranch,ifsccode) 
			  VALUES('".$loantype."','".$Varkhateno."',
			  '".$username."',
			  '".$mobileno."',
			  '".$profilepic."',
			  '".$dob."',
			  '".$position."',
			  '".$address."',
			  '".$salary."',
			  '".$division."',
			  '".$year."',
			  '".$month."',
			  '".$extrasalary."',
			  '".$totalsalary."',
			  '".$jobtype."',
			  '".$sharescount."',
			  '".$loanamt."',
			  '".$loanamtword."',
			  '".$reason."',
			  '".$witnessname."',
			  '".$witnessposition."', 
              '".$witnessaddress."'
              '".$bankaccountnumber."'	 ,
			  '".$bankname."'	,
			  '".$bankbranch."'	,
			  '".$ifsccode."'
			  )";
	          $stmt = mysql_query($query);  

			   IF( $stmt )
			   {
				   echo "<script type='text/javascript'>alert('Application Submitted Successfully.!')</script>"; 
			   }
			   else
			   {
				    echo "Error In Application submittion.";
			   }
		   
			  } 
else{
	echo "Please fill all require fields. ";
}			  
		 }
	?>
         
		 
        </div>
        </div>
        
      </div>
	        </div>
	  <div class="row space50"></div> 
	  
    </div>
    <!-- Content End -->
      </div>

 <!-- Footer -->
  <footer id="footer">
    <div class="container">
      <div class="row">
		 <div class="span5">
         <h3>।। विना सहकार नाही उद्धार ।।</h3>
           <div class="logo">
            <a href="index.html"><img src="/img/logo1.png" alt=""></a>
          </div></div>
 <div class="span3">
              <h3>
मेनू</h3>
                            <ul class="list-b1">
                <li><i class="icon-ok"></i>
                                       <a href="https://www.nagarzpsociety.org/services.html">कर्जाचे प्रकार  </a>

                	</li>
                	  <li><i class="icon-ok"></i>
                                       <a href="https://www.nagarzpsociety.org/deposit.html">ठेवीचे प्रकार  </a>

                	</li>
                	  <li><i class="icon-ok"></i>
                                       <a href="https://www.nagarzpsociety.org/vasulipatrak.html">वसुली पत्रक  </a>

                	</li>
                	  <li><i class="icon-ok"></i>
                                       <a href="https://www.nagarzpsociety.org/sanchalak.html">संचालक मंडळ  </a>

                	</li>
                	<li><i class="icon-ok"></i>
                                       <a href="https://www.nagarzpsociety.org/about-us.html">सोसायटीबद्दल</a>

                	</li>
                	<li><i class="icon-ok"></i>
                                       <a href="https://www.nagarzpsociety.org/contact.html">संपर्क </a>

                	</li>
                	
                </ul>
              </div> 
		<!--div class="span3">
          <h3>थकबाकीदार</h3>
<marquee direction="up" onmouseenter="this.stop();" onmouseleave="this.start();" style="height:260px;">
             <div id="creditors_list" style="color:#fcf287;font-size: initial;">
               </div>
		</marquee>
		</div-->
      <div class="span4">
          
          <h3>मुख्य कार्यालय</h3>
          <p style="color:#ffffff;">
          अहिल्यानगर जिल्हा परिषद सर्व्हन्टस को- ऑप. क्रेडिट सोसायटी लि.अहिल्यानगर <br>
          टिळक रोड,<br>
          अहिल्यानगर, -४१४००१.<br>
		  <i class="icon-phone"></i>फोन नं : ( ०२४१ ) २४७०११०<br>
          <i class="icon-envelope"></i><a href="mailto:zppatsanstanagar@rediffmail.com">zppatsanstanagar@rediffmail.com</a><br></p>
      <div class="row space30"></div>
      <!--<a href="#" class="social-network sn2 behance"></a>-->
          <a href="http://facebook.com/ngrzpsoc.1927" target="_blank" class="social-network sn2 facebook"></a>
         <!-- <a href="#" class="social-network sn2 dribbble"></a>
          <a href="#" class="social-network sn2 lastfm"></a>
          <a href="#" class="social-network sn2 forrst"></a>
          <a href="#" class="social-network sn2 xing"></a>   -->   
        </div>
      </div>
      
      <div class="row space50"></div>
      <div class="row">
        <div class="span6">
          <div class="logo-footer">
            Design by <a href="https://www.techswaraj.in">Techswaraj  &copy; | 2017-2026. All rights reserved.
             </div>                       
        </div>
        <div class="span6 right">
         <a href="/privacy-policy.html">Privacy Policy 
        </div>
      </div>

    </div>
  </footer>
  <!-- Footer End -->
<!-- Scripts-->
<script src="http://code.jquery.com/jquery-latest.min.js"></script>
<script src="http://code.jquery.com/ui/1.10.1/jquery-ui.min.js"></script>
 
<script>window.jQuery || document.write('<script src="layout/scripts/jquery-latest.min.js"><\/script>\
<script src="layout/scripts/jquery-ui.min.js"><\/script>')</script>
<script>jQuery(document).ready(function($){ $('img').removeAttr('width height'); });</script>
<script src="../layout/scripts/jquery-mobilemenu.min.js"></script>
<script src="loan_form.js"></script>
<script src="../layout/scripts/custom.js"></script>
<script type="text/javascript" src="../js/bootstrap.min.js"></script>  
</body>
</html>
 
  

	

        
      