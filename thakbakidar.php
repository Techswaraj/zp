<?php 
  include('header.php');
  require('config.php');
  require 'vendor/autoload.php';
    ini_set('error_reporting', E_ALL);
    $loadJs='1';
 ?>
			<div>
				<ul class="breadcrumb">
					<li>
						<a href="#">सोसायटी </a> <span class="divider">/</span>
					</li>
					<li>
						<a href="#">थकबाकीदार </a>
					</li>
				</ul>
			</div>
			<div class="row-fluid sortable">
				<div class="box span12">
					<div class="box-header well" data-original-title>
						<h2><i class="icon-picture"></i> थकबाकीदार</h2>
						<div class="box-icon">
							<a href="#" class="btn btn-setting btn-round"><i class="icon-cog"></i></a>
							<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>
							<a href="#" class="btn btn-close btn-round"><i class="icon-remove"></i></a>
						</div>
					</div>				
<!-- Creditors file upload -->	
    <!-- File Upload -->
					  <?php
					  $newname = "";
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
                        

                        // echo $newname;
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
                                    for ($row = 2; $row <= $highestRow; $row++){ 
                                        $rowData = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $row,NULL,TRUE,FALSE);
                                        //echo "<pre>",print_r($rowData),"</pre>";                                     
                                  foreach ($rowData as $excelRow ) {                                                                                	                                      	  		
                                           if(($excelRow['0']!="") && ($excelRow['2']!=""))
                                           {                                                                                	 			                                   
													$sql   = "select max(c_id) as id from thakbakidar";
													$query = mysql_query($sql);
											
													if($query=="")
													 $id=1;
													 else
													 { $res=mysql_fetch_array($query);
													   $id=$res['id'];
													   $id=$id+1;
													 }																							
													 	 $sql=mysql_query("SET NAMES utf8");
														 $sql= "insert into thakbakidar values('".$id."','".$excelRow['0']."','".$excelRow['2']."','0','".$excelRow['3']."','0')";
									//	echo $sql;
										$query=mysql_query($sql);  
											 //echo $query;
														 if($query!="")
														 {
														 	
														 }

											}/* end of conditional if*/			 

                                       }/* End of for each */                                      
                                    }/* End of for loop */ 
                                    echo "<script>alert('फाईल जतन केली आहे.');$('#fileUpload').removeAttr('disabled');</script>";                                       
                                }else{
                                    echo "NOT MOVED ";
                                }
                                unlink($newname);
                        }else{
                            echo "<div class='alert alert-danger' role='alert'><span class=\"glyphicon glyphicon-file\" > </span>  ".$_FILES['filename']['name']." फाईल उपलब्ध आहे कृपया फाईलचे नाव बदलून पुन्हा अपलोड करा..</div>";
                        }   
                        
                }else{
                    //echo "error no 2";
                }
            }
            else
            {   
               //echo "Choose File to upload";
            }
        /*  exele file operations */

					  ?>
					  
					  		<div class="box-content">
						<form  action="thakbakidar.php" method="POST" id="uploadfile" enctype="multipart/form-data" >
							<fieldset>
							<div class="row-fluid">
							<div class="span8 well">							  
							  <div class="control-group">
								<label class="control-label" for="file">फाईल निवडा</label>
								<div class="controls">
								  <input type="file" name="filename" class="form-control" id="filename" required>
								  <button id="fileUpload" class="btn btn-primary" type="submit" > जतन करा </button>
						<br>
                    <a class="pdf" href="upload/thakbakidar_sample.xls" target="_blank">>>Sample File- .xls </a>
                    
                     	</div>								 
							  </div>	</form>						 				</div>			  
						  </div>
						  </div>
<!-- End of file upload -->	
					  	<!--div class="box-content">
						
							<fieldset>
					  <div class="row-fluid">
					  <div class="span8 well">							  

						  	<form  action="due_amount.php" method="POST">
							   <div class="control-group">
								<label class="control-label" for="total"> एकूण थकबाकी/जमा </label>
								<div class="controls">
								  <input type="text" name="recived_amt" class="form-control" id="recived_amt" required style="height:30px;">
								  <button  class="btn btn-primary" type="submit" > जतन करा </button> 	</form>
		 <--?php 
			     $result=mysql_query("SET NAMES utf8");
			     $query = "SELECT * FROM `master` ORDER BY `id` DESC LIMIT 1";
