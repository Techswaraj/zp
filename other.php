<?php
include('header.php');
include_once("config.php");
$loadJs='1';
 require 'vendor/autoload.php';
    ini_set('error_reporting', E_ALL);
?>
			<div>
				<ul class="breadcrumb">
					<li>
						<a href="#">सोसायटी</a> <span class="divider">/</span>
					</li>
					<li>
						<a href="#"> खाते उतारा</a>
					</li>
				</ul>
			</div>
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
                                      //  echo "<pre>",print_r($rowData),"</pre>";
                                       
                                        foreach ($rowData as $excelRow ) {
                                                $sql=mysql_query("SET NAMES utf8");
                                              	$sql   = "select max(id) as id from account_dtls";
												$query = mysql_query($sql);												
												if($query=="")
												 $id=1;
												 else
												 { 
												 	$res=mysql_fetch_array($query);
												    $id=$res['id'];
												    $id=$id+1;
												 }  
                                                 $dttt=date("d-m-Y",PHPExcel_Shared_Date::ExcelToPHP($excelRow['2']));                                                                           
                                              $sql="insert into account_dtls values('$id','".$excelRow['1']."', '".$dttt."', '".$excelRow['3']."', '".$excelRow['4']."','".$excelRow['5']."','".$excelRow['6']."','".$excelRow['7']."','".$excelRow['8']."','".$excelRow['9']."','".$excelRow['10']."','".$excelRow['11']."','".$excelRow['12']."','".$excelRow['13']."','".$excelRow['14']."','".$excelRow['15']."','', '".$excelRow['16']."', '".$excelRow['17']."', '".$excelRow['18']."','".$excelRow['19']."','','".$excelRow['20']."','".$excelRow['21']."','".$excelRow['22']."','".$excelRow['23']."','".$excelRow['24']."','".$excelRow['25']."','".$excelRow['26']."','')";					    											  
                                             $query=mysql_query($sql);
                                                // echo $query;                                                
                                       }   
                                   }  
                                   echo "<script>alert('फाईल अपलोड झाली आहे');$('#fileUpload').removeAttr('disabled');</script>";                                                                               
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

                //echo "erroe no 1 else";
            }
            //echo $newname;
         //unlink($newname);
        /*  exele file operations */
?>					
			<div class="row-fluid sortable">
				<div class="box span12">
					<div class="box-header well" data-original-title>
						<h2><i class="icon-edit"></i> खाते उतारा</h2>
						<div class="box-icon">
							<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>
						</div>
					</div>
					<div class="box-content">
						<form action="other.php" method="POST" id="uploadfile" enctype="multipart/form-data" >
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
				</div><!--/span-->			
			</div><!--/row-->
<?php include('footer.php'); ?>
