<?php
ob_start();
session_start();
include('header2.php');

include_once("config.php");
$loadJs='1';
$sql=mysql_query("SET NAMES utf8");


$sql = mysql_query("SELECT `userId`, `userName`, `userMobile`, `address`, `doj`, `dob`, `un`, `pass`, `occupation`,  `salary`, `witness1`, `profilepic`, `witness2`, `userType`,  SUBSTRING(dob, 7, 10)+58 AS dor FROM members where userId = '".$_SESSION['uid']."'");

	
	while($rowItem = mysql_fetch_array($sql)){
		$userId =  $rowItem["userId"];
		$userName = $rowItem["userName"];
		$userMobile = $rowItem["userMobile"];
		$address = $rowItem["address"];
		$doj = $rowItem["doj"];
		$dob = $rowItem["dob"];
		$un = $rowItem["un"];
		$pass = $rowItem["pass"];
		$occupation = $rowItem["occupation"];
		$dor = $rowItem["dor"];
		$salary = $rowItem["salary"];
		$profilepic = $rowItem["profilepic"];
		$witness1 = $rowItem["witness1"];
		$witness2 = $rowItem["witness2"];
		}
		$sql = mysql_query("SELECT * FROM members where userId = '".$witness1."'");

	
		while($rowItem = mysql_fetch_array($sql)){
		$userId1 =  $rowItem["userId"];
		$name1 = $rowItem["userName"];
		}
		$sql = mysql_query("SELECT * FROM members where userId = '".$witness2."'");
		while($rowItem = mysql_fetch_array($sql)){
		$userId2 =  $rowItem["userId"];
		$name2 = $rowItem["userName"];
		}
?>

			<div>
				<ul class="breadcrumb">
					<li>
						<a href="#">सोसायटी</a> <span class="divider">/</span>
					</li>
					<li>
						<a href="#"> सेटिंग / प्रोफाईल</a>
					</li>
				</ul>
			</div>
			
			
			<div class="row-fluid sortable">
				<div class="box span12">
					<div class="box-header well" data-original-title>
						<h2><i class="icon-edit"></i> माहिती</h2>
						<div class="box-icon">
							<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>
						</div>
					</div>
					<div class="box-content">
						<form class="form-horizontal" id="frmStudReg" method="post" action="#" >
							<fieldset>
							<div class="row-fluid">
							<div class="span8 well">
							  <div>
							 
							  <div class="control-group" >
							  
								<label class="control-label" for="userId">सभासद / खाते क्र.</label>
								<div class="controls">
								  <input type="text" class="input-medium" id="userId" value=<?php echo $userId;?> disabled>
								</div>
							  </div>
							
							  <div class="control-group" style="float:left">
								<label class="control-label" for="userName">सभासदाचे नाव</label>
								<div class="controls">
								<textarea type="text" class="input-xlarge" id="userName" disabled><?php echo $userName;?></textarea>
								</div>
							  </div>
							    <div id="photo" style="float:right;">
							  <img src='../<?php echo $profilepic;?>' height='100px' width='100px'>
							  
							  </div>
							    <div class="control-group" style="clear:both">
								<label class="control-label" for="userOccu">हुद्दा </label>
								<div class="controls">
								  <input type="text" class="input-medium" id="userOccu" value=<?php echo $occupation;?> >
								</div>
							  </div>
							  <div class="control-group">
								<label class="control-label" for="userMobile">मोबाईल नंबर</label>
								<div class="controls">
								  <input type="text" class="input-medium" id="userMobile" value=<?php echo $userMobile;?>>
								</div>
							  </div>
							  
							   <div class="control-group">
								<label class="control-label" for="address">पत्ता</label>
								<div class="controls">
								  <textarea class="input-xlarge" id="address"><?php echo $address;?></textarea>
								</div>
							  </div>
							  
							 <div class="control-group">
								<label class="control-label" for="doj">सभासद दिनांक </label>
								<div class="controls">
								  <input type="text" class="input-small datepicker" id="doj"  value=<?php echo $doj;?> >
								  <span class="help-inline">[ dd - mm - yy ]</span>
								</div>
							  </div>
							   <div class="control-group">
								<label class="control-label" for="dor">निवृत्तीचे वर्ष </label>
								<div class="controls">
								  <input type="text" class="input-small" id="dor" value=<?php echo $dor;?> >
								  <span class="help-inline">[ २०१४ ]</span>
								</div>
							  </div>
							   <div class="control-group">
								<label class="control-label" for="dob">जन्म दिनांक</label>
								<div class="controls">
								  <input type="text" class="input-small datepicker" id="dob" value=<?php echo $dob;?>  >
								  <span class="help-inline">[ dd - mm - yy ]</span>
								</div>
							  </div>
							     <div class="control-group">
								<label class="control-label" for="salary">मूळ पगार </label>
								<div class="controls">
								  <input type="text" class="input-medium" id="salary" value=<?php echo $salary;?> >
								  <span class="help-inline"></span>
								</div>
							  </div>
							      <div class="control-group">
								<label class="control-label" for="w1">जामीनदार ( १ )</label>
							<div class="controls">
							
								  <input type="text" class="input-medium" id="w11"  onblur="$('#w1').val($(this).val());" value=<?php echo $witness1;?>>
								  	<select id="w1" name="w1" onchange="loadDDL2(this.value)" value="">
								
								</select>
								<label class="control-label" for="w1">(<?php echo $name1;?>)</label>
								  <span class="help-inline"></span>
								</div>

							  </div>
							       <div class="control-group">
								<label class="control-label" for="w2">जामीनदार ( २ )</label>
								<div class="controls">
								 
								  <input type="text" class="input-medium" id="w22"  onblur="$('#w2').val($(this).val());" value=<?php echo $witness2;?>>
								   <select id="w2" name="w2" onchange="">
								</select>
								<label class="control-label" for="w1">(<?php echo $name2;?>)</label>
								  <span class="help-inline"></span>
								</div>
							  </div>
							       <div class="control-group">
								<label class="control-label" for="pic">फोटो  </label>
								<div class="controls">
								  <input type="text" class="input-medium" id="pic" value=<?php echo $profilepic;?> disabled>
								  <span class="help-inline"></span>
								</div>
							  </div>
							  <div class="control-group">
								<label class="control-label" for="un">संकेतांक</label>
								<div class="controls">
								  <input type="text" class="input-medium" id="un" value=<?php echo $un;?> disabled>
								</div>
							  </div>
							  
							  <div class="control-group">
								<label class="control-label" for="pass">पासवर्ड</label>
								<div class="controls">
								  <input type="text" class="input-medium" id="pass" value=<?php echo $pass;?>>
								</div>
							  </div>
							 </div>
						  </div>
						  </div>
						  
							<!-- Vikram 2 -->
							  
							
							  
							<span style="display:none;">
							<a href="#" id="alertError" class="noty" data-noty-options='{"text":"Invalid Data..!","layout":"bottom","type":"error"}'></a>  
							<a href="#" id="alertSuccess" class="noty" data-noty-options='{"text":"Form Saved Successfuly..!","layout":"bottom","type":"success"}'></a>
							</span>
							  <div class="form-actions">
								<button id="btnpSubmit" class="btn btn-primary"> जतन करा </button>
							  </div>
							  
							</fieldset>
						  </form>
					
					</div>
				</div><!--/span-->
			
			</div><!--/row-->

 
<?php include('footer.php'); 
?>
