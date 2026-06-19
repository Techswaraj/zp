<!DOCTYPE html>
﻿<?php

 function String2Hex($string){
    $hex='';
   
    for ($i=0; $i < strlen($string); $i++){
        $hex .= dechex(ord($string[$i]));
    }
    return $hex;
}
 function adddelim($string){
    $hex='';
      
    for ($i=0; $i < strlen($string); $i++){
    	if($i%2==0)
    		$hex .="00".$string[$i];
    	else
            $hex .= $string[$i];
    }
    return $hex;
}

include('header3.php');

include_once("config.php");
$sqlSelect=mysql_query("SET NAMES utf8");

    ini_set('error_reporting', E_ALL);
		


?>
<script src="js/XHR2.js"></script>
<head>
	<!-- Basic Meta Tags -->
  <meta charset="utf-8">
  <title>अहमदनगर जिल्हा परिषद सर्व्हन्टस को- ऑप. क्रेडिट सोसायटी लि.अहमदनगर | संपर्क </title>
	<meta name="description" content="अहमदनगर जिल्हा परिषद सर्व्हन्टस को- ऑप. क्रेडिट सोसायटी लि.अहमदनगर">
	<meta name="keywords" content="अहमदनगर जिल्हा परिषद सर्व्हन्टस को- ऑप. क्रेडिट सोसायटी लि.अहमदनगर">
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
			<h3 class="left">नवीन सभासद नोंदणी </h3>
		</div>
		
		<div class="eight columns">
			<nav id="breadcrumbs">
				<ul>
					<li>You are here:</li>
					<li><a href="#">Home</a></li>
					<li>नवीन सभासद नोंदणी </li>
				</ul>
			</nav>
		</div>

	</div>
	<!-- Container / End -->
</section>
   		
			<div class="row-fluid sortable">

					<div class="box-content">
						<form class="form-horizontal" id="frmStudReg" method="post" enctype="multipart/form-data" action="online_memb_response.php" >
							<fieldset>
							<div class="row-fluid">
  <h3 class="form-heading">खालील तपशील संपूर्ण भरा. </h3>
  <div class="span8 well" style="background:#fff;">
							  <div>
							 
							  <div class="control-group">
								<label class="control-label" for="userId">सभासद / खाते क्र.</label>
								<div class="controls">
								  <input type="hidden" class="input-medium" name="userId" id="userId" >
								</div>
							  </div>
							  <script>
  // Function to generate a random number within a given range
  function generateRandomNumber(min, max) {
    return Math.floor(Math.random() * (max - min + 1)) + min;
  }

  // Generate random numeric values for the hidden fields
  document.querySelector('#userId').value = generateRandomNumber(1000000, 9999999); // Random 7-digit number
</script>
							   <div class="control-group">
								<label class="control-label" for="userName">सभासदाचे नाव</label>
								<div class="controls">
								<textarea type="text" class="input-xlarge" name="userName" id="userName"></textarea>
								</div>
							  </div>
							  
							   <div class="control-group">
								<label class="control-label" for="userOccu">हुद्दा </label>
								<div class="controls">
								  <input type="text" class="input-medium" name="userOccu" id="userOccu">
								</div>
							  </div>
							  <div class="control-group">
								<label class="control-label" for="userMobile">मोबाईल नंबर</label>
								<div class="controls">
								  <input type="text" class="input-medium" name="userMobile" id="userMobile">
								</div>
							  </div>
							  
							   <div class="control-group">
								<label class="control-label" for="address">पत्ता</label>
								<div class="controls">
								  <textarea class="input-xlarge" name="address" id="address"></textarea>
								</div>
							  </div>
							  
							 <div class="control-group">
								<label class="control-label" for="doj">सभासद दिनांक </label>
								<div class="controls">
								  <input type="text" class="input-small datepicker" name="doj" id="doj" value="">
								  <span class="help-inline">[ dd - mm - yy ]</span>
								</div>
							  </div>
							  <!--div class="control-group">
								<label class="control-label" for="dor">निवृत्तीचे वर्ष </label>
								<div class="controls">
								  <input type="text" class="input-small" name="dor" id="dor" value="">
								  
								  <span class="help-inline">[ २०१४ ]</span>
								</div>
							  </div-->
							   <div class="control-group">
								<label class="control-label" for="dob">जन्म दिनांक</label>
								<div class="controls">
								  <input type="text" class="input-small datepicker" name="dob" id="dob" value="">
								  <span class="help-inline">[ dd - mm - yy ]</span>
								</div>
							  </div>
							    <div class="control-group">
								<label class="control-label" for="salary">मूळ पगार </label>
								<div class="controls">
								  <input type="text" class="input-medium" name="salary" id="salary" value="">
								  <span class="help-inline"></span>
								</div>
							  </div>
							     <!--div class="control-group">
								<label class="control-label" for="w1">जामीनदार ( १ )</label>
								<div class="controls">
								
								  <input type="text" class="input-medium" id="w1"  onblur="$('#w11').val($(this).val());" value="">
								  
								<select id="w11" name="w11" onchange="loadDDL2(this.value)" value="">
								</select>

								  <span class="help-inline"></span>
								</div>

							  </div>
							       <div class="control-group">
								<label class="control-label" for="w2">जामीनदार ( २ )</label>
								<div class="controls">
								 
								  <input type="text" class="input-medium" id="w2"  onblur="$('#w22').val($(this).val());" value="">
								   <select id="w22" name="w22" onchange="" value="">
								</select>

								  <span class="help-inline"></span>
								</div>
							  </div-->
							     
								<div class="control-group">
								 <label class="control-label" for="file">सभासदाचा फोटो </label>
