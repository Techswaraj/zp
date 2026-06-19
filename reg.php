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
							
								<div class="controls">
								  <select id="searchkey" style="height:30px;">
								      <option value=""><b>निवडा</b></option>
								        <option value="type">पेंडिंग मेंबर्स </option>
								      <option value="number">खाते क्रमांक</option>
								  	  <option value="name">नाव</option>
								  	   <option value="mobile">मोबाईल</option>
								  	  
								  </select>
								  <input type="text" class="input-medium" id="sabhasadsearch" style="height:30px;width:360px;margin-bottom: 0px;">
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
			     <?php 
			     $result=mysql_query("SET NAMES utf8");
							$result2 = mysql_query("SELECT * FROM members where userType=3");
							$count2=mysql_num_rows($result2);

			     ?>
					<div class="box-header well" data-original-title>
						<h2><i class="icon-th"></i> एकूण सभासद - <?php 	echo $count1;?></h2>
					
					</div>
						<div class="box-header well" data-original-title>
						<h2><i class="icon-eye-open "></i> पेंडिंग  सभासद - <?php 	echo $count2;?></h2>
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
					  <!-- File Upload -->
					  <?php
					   $newname="";
				
            if((!empty($_FILES["filename"]) && ($_FILES['filename']['error'] == 0))) 
            {
                //echo"<pre>",print_r($_FILES),"</pre>";
                //type checking  if excel file is the ror not
                echo "<script type='text/javascript'>$('#fileUpload').attr('disabled','true');</script>";	   
                $filename = basename($_FILES['filename']['name']);
                $ext = substr($filename, strrpos($filename, '.') + 1);
               // $file = $_POST['deposit'];
                
                if(($ext == "csv") || ($ext == "xls")||($ext == "xlsx")){
                        
                        //echo "<br><b> Yes it is  excel  file: ".$ext."</b><br>";
                        
                        $newname = "upload/";
                        $newname = $newname.basename($_FILES['filename']['name']);                      
                         // $newname;
                         if (!file_exists($newname)) {
                            
                          //  echo "Checking if file exists <br>";
                            
                                if(move_uploaded_file($_FILES['filename']['tmp_name'],$newname))
                                {
                                    
                                   $inputFileName = $newname;

                                    //  Read your Excel workbook
                                    try {
                                        $inputFileType = PHPExcel_IOFactory::identify($inputFileName);
                                        $objReader = PHPExcel_IOFactory::createReader($inputFileType);
                                        $objPHPExcel = $objReader->load($inputFileName);
                                    } catch(Exception $e) {
                                        die('Error loading file "'.pathinfo($inputFileName,PATHINFO_BASENAME).'": '.$e->getMessage());
                                    }

                                    //  Get worksheet dimensions
                                    $sheet = $objPHPExcel->getSheet(0); 
                                    $highestRow = $sheet->getHighestRow(); 
                                    $highestColumn = $sheet->getHighestColumn();
                                    "Row: $highestRow . Column: $highestColumn <br>";
                                    //  Loop through each row of the worksheet in turn
                                    $resp="";
                                    for ($row = 1; $row <= $highestRow; $row++){ 
                                        $rowData = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $row,NULL,TRUE,FALSE);
                                       // echo "<pre>",print_r($rowData),"</pre>";
                                     
                                  foreach ($rowData as $excelRow ) { 
                                        //echo print_r($excelRow);                                                                               	                                     
                                      	  	if($excelRow['0'] != "")
                                      	  	 {	
                                      	  	 	//print_r($excelRow);
                                              $user="";
                                              $pass="";
                                               if($excelRow['2'] != "")
                                                {	

													$sql   = "select max(msg_id) as id from msg";
													$query = mysql_query($sql);													
													if($query=="")
													 $id=1;
													 else
													 { $res=mysql_fetch_array($query);
													   $id=$res['id'];
													   $id=$id+1;
													  }	
													  //echo $id;
													 
													 $name=$excelRow['1']; 
													 $mob=$excelRow['2'];
													 $user=$excelRow['0'];
													 $pass=$excelRow['0']+rand(1,2147483647-12345)+12345; 
                                                    $img=$user.".jpg";
													 settype($user, 'string');
													 settype($pass, 'string');
													   $hxuser = String2Hex($user);
		    	  									   $fhxuser=adddelim($hxuser);
		    	  									     $hxpass = String2Hex($pass);
		    	  									    $fhxpass=adddelim($hxpass);
$msg1="प्रिय सभासद, हा संदेश आपणास अ.नगर जि.प.सर्व्हन्ट्स को.ऑप क्रेडीट सोसायटी लि.,अहिल्यानगर कडून पाठवण्यात येत आहे. सोसायटीच्या वेबसाईटवर आपले अकांउट तयार झाले आसून त्यावरील तुमचे युजरनेम:  " . $user . "  पासवर्ड: " . $pass . "  हा आहे. लॉगीन करण्यासाठी www.nagarzpsociety.org या संकेतस्थळावर जा. धन्यवाद...!";

                               $template_id="1507161709552497603";
							   $username="zpsocnagar";
                               $password ="Shri@9876";
                               $sender="ZPSOCE";
											//$url="https://login.bulksmsgateway.in/unicodesmsapi.php?user=zpsocnagar&password=Shri@9876&mobilenumber=$mob&senderid=ZPSCSL&message=$msg&type=3"; 				 
							$url="http://api.bulksmsgateway.in/unicodesmsapi.php?username=".urlencode($username)."&password=".urlencode($password)."&mobilenumber=".urlencode($mob)."&senderid=".urlencode($sender)."&message=".urlencode($msg1)."&type=".urlencode('3')."&template_id=".urlencode($template_id);

                                        			  $curl = curl_init();
													  curl_setopt_array($curl, array(
													  CURLOPT_RETURNTRANSFER => 1,
													  CURLOPT_URL => $url,
	                                                  )); 

	                                                   $resp = curl_exec($curl);
													    curl_close($curl);
														//echo $resp;
														if ($resp!="")
		                                                  {   

																 $sql= "insert into msg values('".$id."','".$msg1."')";
																 $query=mysql_query($sql); 
														     	 
																 if($query!="")
																 {
																 	 $sql   = "select max(id) as id from sent_to";
																	$query = mysql_query($sql);				
																	if($query=="")
																	 $idd=1;
																	 else
																	 { $res=mysql_fetch_array($query);
																	   $idd=$res['id'];
																	   $idd=$idd+1;
																	 }	

																    $sql1= "insert into sent_to values('".$idd."','".$excelRow['0']."','".$id."','".date("h:i:sa")."','".date("d-m-Y")."','1')";
																	$query1 = mysql_query($sql1);
																	if($query1>0)
															          {
															               $sql="INSERT INTO members values('".$excelRow['0']."','".$excelRow['1']."','".$excelRow['2']."','".$excelRow['3']."','".date("d-m-Y",PHPExcel_Shared_Date::ExcelToPHP($excelRow['4']))."','".date("d-m-Y",PHPExcel_Shared_Date::ExcelToPHP($excelRow['5']))."','".$user."','".$pass."','".$excelRow['8']."','".$excelRow['9']."','".$excelRow['10']."','','".$img."','".$excelRow['12']."','0')";					                                                      
					                                                       $query=mysql_query($sql); 

															          	  /* $s="select userId FROM members WHERE userType=0";
															          	   $q=mysql_query($s);
															          	   while ($row = mysql_fetch_array($q)) 
															          	   {
															          	   	   if($row['userId'] != $excelRow['0'])
															          	   	   {
															          	   	   	   $sql="INSERT INTO members values('".$excelRow['0']."','".$excelRow['1']."','".$excelRow['2']."','".$excelRow['3']."','".date("d-m-Y",PHPExcel_Shared_Date::ExcelToPHP($excelRow['4']))."','".date("d-m-Y",PHPExcel_Shared_Date::ExcelToPHP($excelRow['5']))."','".$user."','".$pass."','".$excelRow['8']."','".$excelRow['9']."','".$excelRow['10']."','','".$excelRow['11']."','".$excelRow['12']."','0')";					                                                      
					                                                               $query=mysql_query($sql);
															          	   	   }
															          	   	   else
															          	   	   {
															          	   	   	 
															          	   	   	  echo "<script>alert('अकांउट नं '".$excelRow['0']."' उपलब्ध  आहे  ')</script>";
															          	   	   }

															          	   }*/
															              

																	 }		
																 }

												     }/* end of $resp if*/		 
												    

												}/*end of #excelRow['2'] */  

			 									
			                                  }
			                                /* else
			                                   {
			                                   	   echo "<div class='alert alert-danger' role='alert'>Sorry,Account no of    '".$excelRow['1']."'   is not available please fill account no and reload file....!</div>";
			                                   	  // echo "<script>alert('Sorry,Account no of    '".$excelRow['1']."'   is not available please fill account no and reload file....!');</script>";
			                                   } */   


                                      } //for each                                    
                                    } //for
                                    //echo "<br>".$resp;                                  
                                    if($resp != "")
                                    {
                                    	echo "<script>alert('फाईल अपलोड झाली आहे.'); $('#fileUpload').removeAttr('disabled');</script>";
                                    }
                                    else
                                    {
                                    	echo "<script>alert('फाईल अपलोड करण्यास अयशस्वी कृपया पुन्हा प्रयत्न करा .........!');</script>";
                                    }
                                                                         
                                }else{
                                    echo "NOT MOVED ";
                                }
                                 unlink($newname);
                        }else{
                            echo "<div class='alert alert-danger' role='alert'><span class=\"glyphicon glyphicon-file\" > </span>  ".$_FILES['filename']['name']." file already exists.\"</div>";
                        }   
                        
                }else{
                    //echo "error no 2";
                }
               
            }
            else
            {   
               //echo "Choose File to upload";
            }
       
        		//  unlink($newname);
					  ?>
					  			<div class="box-content">
						<form  action="reg.php" method="POST" id="uploadfile" enctype="multipart/form-data" >
							<fieldset>
							<div class="row-fluid">
							<div class="span8 well">
							  
							  <div class="control-group">
								<label class="control-label" for="file">फाईल निवडा</label>
								<div class="controls">
								  <input type="file" name="filename" class="form-control" id="filename" required>
								  <button id="fileUpload" class="btn btn-primary" type="submit" > जतन करा </button>
								</div>
								 
							  </div>
							 
							  
						  </div>
						  </div>
						  
							<!-- Vikram 2 -->
							 
							<span style="display:none;">
							<a href="#" id="alertError" class="noty" data-noty-options='{"text":"Invalid Data..!","layout":"bottom","type":"error"}'></a>  
							<a href="#" id="alertSuccess" class="noty" data-noty-options='{"text":"Form Saved Successfuly..!","layout":"bottom","type":"success"}'></a>
							</span>
							 
							</fieldset>
						  </form>
					<table id="displayContent">
					</table>
					
					</div>


					  <!-- End of Uploading  -->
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
