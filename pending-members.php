<?php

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


include('header.php');
include_once("config.php");
$sqlSelect=mysql_query("SET NAMES utf8");

 require 'vendor/autoload.php';
    ini_set('error_reporting', E_ALL);
		
$loadJs='1';

?>
<script src="js/XHR2.js"></script>
			<div>
				<ul class="breadcrumb">
					<li>
						<a href="#">सोसायटी</a> <span class="divider">/</span>
					</li>
					<li>
						<a href="#"> सभासद</a>
					</li>
				</ul>
			</div>
			 <div>
                                   <div class="control-group">
								<label class="control-label" for="search">शोधा :--></label>
								<div class="controls">
								  <select id="searchkey" style="height:30px;">
								      <option value="">--निवडा--</option
								       <option value="type">पेंडिंग </option>>
								      <option value="number">खाते क्रमांक</option>
								  	  <option value="name">नाव</option>
								  	   <option value="mobile">मोबाईल</option>
								  	  
								  </select>
								  <input type="text" class="input-medium" id="sabhasadsearch" style="height:30px;width:360px;">
								</div>
					</div> 
<!-- sabhasad table -->
                        </div>
			<div class="row-fluid sortable">
			
						  
						  </style>
			<div class="box span12">
			     <?php 
			     $result=mysql_query("SET NAMES utf8");
							$result1 = mysql_query("SELECT * FROM members");
							$count1=mysql_num_rows($result1);

			     ?>
					<div class="box-header well" data-original-title>
						<h2><i class="icon-th"></i> एकूण सभासद - <?php 	echo $count1;?></h2>
					</div>
					<div class="box-content">
					<ul id="fixed" >
								  <li style="width:90px;"> खाते क्र.</li>
								  <li style="width:125px;">सभासदाचे नाव</li>
								  <li style="width:110px;">मोबाईल नंबर</li>
								  <li style="width:500px;">पत्ता</li>
								  <li style="width:84px;">रुजू दिनांक</li>
								  <li style="width:84px;">जन्म दिनांक</li>

                                                                  
								  
							  </ul>
					 <div class="scrollable" style="position:relative;overflow:scroll; max-height:350px;">
						 <style type="text/css">
						  #fixed{
						  		margin: 0px;
								width:1042px;
							
								height:50px;
						   		background-color: #fafafa;
						   		border-bottom:1px solid #cccccc;
						   		border-top:1px solid #cccccc;  
								border-left:1px solid #cccccc;
						   		border-right:1px solid #cccccc;
						  }
						   #fixed li{
						   	text-align: center;
						   		border-right:1px solid #cccccc; 
								float:left;
								font-weight: bold;
								font-size:16px; 
								display:inline;
								line-height: 50px;

						  }
						  </style>
						  
						 

						<table class="table table-bordered bootstrap-datatable" id="tblMembers">
						  <thead>
							  <tr id="header" style="background-color:#fafafa;">
								  <th>सभासद / खाते क्र.</th>
								  <th>सभासदाचे नाव</th>
								  <th>मोबाईल नंबर</th>
								  <th>पत्ता</th>
								  <th>रुजू दिनांक</th>
								  <th>जन्म दिनांक</th>
								  <th></th>
							  </tr>
							  
						  </thead>   
						 
						  <tbody id="allmem">
							
						  </tbody>
					  </table>
					  </div>
					
					</div>
			</div><!--/span-->
			</div>
					
			<div class="row-fluid sortable">
				<div class="box span12">
					<div class="box-header well" data-original-title>
						<h2><i class="icon-edit"></i> नवीन सभासद नोंद</h2>
						<div class="box-icon">
							<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>
						</div>
					</div>
					<div class="box-content">
						<form class="form-horizontal" id="frmStudReg" method="post" enctype="multipart/form-data" action="regResponse.php" >
							<fieldset>
							<div class="row-fluid">
							<h6>सभासदा बद्दलची माहिती</h6>
							<div class="span8 well">
							  <div>
							 
							  <div class="control-group">
								<label class="control-label" for="userId">सभासद / खाते क्र.</label>
								<div class="controls">
								  <input type="text" class="input-medium" name="userId" id="userId">
								</div>
							  </div>
							  
							   <div class="control-group" style="float:left">
								<label class="control-label" for="userName">सभासदाचे नाव</label>
								<div class="controls">
								<textarea type="text" class="input-xlarge" name="userName" id="userName"></textarea>
								</div>
							  </div>
							    <div id="photo" style="float:right;">
							  <img id='profpic' src="" height='100px' width='100px'>
							  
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
							  <div class="control-group">
								<label class="control-label" for="dor">निवृत्तीचे वर्ष </label>
								<div class="controls">
								  <input type="text" class="input-small" name="dor" id="dor" value="">
								  
								  <span class="help-inline">[ २०१४ ]</span>
								</div>
							  </div>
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
							     <div class="control-group">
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
							  </div>
							     
								<div class="control-group">
								 <label class="control-label" for="file">फोटो निवडा</label>
<div>
<div class="uploader" id="uniform-fileInput"><input class="input-file uniform_on" id="pic" name="pic" type="file"><span class="filename" >No file selected</span><span class="action">Choose File</span>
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
							  </div>
							  <div class="control-group">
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
								<button id="btnReset" class="btn" type="reset">&nbsp; पुसा &nbsp;</button>
								&nbsp;&nbsp;
								<input type="submit" id="btnReg" class="btn btn-primary" value="जतन करा "></input>
	&nbsp;&nbsp;
								<input type="submit" id="btnUpdate" class="btn btn-success" value="बदल  करा " ></input>
							  </div>
							  
							</fieldset>
						  </form>
					
					</div>
				</div><!--/span-->
			
			</div><!--/row-->


<?php include('footer.php'); ?>
