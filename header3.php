<!DOCTYPE html>
<html lang="en">
<head>

	<meta charset="utf-8">
 

	<!-- The styles -->
	<link id="bs-css" href="css/bootstrap-classic.css" rel="stylesheet">
	<style type="text/css">
	 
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


