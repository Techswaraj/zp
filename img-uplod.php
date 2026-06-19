<!DOCTYPE html>

<?php
include_once("config.php");	
$result=mysql_query("SET NAMES utf8");
$query=mysql_query("SET NAMES utf8");

if (!empty($_FILES)) {
	$tempFile = $_FILES['fileInput']['tmp_name'];
	//$targetPath = $_SERVER['DOCUMENT_ROOT'] . $targetFolder;
$sep="../";
$main='z.p.society';
$sabhasad=$_POST['sabhasad'];
$targetFolder =$sep.''.$main; // Relative to the root
	$targetFile = $targetFolder. '/' . $_FILES['fileInput']['name'];
	$main.='/' . $_FILES['fileInput']['name'];
	// Validate the file type
	$fileTypes = array('jpg','jpeg','gif','png'); // File extensions
	$fileParts = pathinfo($_FILES['fileInput']['name']);
	
	if (in_array($fileParts['extension'],$fileTypes)) {
		move_uploaded_file($tempFile,$targetFile);
		$path=$targetFile;
	} else {
		echo 'Invalid file type.';
	}
	
}
?>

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
						<form action="img-uplod.php" class="form-horizontal" method="post" enctype="multipart/form-data">
						  <fieldset>
							  <img style="float:right;margin-right: 40%;" id='profpic' src='<?php echo $path;?>>
							  <input type="hidden" class="input-medium" id="imgpath" value='<?php echo $main;?>'>
							  	  <input type="hidden" class="input-medium" id="sid" value='<?php echo $sabhasad;?>'>
							<div class="control-group" style="float:left">
								<label class="control-label" for="userName">सभासदाचे नाव</label>
								<div class="controls">
								<select id="sabhasad" name="sabhasad" onchange="loadPicture(this.value)">
								
								</select>

							

							  </div>
							<div class="control-group" style="float:left">
								<label class="control-label" for="userName">सभासदाचे खाते नं: </label>
								<div class="controls">
								
<input type='text' class="input-medium" id='userID' onchange='laodUser(this)'>
								</div>

							  </div>

							<div class="control-group" style="clear:both">
							  <label class="control-label" for="fileInput">फोटो निवडा</label>
							  <div class="controls">
								<input class="input-file uniform_on" id="fileInput" name="fileInput" type="file">
								   <button type="submit" class="btn btn-primary" id="sendfile" > पाठवा </button>
							  </div>
							 
							</div>          
							
							<div class="form-actions">
							  <button type="button" id="savefile" class="btn btn-primary">जतन करा </button>
							  <button type="reset" class="btn">पुसा </button>
							</div>
						  </fieldset>
						</form>   

					</div>
				</div><!--/span-->

			</div><!--/row-->


		
			
    
<?php include('footer.php'); ?>
