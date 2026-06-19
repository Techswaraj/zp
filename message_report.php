<?php
include('header.php');

include_once("config.php");
$sqlSelect=mysql_query("SET NAMES utf8");

 require 'vendor/autoload.php';
    ini_set('error_reporting', E_ALL);
		
$loadJs='1';

?>

			<div>
				<ul class="breadcrumb">
					<li>
						<a href="#">सोसायटी</a> <span class="divider">/</span>
					</li>
					<li>
						<a href="#"> संदेश रिपोर्ट</a>
					</li>
				</ul>
			</div>
			
			<div class="row-fluid sortable">
			<div class="box span12">
					<div class="box-header well" data-original-title>
						<h2><i class="icon-th"></i> पाठवलेले संदेश</h2>
					</div>

					<div id="member_wise">
					  <div class="box-content">
					<form>
								<br>								
								<div class="control-group">
								     <input type="radio"  id="sabha"   name="rdosms" class="rdosms" value="1" checked>सभासद
								     <input type="radio" id="sancha"  name="rdosms" class="rdosms" value="2">संचालक मंडळ
								     <input type="radio" id="karma"  name="rdosms" class="rdosms" value="3">कर्मचारी	
								     &nbsp;&nbsp;&nbsp;&nbsp;<button class="btn btn-danger" type="submit" id="btnmsgdelete"> काढून टाका </button>							  								  
								</div>
																  
					</form>
					  </div>
					</div>



					<div class="box-content" id="sentmsg">
						<ul id="fixed" >
								  <li style="width:44px;">No</li>
								  <li style="width:777px;">संदेश.</li>
								  <li style="width:84px;">वेळ</li>
								  <li style="width:49px;">दिनांक</li>
								  <li style="width:84px;">कृती</li>
								  
							  </ul>
						 <div class="scrollable" style="position:relative;overflow:scroll; max-height:350px;">
							 <style type="text/css">
							  #fixed{
							  		margin: 0px;
									width:1044px;
								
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
									font-size:12px; 
									display:inline;
									line-height: 50px;

							  }
							  </style>

						<table class="table table-bordered bootstrap-datatable" id="tblMembers" class="tblMembers">
						  <thead>
							  <tr id="header" style="background-color:#fafafa;">
							      <th>No</th>
								  <th>संदेश.</th>
								  <th>वेळ</th>
								  <th>दिनांक</th>
								  <th>कृती</th>
								  
							  </tr>
						  </thead>   
						  <tbody id="viewsent">
							<?php
							/*$sqlSelect = "SELECT Distinct msg.msg_id,msg.msg,sent_to.sent_time,sent_to.sent_date from msg,sent_to WHERE msg.msg_id=sent_to.msg_id";
							$result=mysql_query($sqlSelect);
							$i=1;
							while($rowCat =mysql_fetch_array($result)){
							$id=$rowCat["msg_id"];	
							echo '<tr id="sent">
							<td>'.$i.'</td>
							<td>'.$rowCat["msg"].'</td>
							<td>'.$rowCat["sent_time"].'</td>
							<td>'.$rowCat["sent_date"].'</td>
							<td><button  class="btn btn-info" onclick="ViewReceiver('.$id.')">प्राप्तकर्ता यादी </button><button onclick="forward('.$id.')" class="btn btn-danger"> पुन्हा पाठवा </button></td>
							
							</tr>';
							 $i++;
							}*/
						
							?>
						  </tbody>
					  </table>
                    </div>



			</div>
					 <div class="box-content" >					 
						<button id="gotosend" class="btn btn-primary">मागे</button><br><br>
					<div>
                <!--Generate table  -->
                <div id="main_div">
                    <div class="box-content" id="resend_msg">
					<ul id="fixed1" >
								  <li style="width:67px;">No.</li>
								  <li style="width:722px;">सभासदाचे नाव</li>
								  <li style="width:155px;">मोबाईल नंबर</li>
								  <li style="width:78px;">पत्ता</li>
								  
							  </ul>
					 <div class="scrollable1" style="position:relative;overflow:scroll; max-height:350px;">
						 <style type="text/css">
						  #fixed1{
						  		margin: 0px;
								width:1028px;
							
								height:50px;
						   		background-color: #fafafa;
						   		border-bottom:1px solid #cccccc;
						   		border-top:1px solid #cccccc;  
								border-left:1px solid #cccccc;
						   		/*border-right:1px solid #cccccc;*/
						  }
						   #fixed1 li{
						   	text-align: center;
						   		border-right:1px solid #cccccc; 
								float:left;
								font-weight: bold;
								font-size:16px; 
								display:inline;
								line-height: 50px;

						  }
						  </style>
                          		<table class='table table-bordered bootstrap-datatable'>
						        <thead>
						        <tr id="header1" style="background-color:#fafafa;">
						        <th>No.</th>
						        <th> सभासदाचे नाव</th>
						        <th> मोबाईल नंबर</th>
						        <th> पत्ता</th>
						        </tr>
						        </thead>
						        <tbody id="displayContent">



						        </tbody>    
	   							</table>	
	   					 </div>
	   				   </div>		
	   				</div>

                          <!-- Closing of table -->
					</div>
					
					</div>


					  <!-- End of Uploading  -->
					
			</div><!--/span-->
			</div>
					
			


<?php include('footer.php'); ?>