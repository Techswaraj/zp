<!DOCTYPE html>
<html lang="en">
<head>

	<meta charset="utf-8">
	<title>Society Backend</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<!-- The styles -->
	<link id="bs-css" href="css/bootstrap-classic.css" rel="stylesheet">
	
	<style type="text/css">
	  body {
		padding-bottom: 40px;
	  }
	  .sidebar-nav {
		padding: 9px 0;
	  }
	</style>
	<link href="css/bootstrap-responsive.css" rel="stylesheet">
	<link href="css/charisma-app.css" rel="stylesheet">
	<link href="css/jquery-ui-1.8.21.custom.css" rel="stylesheet">
	<link href='css/fullcalendar.css' rel='stylesheet'>
	<link href='css/fullcalendar.print.css' rel='stylesheet'  media='print'>
	<link href='css/chosen.css' rel='stylesheet'>
	<link href='css/uniform.default.css' rel='stylesheet'>
	<link href='css/colorbox.css' rel='stylesheet'>
	<link href='css/jquery.cleditor.css' rel='stylesheet'>
	<link href='css/jquery.noty.css' rel='stylesheet'>
	<link href='css/noty_theme_default.css' rel='stylesheet'>
	<link href='css/elfinder.min.css' rel='stylesheet'>
	<link href='css/elfinder.theme.css' rel='stylesheet'>
	<link href='css/jquery.iphone.toggle.css' rel='stylesheet'>
	<link href='css/opa-icons.css' rel='stylesheet'>
	<link href='css/uploadify.css' rel='stylesheet'>

	<!-- The HTML5 shim, for IE6-8 support of HTML5 elements -->
	<!--[if lt IE 9]>
	  <script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
	<![endif]-->

	<!-- The fav icon -->
	<link rel="shortcut icon" href="img/favicon.ico">
	<script type="text/javascript" src="js/jquery-1.7.2.min.js"></script>

<script type="text/javascript">

/*$(function () {	
	//checkSession();
	$("#doj").datepicker({
	 dateFormat: 'dd-mm-yy'	
	});
	
	$("#dob").datepicker({
	 dateFormat: 'dd-mm-yy' 
	});
});*/
</script>	


</head>

<body>
	<?php 
		if(!isset($no_visible_elements) || !($no_visible_elements))
		{
	?>
	<!-- topbar starts -->
	<div class="navbar">
		<div class="navbar-inner">
			<div class="container-fluid">
				<a class="btn btn-navbar" data-toggle="collapse" data-target=".top-nav.nav-collapse,.sidebar-nav.nav-collapse">
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</a>
				<a class="brand" href="index.html"> <img alt="Charisma Logo" src="img/logo20.png" /> <span>Society</span></a>
				
				
				<!-- user dropdown starts -->
				<div class="btn-group pull-right" >
					<a class="btn dropdown-toggle" data-toggle="dropdown" href="#">
						<i class="icon-user"></i><span class="hidden-phone"> सभासद</span>
						<span class="caret"></span>
					</a>
					<ul class="dropdown-menu">
						<li><a href="../index.html">Logout</a></li>
					</ul>
				</div>
				
			</div>
		</div>
	</div>
	<!-- topbar ends -->
	<?php 
		}
	?>
	<div class="container-fluid">
		<div class="row-fluid">
		<?php 
		//echo $no_visible_elements;
			if(!isset($no_visible_elements) || !($no_visible_elements))
			{ 
		?>
		
			<!-- left menu starts -->
			<div class="span2 main-menu-span">
				<div class="well nav-collapse sidebar-nav">
					<ul class="nav nav-tabs nav-stacked main-menu">
						<li class="nav-header hidden-tablet">Main</li>
						
						<li><a class="ajax-link" href="account.php"><i class="icon-home"></i><span class="hidden-tablet"> मुख्य पृष्ठ</span></a></li>
						
						<li><a class="ajax-link" href="bankaccount.php"><i class="icon-edit"></i><span class="hidden-tablet"> बँक अकाउंट </span></a></li>
						<li><a class="ajax-link" href="profile.php"><i class="icon-edit"></i><span class="hidden-tablet"> सेटिंग / प्रोफाईल </span></a></li>
							<!--li><a class="ajax-link" href="onlinepayment.php"> &#x20b9;<span class="hidden-tablet"> ऑनलाईन पेयमेंट </span></a></li-->
						
					</ul>
					
				</div><!--/.well -->
			</div><!--/span-->
			<!-- left menu ends -->
			
			<noscript>
				<div class="alert alert-block span10">
					<h4 class="alert-heading">Warning!</h4>
					<p>You need to have <a href="http://en.wikipedia.org/wiki/JavaScript" target="#">JavaScript</a> enabled to use this site.</p>
				</div>
			</noscript>
			
			<div id="content" class="span10">
			<!-- content starts -->
			<?php 
				}			
			?>