$result=mysql_query($query);
							while($rowItem = mysql_fetch_array($result)){
		$rec_due_amt = $rowItem["rec_due_amt"];
		
							    
							}


			     ?></form>
					<div class="box-header well" data-original-title>
						<h2><--?php echo $rec_due_amt;?></h2>
					
					</div>
								</div>								 
							  </div>	
						  </div>
						   </div>   </div-->
						   
						   
					  				
					<div class="box-content">
					 <div class="control-group">
								<label class="control-label" for="search">शोधा :--></label>
								<div class="controls">
								  <select id="searchcredit" style="height:30px;">
								      <option value="">--निवडा--</option>
								  	  <option value="name">नाव</option>
								  	   <option value="number">खाते क्रमांक</option>
								  	  <option value="mobile">मोबाईल</option>
								  </select>
								  <input type="text" class="input-medium" id="inputcredit" style="height:30px;width:360px;">
								  <input type="hidden" class="input-medium" id="creditid">
								  <input type="hidden" class="input-medium" id="creditmob">
								  <!--button class="btn btn-primary" type="submit" id="btndsendmsg">संदेश पाठवा</button-->
								  <button class="btn btn-danger" type="submit" id="btndelete"> काढून टाका </button>								  
								</div>
					</div> 
<!-- sabhasad table -->
				<div>
					<ul id="fixed" >
								  <li style="width:233px;"> निवडा</li>
								  <li style="width:221px;">थकबाकीदाराचे नाव</li>
								  <li style="width:207px;">मोबाईल नंबर</li>
								  <li style="width:215px;">पत्ता</li>
								  <li style="width:145px;">थकबाकी</li>								 
							  </ul>
					 <div class="scrollable" style="position:relative;overflow:scroll; max-height:350px;">
						 <style type="text/css">
						  #fixed{
						  		margin: 0px;
								width:1026px;
							
								height:50px;
						   		background-color: #fafafa;
						   		border-bottom:1px solid #cccccc;
						   		border-top:1px solid #cccccc;  
								border-left:1px solid #cccccc;
						   		/*border-right:1px solid #cccccc;*/
						  }
						   #fixed li{
						   /*	text-align: center;*/
						   		border-right:1px solid #cccccc; 
								float:left;
								font-weight: bold;
								font-size:13px; 
								display:inline;
								line-height: 50px;

						  }
						  </style>
						<table class="table table-bordered bootstrap-datatable" id="tblMembers">
						  <thead>
							  <tr id="header" style="background-color:#fafafa;">
							      <th><label class="checkbox-inline">
                                              <input type="checkbox" name="SelectAll" class="SelectAll" id="SelectAll"> 
                                      सर्व  निवडा </label>
								  </th>
								  <th>थकबाकीदाराचे नाव</th>
								  <th>मोबाईल नंबर</th>
								  <th>पत्ता</th>								 
								  <th>थकबाकी</th>	 
							  </tr>
						  </thead>   
						  <tbody id="all_creditors">							
						  </tbody>
					  </table>
					</div>  
				</div>				 
			 			<!-- <label class="control-label" for="search"><b>थकबाकी:</b></label> -->
<?php
     $sqlSelect=mysql_query("SET NAMES utf8");
     $sqlSelect ="SELECT sum(amount) FROM  thakbakidar,members WHERE members.userId=thakbakidar.userId   AND thakbakidar.paid=0";      
			 $result=mysql_query($sqlSelect);	
			 if($result>0)
			 {									
				 while($rowCat =mysql_fetch_array($result))
				 {
				    /*echo $rowCat['sum(amount)'];*/

?>
   <div class="box-content clist">
            <div class="controls">
			    <b>थकबाकी&nbsp;:&nbsp; <?php echo $rowCat['sum(amount)'];  ?>&nbsp;   रुपये.</b>
			</div>
  </div>	
<?php
     }
  } 
?>			 			
<!-- Max Amount -->	
<?php
     $sqlSelect ="SELECT max(amount),members.userName,members.userMobile,members.address FROM  thakbakidar,members WHERE members.userId=thakbakidar.userId   AND thakbakidar.paid=0";      
			 $result=mysql_query($sqlSelect);	
			 if($result>0)
			 {									
				 while($rowCat =mysql_fetch_array($result))
				 {
				    echo $rowCat['sum(amount)'];
?>
   <!--div class="box-content clist">
            <div class="controls">
            <div style="color:red;">
                सभासदाचे नाव&nbsp;:&nbsp; <?php echo $rowCat['userName'];  ?>&nbsp;<br>
                मोबाईल नंबर&nbsp;:&nbsp; <?php echo $rowCat['userMobile'];  ?>&nbsp;<br>
                पत्ता&nbsp;:&nbsp; <?php echo $rowCat['address'];  ?>&nbsp;<br>  
			    थकबाकी&nbsp;:&nbsp; <?php echo $rowCat['max(amount)'];  ?>&nbsp;  रुपये.<br>
			</div>
			</div>
  </div-->	
<?php
     }
  } 
?>			 	
<!--End of sabhasad table -->
				</div><!--/span-->			
			</div><!--/row-->
				</div><!--/span-->			
			</div><!--/row-->  
<?php include('footer.php'); ?>
