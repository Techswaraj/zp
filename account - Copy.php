<?php
include('header2.php');

include_once("config.php");
$loadJs='1';

?>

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
			
			<div class="row-fluid sortable">
			<div class="box span12">
					<div class="box-header well" data-original-title>
						<h2><i class="icon-th"></i> एकूण सभासद</h2>
					</div>
					<div class="box-content">
						<table class="table table-bordered bootstrap-datatable" id="tblMembers">
						  <thead>
							  <tr>
								  <th>सभासद / खाते क्र.</th>
								  <th>सभासदाचे नाव</th>
								  <th>मोबाईल नंबर</th>
								  <th>पत्ता</th>
								  <th>रुजू दिनांक</th>
								  <th>जन्म दिनांक</th>
								  <th></th>
							  </tr>
						  </thead>   
						  <tbody>
							<?php
							//$sqlSelect = "SELECT * from members WHERE userType = 0";
							$sqlSelect = "SELECT * from members WHERE userType = 0 ORDER BY id asc";

						
							$rsSelect=$conn->query($sqlSelect);
							$rsSelect->data_seek(0);
							while($rowCat = $rsSelect->fetch_array(MYSQLI_ASSOC)){
							echo '<tr id="'.$rowCat["userId"].'">
							<td>'.$rowCat["userId"].'</td>
							<td>'.$rowCat["userName"].'</td>
							<td>'.$rowCat["userMobile"].'</td>
							<td>'.$rowCat["address"].'</td>
							<td>'.$rowCat["doj"].'</td>
							<td>'.$rowCat["dob"].'</td>
							<th><a href="#" id="edit-'.$rowCat["userId"].'" class="btn btn-edit" ><i class="icon-edit"></i></a></th>
							</tr>';
							}
							$rsSelect->free();
							?>
						  </tbody>
					  </table>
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
						<form class="form-horizontal" id="frmStudReg" method="post" action="#" >
							<fieldset>
							<div class="row-fluid">
							<h6>सभासदा बद्दलची माहिती</h6>
							<div class="span8 well">
							  <div>
							 
							  <div class="control-group">
								<label class="control-label" for="userId">सभासद / खाते क्र.</label>
								<div class="controls">
								  <input type="text" class="input-medium" id="userId">
								</div>
							  </div>
							  
							  <div class="control-group">
								<label class="control-label" for="userName">सभासदाचे नाव</label>
								<div class="controls">
								  <input type="text" class="input-xlarge" id="userName">
								</div>
							  </div>
							  
							  <div class="control-group">
								<label class="control-label" for="userMobile">मोबाईल नंबर</label>
								<div class="controls">
								  <input type="text" class="input-medium" id="userMobile">
								</div>
							  </div>
							  
							   <div class="control-group">
								<label class="control-label" for="address">पत्ता</label>
								<div class="controls">
								  <textarea class="input-xlarge" id="address"></textarea>
								</div>
							  </div>
							  
							 <div class="control-group">
								<label class="control-label" for="doj">रुजू दिनांक</label>
								<div class="controls">
								  <input type="text" class="input-small datepicker" id="doj" value="">
								  <span class="help-inline">[ mm - dd - yyyy ]</span>
								</div>
							  </div>
							  
							   <div class="control-group">
								<label class="control-label" for="dob">जन्म दिनांक</label>
								<div class="controls">
								  <input type="text" class="input-small datepicker" id="dob" value="">
								  <span class="help-inline">[ mm - dd - yyyy ]</span>
								</div>
							  </div>
							  
							  <div class="control-group">
								<label class="control-label" for="un">संकेतांक</label>
								<div class="controls">
								  <input type="text" class="input-medium" id="un">
								</div>
							  </div>
							  
							  <div class="control-group">
								<label class="control-label" for="pass">पासवर्ड</label>
								<div class="controls">
								  <input type="text" class="input-medium" id="pass">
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
								<button id="btnSubmit" class="btn btn-primary"> जतन करा </button>
							  </div>
							  
							</fieldset>
						  </form>
					
					</div>
				</div><!--/span-->
			
			</div><!--/row-->

	<?php $conn->close(); ?>
<?php include('footer.php'); ?>