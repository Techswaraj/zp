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
						<h2><i class="icon-edit"></i> ऑनलाईन पेयमेंट</h2>
						<div class="box-icon">
							<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>
						</div>
					</div>
					<div class="box-content">
					    
					    <form><script src="https://checkout.razorpay.com/v1/payment-button.js" data-payment_button_id="pl_GBetHmiGlQH73i"> </script> </form>
					    
						<!--form class="form-horizontal" id="frmStudReg" method="post" action="#" >
							<fieldset>
							<div class="row-fluid">
							<div class="span8 well">
							  <div>
							 
							  <div class="control-group" >
							  
								<label class="control-label" for="bankname">एकूण भरवायची रक्कम :  &#x20b9;</label>
								<div class="controls">
								  <input type="hidden" id="bank_id">
								  <input type="number" class="input-small" id="bankname" style="height:9px;width:250px;">
								</div>
							  </div>
							
						  <div class="control-group">
								<label class="control-label" for="selectError">भरवायचा प्रकार</label>
								<div class="controls">
								  <select id="selectError" data-rel="chosen">
									<option>मासिक कर्जाचा हप्ता</option>
									<option>ठेवीचा हप्ता</option>
									<option>sample</option>
									
								  </select>
								</div>
							  </div>							   
							      <div class="control-group">
								<label class="control-label">पेयमेंट प्रकार निवडा</label>
							<div class="controls">
								  <label class="radio">
									<input type="radio" name="optionsRadios" id="optionsRadios1" value="option1" checked="">
									Add debit /Credit/ATM Card
								  </label>
								  <img src="/admin/img/Paypa-e1541212828289.png
" style="width: 25%;">
								  <div style="clear:both"></div>
								  <label class="radio">
									<input type="radio" name="optionsRadios" id="optionsRadios2" value="option2">
									Net Banking
								  </label>
								  	<div style="clear:both"></div>
								   <label class="radio">
									<input type="radio" name="optionsRadios" id="optionsRadios2" value="option2">
									UPI
								  </label>
								 
								</div>
							  </div>
							  
							
							  
						<div class="form-actions">
							 <a href="/admin/razorpay-php-testapp-master" button type="submit"  > Procced</button>
							
							   <button type="submit" class="btn btn-danger" name="deletebank" id="deletebank" > Cancel </button>
							  
							</div>

							 </div>
						  </div>
						  </div>


						  
							<!-- Vikram 2 -->
							  														 							
							<!--/fieldset>
						  </form-->
						 
		


					
					</div>
					
			 	
			
				</div><!--/span-->
			 
			</div><!--/row-->

 
<?php 
include('footer.php'); 
?>

