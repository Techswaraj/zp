<?php 
  include('header.php');
  require('config.php');
  require 'vendor/autoload.php';
    ini_set('error_reporting', E_ALL);
    $loadJs='1';
 ?>
 <!-- Code for File Upload -->
    <?php
            
 if(isset($_POST['saveimg'])) 
   {
	        $newname = "";
	if((!empty($_FILES["filename"]) && ($_FILES['filename']['error'] == 0))) 
	    {
	        $nid=$_POST['newstitle'];
			$img=$_POST['imgname'];
			/*$kphno=$_POST['kphno'];  */           
	        $filename = basename($_FILES['filename']['name']);
	        $ext = substr($filename, strrpos($filename, '.') + 1);                                     
	                $newname = "upload/";
	                $newname = $newname.basename($_FILES['filename']['name']);                       
	                // echo $newname;
	                /* if (!file_exists($newname)) {*/                            
	                  //  echo "Checking if file exists <br>";                            
	                        if(move_uploaded_file($_FILES['filename']['tmp_name'],$newname))
	                        {                                                                                                                                              
	                                        $sql=mysql_query("SET NAMES utf8");
	                                      	$sql   = "select max(imgid) as id from newsimg";
											$query = mysql_query($sql);												
											if($query=="")
											{
												$id=1;
											}												 
											 else
											 { 
											 	$res=mysql_fetch_array($query);
											    $id=$res['id'];
											    $id=$id+1;
											 }                                                                                                                          
	                                      $sql="insert into newsimg values('".$id."','".$nid."', '".$img."', '".$newname."', '1')";

	                                     $query=mysql_query($sql);                                            
	                          
	                           echo "<script>alert('फोटो फाईल अपलोड झाली आहे');</script>";                                                                               
	                        }else{
	                            echo "NOT MOVED ";
	                        }
	                       // unlink($newname); 
	               /* }else{
	                    echo "<div class='alert alert-danger' role='alert'><span class=\"glyphicon glyphicon-file\" > </span>  ".$_FILES['filename']['name']." file already exists.\"</div>";
	                } */                          
	       /* }else{
	            //echo "error no 2";
	        }*/
	    }
}    

if(isset($_POST['updateimg'])) 
{
     $newname = "";
	if((!empty($_FILES["filename"]) && ($_FILES['filename']['error'] == 0))) 
	    {
	    	$id=$_POST['nimg_id'];
	        $nid=$_POST['newstitle'];
			$img=$_POST['imgname'];
			/*$kphno=$_POST['kphno'];  */           
	        $filename = basename($_FILES['filename']['name']);
	        $ext = substr($filename, strrpos($filename, '.') + 1);                                     
	                $newname = "upload/";
	                $newname = $newname.basename($_FILES['filename']['name']);                       
	                // echo $newname;
	               /*  if (!file_exists($newname)) {  */                          
	                  //  echo "Checking if file exists <br>";                            
	                        if(move_uploaded_file($_FILES['filename']['tmp_name'],$newname))
	                        {    
	                            $sql=mysql_query("SET NAMES utf8");                                                                                                                                          	                                                                                                                                                               
	                            $sql="update newsimg set newsid='".$nid."',imgtitle='".$img."',imgpath='".$newname."' WHERE imgid='".$id."'";
	                            $query=mysql_query($sql);                                                              
	                            echo "<script>alert('फोटो फाईलमध्ये बदल केला आहे');</script>";                                                                               
	                        }else{
	                            echo "NOT MOVED ";
	                        }
	                       // unlink($newname); 
	                /*}else{
	                    echo "<div class='alert alert-danger' role='alert'><span class=\"glyphicon glyphicon-file\" > </span>  ".$_FILES['filename']['name']." file already exists.\"</div>";
	                }   */                        
	       /* }else{
	            //echo "error no 2";
	        }*/
	    }
}  

?>					




 <!-- End of File Upload -->
		<div>
				<ul class="breadcrumb">
					<li>
						<a href="#">सोसायटी </a> <span class="divider">/</span>
					</li>
					<li>
						<a href="#">चालु घडामोडी </a>
					</li>
				</ul>
			</div>			
			
			<div class="row-fluid sortable">
				<div class="box span12">
					<div class="box-header well" data-original-title>
						<h2><i class="icon-edit"></i>चालु घडामोडी</h2>
						<div class="box-icon">
							<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>
						</div>
					</div>
					<div class="box-content">
						<form class="form-horizontal">
							<fieldset>
							<div class="row-fluid">
							<div class="span8 well">
							  <div>
							 
							  <div class="control-group" >
							  
								<label class="control-label" for="newsname">मुख्य बातमी :</label>
								<div class="controls">
								  <input type="hidden" id="news_id">
								  <input type="text" class="input-small" id="newsname" style="height:9px;width:250px;">
								</div>
							  </div>
							
							  <div class="control-group" style="float:left">
								<label class="control-label" for="newsdetails">सविस्तर माहिती :</label>
								<div class="controls">
								<textarea class="input-medium" id="newsdetails" style="margin:0px;width:253px;height:36px;"></textarea>
								<!-- <input type="text" class="input-medium" id="newsdetails" style="height:9px;width:250px;"> -->
								</div>
							  </div>							   
							    <div class="control-group" style="clear:both">
								<label class="control-label" for="newsdate">दिनांक : </label>
								<div class="controls">
								   <input type="text" class="input-small datepicker" id="ndate" value="" style="width:250px;height:8px;">
								  <span class="help-inline">[ dd - mm - yy ]</span>
								</div>
							  </div>							  						  
						<div class="form-actions">
							 <button type="submit" class="btn btn-primary" name="savenews" id="savenews" > जतन करा </button>
							  <button type="submit" class="btn btn-success" name="updatenews" id="updatenews" > बदल करा </button>
							   <button type="submit" class="btn btn-danger" name="deletenews" id="deletenews" > काढून टाका </button>
							  <button type="reset" class="btn btn-info">पुसा </button>
							</div>
							 </div>
						  </div>
						  </div>						  
							<!-- Vikram 2 -->							  														 							
							</fieldset>
						  </form>						 			  					
					</div>								 				
				</div><!--/span-->			 
			</div><!--/row-->
