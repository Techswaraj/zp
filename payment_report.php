<?php 

function String2Hex($string){
    $hex='';
   
    for ($i=0; $i < strlen($string); $i++){
        $hex .= dechex(ord($string[$i]));
    }
    return $hex;
}
 function adddelim($string){
    $hex='';
      
    for ($i=0; $i < strlen($string); $i++){
    	if($i%2==0)
    		$hex .="00".$string[$i];
    	else
            $hex .= $string[$i];
    }
    return $hex;
}
$sqlSelect=mysql_query("SET NAMES utf8");
  require('config.php');
  include('header.php');

  require 'vendor/autoload.php';
    ini_set('error_reporting', E_ALL);
    $loadJs='1';
 ?>

			<div>
				<ul class="breadcrumb NonPrintable">
					<li>
						<a href="#">सोसायटी </a> <span class="divider">/</span>
					</li>
					<li>
						<a href="#">ऑनलाईन पेयमेंट   रिपोर्ट </a>
					</li>
				</ul>
			</div>
			<div class="row-fluid sortable">
				<div class="box span12 ">
					<div class="box-header well">
						<h2><i class="icon-picture"></i>ऑनलाईन पेयमेंट   रिपोर्ट</h2>
					
					</div>	 
							
<!-- End of file upload -->				
					<div class="box-content">
					
<!-- sabhasad table -->
				<div>
					
					 
					 
						 <style type="text/css">
						 <!-- #fixed{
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

						  }-->
						  </style>
						<table class="table table-condensed bootstrap-datatable datatable" id="payment_report">
						  <thead>
							  <tr id="header" style="background-color:#fafafa;">
							       <th width="5%">क्र.</th>
							       <th>खाते क्रमांक</th>
							        <th>पेयमेंट रक्कम</th>
							       <th>पेयमेंट आय.डी.</th>
							       	<th> प्रकार</th>				  
									<th> दिनांक</th>									 
							      <th>वेळ</th>
							  </tr>
						  </thead>   
						 
               <?php 		
			$result=mysql_query("SET NAMES utf8");
            $sqlSelect = "select * from PaidAmount";      
          $result=mysql_query($sqlSelect);
          $d="1";   
          if($result>0)
          {                         
             while($rowCat =mysql_fetch_array($result))
             {
                $id=$rowCat["userid"]; 
		    				
				
                echo '<tr id="'.$id.'"> 
                <td>'.$rowCat["id"].'</td> 
                <td>'.$rowCat["userid"].'</td> 
                <td>'.$rowCat["amount"].'</td>   
                <td>'.$rowCat["paymentid"].'</td>
                 <td>'.$rowCat["type"].'</td>   				
                <td>'.$rowCat["entrydate"].'</td>
				 <td>'.$rowCat["entrytime"].'</td>
                </tr>';				
						
				 
                $d++;
              }
           } 
		   
?>				
						  </tbody>
					  </table> 
					  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
		
					 
					
                                     
										 
    </div>
  </div>
</div>
										 	 
				</div-->				 
			 			 
			</div><!--/row-->
				</div><!--/span-->			
			</div><!--/row-->  
<?php include('footer.php'); ?>

 
	