<div>
<div class="uploader" id="uniform-fileInput"><input class="input-file uniform_on" id="profilepic" name="profilepic" type="file">
<span class="filename" >No file selected</span><span class="action">Choose File</span>
								  </div>
								  
								   <div class="form-group">
                <button class="btn btn-primary" type="submit" name="upload">UPLOAD</button>
            </div>
								</div>
								
								</div>
									<div class="control-group">
								 <label class="control-label" for="file">सहीचा  फोटो  अपलोड करा </label>
<div>
<div class="uploader" id="uniform-fileInput"><input class="input-file uniform_on" id="pic" name="pic" type="file"><span class="filename" >No file selected</span><span class="action">Choose File</span>
						  </div>
						  		<p style="font-size:12px;"> सूचना: सहीचा  फोटो  .png .jpg या फॉर्मट मधेच अपलोड करावा . सही साठी कोरा पांढरा कागद वापरावा. </p>
								</div>
								</div>
								<!--<div class="box-content">
						<form  action="reg.php" method="POST" id="uploadfile" enctype="multipart/form-data" >
							<fieldset>
							<div class="row-fluid">
							<div class="span8 well">
							  
							  <div class="control-group">
								<label class="control-label" for="file">फोटो निवडा</label>
								<div class="controls">
								  <input type="file" name="filename" class="form-control" id="filename" required>
								  <button id="fileUpload" class="btn btn-primary" type="button" > जतन करा </button><input type="text" class="input-medium" id="pic" value="">
								</div>
								 
							  </div>
							 
							  
						  </div>
						  </div>-->
							  
							  <!--div class="control-group">
								<label class="control-label" for="un">संकेतांक</label>
								<div class="controls">
								  <input type="text" class="input-medium" name="un" id="un">
								</div>
							  </div>
							  
							  <div class="control-group">
								<label class="control-label" for="pass">पासवर्ड</label>
								<div class="controls">
								  <input type="text" class="input-medium" name="pass" id="pass">
								</div>
							  </div-->
							 </div>
						  </div>
						  	<div class="span2 well">
						  	      <div id="photo" style="float:right;">
							  <img id='profpic' src="" height='auto' width='100px'>
							  
							  </div>
						  	    </div>
						  </div>
						  
							<!-- Vikram 2 -->
							  
							
							  
							<span style="display:none;">
							<a href="#" id="alertError" class="noty" data-noty-options='{"text":"Invalid Data..!","layout":"bottom","type":"error"}'></a>  
							<a href="#" id="alertSuccess" class="noty" data-noty-options='{"text":"Form Saved Successfuly..!","layout":"bottom","type":"success"}'></a>
							</span>
							  <div class="form-actions">
								<button id="btnReset" class="btn btn-primary" type="reset" style="background: #ef7c01;">&nbsp; पुसा &nbsp;</button>
								&nbsp;&nbsp;
								<input type="submit" id="btnReg" class="btn btn-primary" value="जतन करा " style="background: #1b7800;"></input>
	&nbsp;&nbsp;
								<!--input type="submit" id="btnUpdate" class="btn btn-success" value="बदल  करा " ></input-->
							  </div>
							  
							</fieldset>
						  </form>
					
					</div>
			
			</div><!--/row-->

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
          अहमदनगर जिल्हा परिषद सर्व्हन्टस को- ऑप. क्रेडिट सोसायटी लि.अहमदनगर <br>
          टिळक रोड,<br>
          अहमदनगर, -४१४००१.<br>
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
            Design by <a href="https://www.techswaraj.in">Techswaraj  &copy; | 2017-2023. All rights reserved.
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
<!--script src="loan_form.js"></script-->
<script src="../layout/scripts/custom.js"></script>
<script type="text/javascript" src="../js/bootstrap.min.js"></script>  
</body>
</html>
<?php include('footer.php'); ?>