<!-- End of file upload -->				
					<div class="box-content">					 
<!-- sabhasad table -->
				<div>
					<ul id="fixed" >
								  <li style="width:42px;">अ.नं</li>
								  <li style="width:65px;">मुख्य बातमी</li>
								  <li style="width:670px;">सविस्तर माहिती</li>
								  <li style="width:49px;">दिनांक</li>
								   <li style="width:120px;">कृती</li>
								 <!-- <li style="width:145px;">अकाउंट नं</li>	  -->							 
							  </ul>
					 <div class="scrollable" style="position:relative;overflow:scroll; max-height:350px;">
						 <style type="text/css">
						  #fixed{
						  		margin: 0px;
								/*width:951px;*/
							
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
							      <th>अ.नं.</th>
							      <th>मुख्य बातमी</th>
								  <th>सविस्तर माहिती</th>
								  <th>दिनांक</th>
								  <th>कृती</th>								 
								  <!-- <th>अकाउंट नं</th>	 --> 
							  </tr>
						  </thead>   
						  <tbody id="all_news">							
						  </tbody>
					  </table>
					</div>  
				</div>				 
			 			<!-- <label class="control-label" for="search"><b>थकबाकी:</b></label> -->			 	
<!--End of sabhasad table -->
			 
 <!-- Image uploading -->
  <div class="box-content">
						<form  class="form-horizontal" action="newsupdate.php" method="POST" id="uploadfile" enctype="multipart/form-data">
							<fieldset>
							<div class="row-fluid">
							<div class="span8 well">
							  <div>
							 
							  <div class="control-group" >
							  
								<label class="control-label" for="newsname">मुख्य बातमी :</label>
								<div class="controls">
								  <input type="hidden" id="nimg_id" name="nimg_id">
								  <select id="newstitle" name="newstitle"  class="newstitle"></select>
								</div>
							  </div>
							
							  <div class="control-group" style="float:left">
								<label class="control-label" for="imgname">फोटो नाव :</label>
								<div class="controls">
								<input type="text" class="input-medium" id="imgname" name="imgname" style="height:9px;width:250px;">
								</div>
							  </div>							   
							    <div class="control-group" style="clear:both">
								<label class="control-label" for="filename">फोटो निवडा : </label>
								<div class="controls">
								   <input type="file" name="filename" class="form-control" id="filename" required>
								</div>
							  </div>							  						  
						<div class="form-actions">
							 <button type="submit" class="btn btn-primary" name="saveimg" id="saveimg" > जतन करा </button>
							  <button type="submit" class="btn btn-success" name="updateimg" id="updateimg" > बदल करा </button>
							   <button type="submit" class="btn btn-danger" name="deleteimg" id="deleteimg" > काढून टाका </button>
							  <button type="reset" class="btn btn-info">पुसा </button>
							</div>
							 </div>
						  </div>
						  </div>						  
							<!-- Vikram 2 -->							  														 							
							</fieldset>
						  </form>						 			  					
					</div>	
        <div>
					<ul id="fixed1" >
								  <li style="width:69px;">अ.नं</li>
								  <li style="width:221px;">मुख्य बातमी</li>
								  <li style="width:163px;">फोटो नाव</li>
								  <li style="width:297px;">फोटो मार्ग</li>
								   <li style="width:192px;">कृती</li>
								  <!-- <li style="width:145px;">अकाउंट नं</li> -->	 							 
							  </ul>
					 <div class="scrollable1" style="position:relative;overflow:scroll; max-height:350px;">
						 <style type="text/css">
						  #fixed1{
						  		margin: 0px;
								/*width:1026px;*/
							
								height:50px;
						   		background-color: #fafafa;
						   		border-bottom:1px solid #cccccc;
						   		border-top:1px solid #cccccc;  
								border-left:1px solid #cccccc;
						   		/*border-right:1px solid #cccccc;*/
						  }
						   #fixed1 li{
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
							  <tr id="header1" style="background-color:#fafafa;">
							      <th>अ.नं.</th>
							      <th>मुख्य बातमी</th>
								  <th>फोटो नाव</th>
								  <th>फोटो मार्ग</th>
								  <th>कृती</th>								 
								  <!-- <th>अकाउंट नं</th>	 --> 
							  </tr>
						  </thead>   
						  <tbody id="all_img">							
						  </tbody>
					  </table>
					</div>  
				</div>	


 <!-- End of img uploder -->
  	  </div><!--/span-->			
   </div><!--/row-->
 </div><!--/span-->			
</div><!--/row--> 

<?php include('footer.php'); ?>
