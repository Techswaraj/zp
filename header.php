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
	<script src="js/jquery-1.7.2.min.js"></script>

	<script language="JavaScript1.2" src="js/conversion.php" type="text/javascript"></script>
<script src="./js/XHR2.js"></script>
	<script>
$(function () {	
	checkSession();
	$("#doj").datepicker(
{ dateFormat: 'dd-mm-yy' ,	
});
	$("#dob").datepicker(
{ dateFormat: 'dd-mm-yy' ,	
});
hidekarmchari();
hidesanchalak();
$.post('loadAuto.php',{action:"show"},function(res){

			    var myvar = res;
				var arr = myvar.split('`');
				$('#sabhasad').html(arr[0]);
				if(arr[1]!='')
				{
				$('#sabhasad option[value='+arr[1]+']').prop('selected',true);
				}
			});
$("#savefile").click(function(){
		var path=$("#imgpath").val();
		var userid=$("#sid").val();
		$.post('savefile.php',{action:"show",userid:userid,path:path},function(res){
			 if(res==0)
			 {
			 alert("Error in uploading file...!");
			 }
			 else  if(res==1)
			 {
			  alert("Profile Image Set Successfully...!");
			 }
			
			});
});
$("#sendfile").click(function(){
		var id=$("#sabhasad").val();
$.post('storeid.php',{action:"show",id:id},function(res){
			 
			
			});

});
	$('#log_in').click(function(){
		var uname=$('#username').val();
		var upass=$('#password').val();
		if(uname!="" || upass!="")
		{
		
	 $.post('logincheck.php',{action: "login", uname:uname,upass:upass},function(res){
	// alert(res);
	if(res==1)
	 { 	 
	window.location.replace("index.php");
	 }
	   else
	  if(res==0)
	 {
	 
	 $('#status').html("Sorry..User name or Password is Invalid");
	 }
	 else if(res>0)
	 {
	    window.location.replace("account.php");
	 }
	 });
	 }
	 else
	 {
	    $('#status').html("Please enter username and password");
	 } 
	
	});
	
	$('#fileUpload').click(function()
    {  
           $('#upload').ajaxForm({
                beforeSend: function() {
                    
                },
                uploadProgress: function() {
                  
                },
                success: function() {
               
                },
                complete: function(xhr) {
                   $('#displayContent').html(xhr.responseText);
				  // alert(xhr.responseText);
                }
            });
});

});
 
function loadPicture(id)
{

$.post('loadPicture.php',{action:"show",userId:id},function(res){
		
				$('#profpic').attr('src',"../"+res);
					$("#imgpath").val(res);
			});

}
function showkarmchari()
{
	$("#knamelable").show();
	$("#selname").show();
}
function hidekarmchari()
{
$("#knamelable").hide();
	$("#selname").hide();
	}
function showsanchalak()
{
	$("#snamelable").show();
	$("#selsname").show();
}
function hidesanchalak()
{
$("#snamelable").hide();
	$("#selsname").hide();
}
	function loadinfo(ele)
	{
		var id=$(ele).val();

		$.post("loadkarmachari.php",{action:"show",id:id},function(res){
			
			var data=jQuery.parseJSON(res);
			$("#kid").val(id);
			
			$("#kname").val(data.kname);
			$("#kocc").val(data.koccupation);
			$("#kphno").val(data.mobileno);
			var newpath=data.path.replace("../z.p.society/","")
			$(".filename").html(newpath);
		});
	}
	function loadsinfo(ele)
	{
		var id=$(ele).val();

		$.post("loadsanchalak.php",{action:"show",id:id},function(res){
			
			var data=jQuery.parseJSON(res);
			$("#sid").val(id);
			
			$("#sname").val(data.sname);
			$("#socc").val(data.type);
			$("#phno").val(data.phone);
			var newpath=data.path.replace("../sanchalak/","")
			$(".filename").html(newpath);
			
		});
	}
	function loadimginfo(ele)
	{
		var id=$(ele).val();

		$.post("loadimginfo.php",{action:"show",id:id},function(res){
			
			var data=jQuery.parseJSON(res);
			$("#imgid").val(id);
			
			$("#filedesc").val(data.desc);
			
			var newpath=data.path.replace("../demonstration/","")
			$(".filename").html(newpath);
			
		});
	}
	function loadvpinfo(ele)
	{
		var id=$(ele).val();

		$.post("loadvpinfo.php",{action:"show",id:id},function(res){
			
			var data=jQuery.parseJSON(res);
			$("#vpid").val(id);
			
			$("#vpname").val(data.dispname);
			$("#vmname").val(data.id);
			
			var newpath=data.path.replace("../vasuli/","")
			$(".filename").html(newpath);
			
		});
	}
	
	function loadvmonthinfo(ele)
	{
		var id=$(ele).val();

		$.post("loadmonth.php",{action:"show",id:id},function(res){
			
			var data=jQuery.parseJSON(res);
			$("#vid").val(id);
			
			$("#vname").val(data.vasulimonth);
			
			
			
		});
	}
	function checkSession()
	{var path =window.location.pathname;

	path=path.substring(location.pathname.lastIndexOf('/')+1);
	
		$.post("checksession.php",{action:"check",path:path},function(res){
			
			if(res=="1")
			{
				
			}
			else
			{
				window.location="../index.html";
			}
			
		});
		
	}
	function clearsession()
	{
	
		$.post("clearsession.php",{action:"clear"},function(res){
			
				window.location="../index.html";
						
		});
		
	}
