<?php include('header.php');
  require('config.php');
 ?>
			<div>
				<ul class="breadcrumb">
					<li>
						<a href="#">सोसायटी </a> <span class="divider">/</span>
					</li>
					<li>
						<a href="#">संदेश </a>
					</li>
				</ul>
			</div>
			<div class="row-fluid sortable">
				<div class="box span12">
					<div class="box-header well" data-original-title>
						<h2><i class="icon-picture"></i> संदेश</h2>
						<div class="box-icon">
							<a href="#" class="btn btn-setting btn-round"><i class="icon-cog"></i></a>
							<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>
							<a href="#" class="btn btn-close btn-round"><i class="icon-remove"></i></a>
						</div>
					</div>
					<div class="row-fluid sortable">
				<div class="box-content">										
						<form class="form-horizontal" id="frmStudReg" method="post" action="#" >
							<fieldset>
							<div class="row-fluid">							
							<div class="span8 well">
							  <div>						   
							  <div class="control-group">
								<label class="control-label" for="userMobile">मोबाईल नंबर</label>
								<div class="controls">
								  <input type="text" class="input-medium" id="userMobile" style="height:8px;">
								    <input type="hidden" class="input-medium" id="userID">
								</div>
							  </div>
<?php
       if(isset($_REQUEST['id']))
       {
	    $id= $_REQUEST['id'];
	    $sql=mysql_query("SET NAMES utf8");
	    $sql="select * from msg where msg_id='".$id."'";
	    $query=mysql_query($sql);
	    while($row=mysql_fetch_array($query))
	    {
 ?>
                            <div class="control-group">
								<label class="control-label" for="message">संदेश</label>
								<div class="controls">
								  <textarea class="input-xlarge" id="message" ><?php echo $row['msg']; ?></textarea>

								</div>
							  </div>
 		
<?php	    	
	    }
}
else{?>
	                            <div class="control-group">
								<label class="control-label" for="message">संदेश</label>
								<div class="controls">
								<input type="hidden" id="txtCodePoints" value="" alt="">
								  <textarea class="input-xlarge" id="message"></textarea>

								</div>
							  </div>
							 
							  <?php
}

?>							
								<div class="controls">
								  &nbsp;&nbsp;&nbsp;&nbsp;<button id="btnSubmit" class="btn btn-primary"> पाठवा </button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
								  <button id="btnClear" class="btn btn-danger"> पुसा </button>
								  <span id="result"></span>
								</div>								
							  </div>
							  </div>
							 </div>
						  </div>
						  </fieldset>
						  </form>
					</div>
					<div class="box-content">
					<div>
					<form>
								<label class="control-label" for="search">संदेश पाठवा :--></label>
								<div class="control-group">
								     <input type="radio"  id="sabhasad"   name="rdosendto" class="rdosendto" value="1" checked>सभासद
								     <input type="radio" id="sanchalak"  name="rdosendto" class="rdosendto" value="2">संचालक मंडळ
								     <input type="radio" id="karmchari"  name="rdosendto" class="rdosendto" value="3">कर्मचारी								  								  
								</div>
					</form>
					</div>
					 <div class="control-group">
								<label class="control-label" for="search">शोधा :--></label>
								<div class="controls">
								  <select id="search" style="height:30px;">
								      <option value="">--निवडा--</option>
								      <option value="number">खाते क्रमांक</option>
								  	  <option value="name">नाव</option>
								  	   <option value="mobile">मोबाईल</option>
								  	  
								  </select>
								  <input type="text" class="input-medium" id="inputsearch" style="height:30px;width:360px;">
								</div>
					</div> 
<!-- sabhasad table -->
				<div>
					<ul id="fixed" >
								  <li style="width:50px;"> निवडा</li>
                                                                  <li style="width:90px;"> खाते क्रमांक</li>
								  <li style="width:130px;" id="sb"><!-- सभासदाचे --> नाव</li>
                                                              	  <li style="width:110px;">मोबाईल नंबर</li>
								  <li style="width:400px;">पत्ता</li>
								  
							  </ul>
					 <div class="scrollable" style="position:relative;overflow:scroll; max-height:350px;">
						 <style type="text/css">
						  #fixed{
						  		margin: 0px;
								width:1040px;
							
								height:50px;
						   		background-color: #fafafa;
						   		border-bottom:1px solid #cccccc;
						   		border-top:1px solid #cccccc;  
								border-left:1px solid #cccccc;
						   		/*border-right:1px solid #cccccc;*/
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
							      <th><label class="checkbox-inline">
                                              <input type="checkbox" name="SelectAll" class="SelectAll" id="SelectAll"> 
                                      सर्व  निवडा </label>
								  </th>
                                                                  <th>खाते क्रमांक</th>
								  <th><!-- सभासदाचे --> नाव</th>
								   <th>मोबाईल नंबर</th>
								  <th>पत्ता</th>								 
								 
							  </tr>
						  </thead>   
						  <tbody id="allmsg">
							
						  </tbody>
					  </table>
					</div>  
				</div>	






<!--End of sabhasad table -->
				</div><!--/span-->			
			</div><!--/row-->
				</div><!--/span-->			
			</div><!--/row-->    
<?php include('footer.php'); ?>