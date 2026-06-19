            <style>
   table, th, td {
  border: 1px solid;
  border-collapse: collapse;
  padding:15px;
} 
@media print {
  #printPageButton {
    display: none;
  }
}
    
</style>

<?php
ob_start();
session_start();
include_once("config.php");
// Step 1: Extract user ID from the address URL
if(isset($_GET['userId'])) {
    $userId = $_GET['userId'];
   
} else {
    // Handle case where userId is not provided in the URL
    echo "User ID not provided.";
    exit;
}

$sql=mysql_query("SET NAMES utf8");
$sql = mysql_query("SELECT * FROM members where userId = '".$userId."'");

	
	while($rowItem = mysql_fetch_array($sql)){
		$userName = $rowItem["userName"];
		}
		?>
		
			
			
					<div cla<div id="content">
    <div class="container">
            <div class="row" style="text-align:center;" >
          <div class="span6">
              <p>रजि. नं. ६००१     &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;     &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;     &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;   स्थापना १९२७</p>
                   </div>
                   <img src="/img/logo1.png" alt="nagarzp" style="
    width: 170px;">
                   <div class="row" style="text-align:center;" >
						<h3>अहिल्यानगर  जिल्हापरिषद सर्व्हंटस् को-ऑप क्रेडिट सोसायटी लि. अहिल्यानगर .</h3>
									<p> नगरपालिका कामगार युनियन कार्यालयासमोर , टिळक रोड ,अहिल्यानगर </p>
									<hr>
									
									<h4>सभासद खाते नंबर :  <?php echo $userId;?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									 नाव :  <?php echo $userName;?></h4>			<h4>दिनांक : ३१/०३/२०२६ अखेर माहिती .</h4>		
	
						<table style="max-width:165%;width:100%;" class="table table-bordered bootstrap-datatable" id="tblMembers">
						  <thead>
						
												<tr>
							    <?php
							    

// Step 3: Query the database for records from account_dtls table for the given userId
$sql = mysql_query("SELECT * FROM  account_dtls where userID = '".$userId   ."' AND date = '31-03-2026'ORDER BY id desc LIMIT 1" );

//$sql = mysql_query("SELECT * FROM  account_dtls where userID = '".$userId   ."' AND date = '31-03-2026'ORDER BY id asc" ); OLD

// Step 4: Display the retrieved records
 // Output data of each row
  while($row= mysql_fetch_array($sql)) {
        //echo "User ID: " . $row["userId"]. " - Account ID: " . $row["sh_3"]. "<br>";
        // You can display other fields as needed
   
   

						//  $sql = mysql_query("SELECT * FROM  account_dtls where userID = '".$_SESSION['uid']   ."' AND date = '31-03-2024'ORDER BY id asc" );
						 
						//  while($row= mysql_fetch_array($sql))				
						    
						//  {						
					            	echo "<tr>
							
							<th style='text-align:center;'>
									<h3>तपशील </h3>
								</th>
									<th style='text-align:center;'>
									<h3>शिल्लक रुपये </h3>
									</th>	
							</tr>";
							
								echo "<tr>
									 <td style='text-align:center;font-weight: 800;'><h4>शेअर्स </h4</td>
									  <td style='text-align:center;font-weight: 800;'>".$row['sh_3']."</td
							</tr>";
							
								echo "<tr>
									 <td style='text-align:center;font-weight: 800;'><h4>  कायम निधी </h4</td>
									  <td style='text-align:center;font-weight: 800;'>".$row['kn_3']."</td
							</tr>";
							
								echo "<tr>
									 <td style='text-align:center;font-weight: 800;'><h4>सभासद कुटुंब आधार विमा योजना  </h4</td>
									  <td style='text-align:center;font-weight: 800;'>".$row['sk_a_y2']."</td
							</tr>";
									
									
										
											
						  }
									?>
							 
						  </tbody>
					  </table>
					  <br>
					  <button id='printPageButton' onClick='window.print()'><svg width='2em' height='2em' viewBox='0 0 16 16' class='bi bi-printer-fill' fill='currentColor' xmlns='http://www.w3.org/2000/svg'><path d='M5 1a2 2 0 0 0-2 2v1h10V3a2 2 0 0 0-2-2H5z'/><path fill-rule='evenodd' d='M11 9H5a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1z'/><path fill-rule='evenodd' d='M0 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1v-2a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2H2a2 2 0 0 1-2-2V7zm2.5 1a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z'/></svg> </button> 
											
				  </div>
				  <br><br>
				  <div class="span6"> </div>
				  <div class="span6">
				       <img src="img/sign.png" alt="nagarzp" style="
    width: 150px;">
              <p><b> व्यवस्थापक </b></p>
              
                   </div>
                  
	    </div>
		  </div>

