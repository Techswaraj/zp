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
						<a href="#">जमा थकबाकी </a>
					</li>
				</ul>
			</div>
			<div class="row-fluid sortable">
				<div class="box span12">
					<div class="box-header well" data-original-title>
						<h2><i class="icon-picture"></i>जमा थकबाकी</h2>
						<div class="box-icon">
							<a href="#" class="btn btn-setting btn-round"><i class="icon-cog"></i></a>
							<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>
							<a href="#" class="btn btn-close btn-round"><i class="icon-remove"></i></a>
						</div>
					</div>				

					  	
<!-- End of file upload -->	
					  	<div class="box-content">
						
							<fieldset>
					  <div class="row-fluid">
					  <div class="span8 well">							  

						  	<form  action="due_amount.php" method="POST">
							   <div class="control-group">
								<label class="control-label" for="total"> एकूण थकबाकी/जमा </label>
								<div class="controls">
								  <input type="text" name="recived_amt" class="form-control" id="recived_amt" required style="height:30px;">
								  <button  class="btn btn-primary" type="submit" > जतन करा </button> 	</form>
		 <?php 
			     $result=mysql_query("SET NAMES utf8");
			     $query = "SELECT * FROM `master` ORDER BY `id` DESC LIMIT 1";
$result=mysql_query($query);
							while($rowItem = mysql_fetch_array($result)){
		$rec_due_amt = $rowItem["rec_due_amt"];
		
							    
							}


			     ?></form>
					<div class="box-header well" data-original-title>
						<h2><?php echo $rec_due_amt;?></h2>
					
					</div>
								</div>								 
							  </div>	
						  </div>
						   </div>   </div>
						   
						
<!--End of sabhasad table -->
				</div><!--/span-->			
			</div><!--/row-->
				</div><!--/span-->			
			</div><!--/row-->  
<?php include('footer.php'); ?>
