<?php

ob_start();

include('header2.php');

include("config.php");
$loadJs='1';
$sql=mysql_query("SET NAMES utf8");
?>
<script type="text/javascript">
function showbank(ele){
   var id = $(ele).data('id');
   console.log(id);
   $.post('fetchbank.php',{action:'fetch',id:id},function(res){
      console.log(res);
       var a = JSON.parse(res);
        $("#bank_id").val(a.bank_id);
        $("#bankname").val(a.bank_name);
        $("#branch").val(a.branch);
        $("#IFSC").val(a.ifsc);
        $("#accountNo").val(a.acno);
        $("#address").val(a.address);
   });
}
</script>
			<div>
				<ul class="breadcrumb">
					<li>
						<a href="#">सोसायटी</a> <span class="divider">/</span>
					</li>
					<li>
						<a href="#"> बँक अकाउंट</a>
					</li>
				</ul>
			</div>
			
			
			<div class="row-fluid sortable">
				<div class="box span12">
					<div class="box-header well" data-original-title>
						<h2><i class="icon-edit"></i> बँक अकाउंट</h2>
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
							  
								<label class="control-label" for="bankname">बँकेचे  नाव :</label>
								<div class="controls">
								  <input type="hidden" id="bank_id">
								  <input type="text" class="input-small" id="bankname" style="height:9px;width:250px;">
								</div>
							  </div>
							
							  <div class="control-group" style="float:left">
								<label class="control-label" for="branch">शाखा :</label>
								<div class="controls">
								<input type="text" class="input-medium" id="branch" style="height:9px;width:250px;">
								</div>
							  </div>							   
							    <div class="control-group" style="clear:both">
								<label class="control-label" for="IFSC">आय.एफ.एस.सी.नं/कोड : </label>
								<div class="controls">
								  <input type="text" class="input-medium" id="IFSC" style="height:9px;width:250px;">
								</div>
							  </div>
							  <div class="control-group">
								<label class="control-label" for="accountNo">अकाउंट नं</label>
								<div class="controls">
								  <input type="text" class="input-medium" id="accountNo" style="height:9px;width:250px;">
								</div>
							  </div>
							  
							   <div class="control-group">
								<label class="control-label" for="address">पत्ता</label>
								<div class="controls">
								  <textarea class="input-xlarge" id="address" ></textarea>
								</div>
							  </div>
							  
						<div class="form-actions">
							 <button type="submit" class="btn btn-primary" name="savebank" id="savebank" > जतन करा </button>
							  <button type="submit" class="btn btn-success" name="updatebank" id="updatebank" > बदल करा </button>
							   <button type="submit" class="btn btn-danger" name="deletebank" id="deletebank" > काढून टाका </button>
							  <button type="reset" class="btn btn-info">पुसा </button>
							</div>

							 </div>
						  </div>
						  </div>


						  
							<!-- Vikram 2 -->
							  														 							
							</fieldset>
						  </form>
						 
			   <table class="table table-bordered bootstrap-datatable">
			 		<thead>
			 			<tr id="header" style="background-color:#fafafa;">
			 				<th>अ.नं</th>			 			
			 				<th>बँकेचे  नाव</th>			 			
			 				<th>शाखा</th>			 			
			 				<th>आय.एफ.एस.सी.</th>			 			
			 				<th>अकाउंट नं</th>			 			
			 				<th>पत्ता</th>
			 				<th>कृती</th>
			 			</tr>
			 		</thead>
			 		<tbody id="bank_info">
			 			
			 		</tbody>
			 	</table>


					
					</div>
					
			 	
			
				</div><!--/span-->
			 
			</div><!--/row-->

 
<?php 
include('footer.php'); 
?>