/*function callAjax()
{
 $('#upload').ajaxForm({
                beforeSend: function() {
                    
                },
                uploadProgress: function() {
                  
                },
                success: function() {
               
                },
                complete: function(xhr) {
				
                  // $('#displayContent').html(xhr.responseText);
				   alert(xhr.responseText);
                }
            });
}*/
</script>	
<script type="text/javascript">
function setConvertedMessage()
{
    document.getElementById('txtCodePoints').value = convertChar2CP(document.getElementById('message').value);
    document.forms[0].UTF16.value = convertCP2UTF16( document.getElementById('txtCodePoints').value );
    document.getElementById('txtUnicodeMessage').value=document.forms[0].UTF16.value;
    return false;
}
</script>

</head>

<body>
	<?php if(!isset($no_visible_elements) || !$no_visible_elements)	{ ?>
	<!-- topbar starts -->
	<div class="navbar">
		<div class="navbar-inner">
			<div class="container-fluid">
				<a class="btn btn-navbar" data-toggle="collapse" data-target=".top-nav.nav-collapse,.sidebar-nav.nav-collapse">
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</a>
				<a class="brand" href="index.php"> <img alt="Charisma Logo" src="img/logo20.png" /> <span>Society</span></a>
				
				
				<!-- user dropdown starts -->
				<div class="btn-group pull-right" >
					<a class="btn dropdown-toggle" data-toggle="dropdown" href="#">
						<i class="icon-user"></i><span class="hidden-phone"> admin</span>
						<span class="caret"></span>
					</a>
					<ul class="dropdown-menu">
						<li><a href="#" onclick="clearsession()">Logout</a></li>
					</ul>
				</div>
				
			</div>
		</div>
	</div>
	<!-- topbar ends -->
	<?php } ?>
	<div class="container-fluid">
		<div class="row-fluid">
		<?php if(!isset($no_visible_elements) || !$no_visible_elements) { ?>
		
			<!-- left menu starts -->
			<div class="span2 main-menu-span">
				<div class="well nav-collapse sidebar-nav">
					<ul class="nav nav-tabs nav-stacked main-menu">
						<li class="nav-header hidden-tablet">Main</li>
						
						<li><a class="ajax-link" href="index.php"><i class="icon-home"></i><span class="hidden-tablet"> मुख्य पृष्ठ</span></a></li>
						
					<li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="icon icon-users"></i>
        सभासद  		<span class="caret"></span>

        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
        <a class="ajax-link" href="reg.php"><i class="icon-edit"></i><span class="hidden-tablet"> नवीन सभासद </span></a>
        <a class="ajax-link" href="settings.php"><i class="icon-edit"></i><span class="hidden-tablet"> सभासदांचे फोटो </span></a>

        </div>
      </li>		
							<li><a class="ajax-link" href="other.php"><i class="icon-calendar"></i><span class="hidden-tablet"> खाते उतारा </span></a></li>
							<li><a class="ajax-link" href="gallery.php"><i class="icon-picture"></i><span class="hidden-tablet"> फोटो दालन  </span></a></li>
							<li><a class="ajax-link" href="sanchalak.php"><i class="icon-flag"></i><span class="hidden-tablet">संचालक </span></a></li>
							<li><a class="ajax-link" href="karmachari.php"><i class="icon-user"></i><span class="hidden-tablet">कर्मचारी   </span></a></li>
							
							<li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="icon icon-alert"></i>
        थकबाकीदार  		<span class="caret"></span>

        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
        	<a class="ajax-link" href="thakbakidar.php"><i class="icon-edit"></i><span class="hidden-tablet">नवीन थकबाकीदार </span></a>
       	<a class="ajax-link" href="home_credit.php"><i class="icon-edit"></i><span class="hidden-tablet"> थकबाकी/जमा </span></a>

        </div>
      </li>		
						
							<li><a class="ajax-link" href="message.php"><i class="icon-envelope"></i><span class="hidden-tablet"> संदेश पाठवा </span></a></li>
						
							
										<li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="icon-briefcase"></i>
        वसुली पत्रक  		<span class="caret"></span>

        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
 <a class="ajax-link" href="vasulimonth.php"><i class="icon-edit"></i><span class="hidden-tablet">वसुली महिना व वर्ष  </span></a>
<a class="ajax-link" href="vasulipatrak.php"><i class="icon-edit"></i><span class="hidden-tablet"> नवीन वसुली पत्रक   </span></a>

        </div>
      </li>		
<li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="icon-file"></i>
         सर्व रिपोर्ट्स  		<span class="caret"></span>

        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
        <a class="dropdown-item" href="loan_report.php"><i class="icon-edit"></i><span class="hidden-tablet"> कर्ज रिपोर्ट </span></a>
	<a class="dropdown-item" href="payment_report.php"><i class="icon-edit"></i><span class="hidden-tablet"> पेयमेंट रिपोर्ट </span></a>
       <a class="dropdown-item" href="bank_report.php"><i class="icon-edit"></i><span class="hidden-tablet">बँक रिपोर्ट </span></a>
     <a class="dropdown-item" href="message_report.php"><i class="icon-edit"></i><span class="hidden-tablet">संदेश रिपोर्ट </span></a>
        </div>
      </li>
							<!--li><a class="ajax-link" href="newsupdate.php"><i class="icon-edit"></i><span class="hidden-tablet"> चालू घडामोडी</span></a></li-->
						</ul>
					
				</div><!--/.well -->
			</div><!--/span-->
			<!-- left menu ends -->
			
			<noscript>
				<div class="alert alert-block span10">
					<h4 class="alert-heading">Warning!</h4>
					<p>You need to have <a href="http://en.wikipedia.org/wiki/JavaScript" target="_blank">JavaScript</a> enabled to use this site.</p>
				</div>
			</noscript>
			
			<div id="content" class="span10">
			<!-- content starts -->
			<?php } ?>
