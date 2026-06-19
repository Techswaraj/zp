<?php 
  require('config.php');
  include('header.php');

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
						<a href="#">बँक रिपोर्ट </a>
					</li>
				</ul>
			</div>
			<div class="row-fluid sortable">
				<div class="box span12">
					<div class="box-header well" data-original-title>
						<h2><i class="icon-picture"></i> बँक रिपोर्ट</h2>
						<div class="box-icon">
							<a href="#" class="btn btn-setting btn-round"><i class="icon-cog"></i></a>
							<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>
							<a href="#" class="btn btn-close btn-round"><i class="icon-remove"></i></a>
						</div>
					</div>				

					  <div class="control-group">
								<label class="control-label" for="search">शोधा :--></label>
								<div class="controls">
								  <select id="searchbank" style="height:30px;">
								      <option value="">--निवडा--</option>
                                                                          <option value="number">खाते क्रमांक</option>
								  	  <option value="name">सभासदाचे नाव</option>
								  	  <option value="acno">अकाउंट नं</option>
								  </select>
								  <input type="text" class="input-medium" id="inputbank" style="height:10px;width:360px;">
								  <input type="hidden" class="input-medium" id="creditid">
								  <input type="hidden" class="input-medium" id="creditmob">
								 </div>
					</div> 
							
<!-- End of file upload -->				
					<div class="box-content">
					
<!-- sabhasad table -->
				<div>
					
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
							     
                                                              <th>खाते क्रमांक</th>
							      <th>सभासदाचे नाव</th>
								  <th>बँकेचे नाव</th>
								  <th>शाखा</th>
								  <th>आय.एफ .एसी. कोड</th>								 
								  <th>अकाउंट नं</th>	 
							  </tr>
						  </thead>   
						  <tbody id="all_sbank">							
						  </tbody>
					  </table>
					</div>  
                                         <input type="button" id="downloadbank" value="डाउनलोड" />
				</div>				 
			 			<!-- <label class="control-label" for="search"><b>थकबाकी:</b></label> -->			 	
<!--End of sabhasad table -->
				</div><!--/span-->			
			</div><!--/row-->
				</div><!--/span-->			
			</div><!--/row-->  
<?php include('footer.php'); ?>
