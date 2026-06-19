<div class="hidden">
	<script type="text/javascript">
		<!--//--><![CDATA[//><!--
			var images = new Array()
			function preload() {
				for (i = 0; i < preload.arguments.length; i++) {
					images[i] = new Image()
					images[i].src = preload.arguments[i]
				}
			}
			preload(
				"/homephoto/diwali_puja_240x320.gif",
				
			)
		//--><!]]>
	</script>
	
</div>

<?php
ob_start();
session_start();
include('header2.php');

include_once("config.php");
$loadJs='1';
$sql=mysql_query("SET NAMES utf8");
$sql = mysql_query("SELECT * FROM members where userId = '".$_SESSION['uid']."'");

	
	while($rowItem = mysql_fetch_array($sql)){
		$userId =  $rowItem["userId"];
		$userName = $rowItem["userName"];
		$userMobile = $rowItem["userMobile"];
		$address = $rowItem["address"];
		$doj = $rowItem["doj"];
		$dob = $rowItem["dob"];
		$un = $rowItem["un"];
		$pass = $rowItem["pass"];
		$occupation = $rowItem["occupation"];
		$dor = $rowItem["dor"];
		$salary = $rowItem["salary"];
		$profilepic = $rowItem["profilepic"];
		$id1 = $rowItem["witness1"];
		$id2 = $rowItem["witness2"];
		}
		
		$sql = mysql_query("SELECT * FROM members where userId   = '".$id1."'");

	
		while($rowItem = mysql_fetch_array($sql)){
		$userId1 =  $rowItem["userId"];
		$userName1 = $rowItem["userName"];
		
		}
		$sql = mysql_query("SELECT * FROM members  where userId = '".$id2."'");
		while($rowItem = mysql_fetch_array($sql)){
		$userId2 =  $rowItem["userId"];
		$userName2 = $rowItem["userName"];
		}
		
?>
			<div>
				<ul class="breadcrumb">
					<li>
						<a href="#">सोसायटी</a> <span class="divider">/</span>
					</li>
					<li>
						<a href="#"> <?php echo $un;?></a>
					</li>
				</ul>
			</div>
			
			<div class="row-fluid sortable">
			<div class="box span12">
					<div class="box-header well" data-original-title>
						<h2><i class="icon-th"></i> सभासद</h2>
					</div>
					<div style="overflow:scroll;   position:relative;
height:450px;width:1000px" class="box-content">
					
						
			<div class="box span12" style="padding:10px;">
			<div class="span10">
			    	<table style=" border: 1px solid black;
  border-collapse: collapse;" class="table bootstrap-datatable" id="">
								<tr><h2 style="text-align:center;">
									अहिल्यानगर जिल्हापरिषद सर्व्हंटस् को-ऑप क्रेडिट सोसायटी लि. अहिल्यानगर.</h2>
									<h3 style="text-align:center;">सभासद खाते उतारा  </h3><hr>
									 
</tr>									<tr><td style=" border: 1px solid black;
  border-collapse: collapse;">								<h4 style="text-align:center;">	सभासदाचे नाव :</br>  <?php echo $userName;?></td>								
                                       <td style=" border: 1px solid black;
  border-collapse: collapse;"><h4 style="text-align:center;"> हुद्दा :</br>  <?php echo $occupation;?>  </td><td style=" border: 1px solid black;
  border-collapse: collapse;">
					
								<h4 style="text-align:center;">	जन्म तारीख  :</br> <?php echo $dob;?> </td><td style=" border: 1px solid black;
  border-collapse: collapse;">
								<h4 style="text-align:center;">	सभासद तारीख : </br> <?php echo $doj;?> </h4></td></tr></table>
									
</div>			<div class="span2" style="border: 1px solid black;
    text-align: center;padding-bottom:15px;">

	<img src='../<?php echo $profilepic;?>' height='100px' width='100px' style= margin-top:15px;">			
	<h4 style="padding-top:5px;">सभासद नंबर :  <?php echo $userId;?></h4>	</div>		
	
															
<p>
											    
											    <form action="member_details.php" method="GET">
        <input type="hidden" name="userId" value="<?php echo htmlspecialchars($userId); ?>">
        <input type="hidden" name="userName" value="<?php echo htmlspecialchars($userName); ?>">
        <button type="submit" class="btn btn-danger" style="font-size: 15px;">  शेअर्स, कायम निधी, सभासद कुटुंब आधार विमा योजनाशिल्लक रुपये प्रिंटसाठी येथे क्लिक करा &nbsp;&nbsp;<svg width='1.5em' height='1.5em' viewBox='0 0 16 10' class='bi bi-printer-fill' fill='currentColor' xmlns='http://www.w3.org/2000/svg'><path d='M5 1a2 2 0 0 0-2 2v1h10V3a2 2 0 0 0-2-2H5z'/><path fill-rule='evenodd' d='M11 9H5a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1z'/><path fill-rule='evenodd' d='M0 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1v-2a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2H2a2 2 0 0 1-2-2V7zm2.5 1a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z'/></svg>    
         
      
    </form>
			

</p>										
											
					</div>		

					
							<!--/tr-->
						<table style="max-width:165%;width:75%;" class="table table-bordered bootstrap-datatable" id="tblMembers">									
						<tr style="position: sticky;top: 0;background: #fff;">
								  <th rowspan="2" style="background:#fff;">तारीख</th>
								  <th colspan="3" style="background:#fff;text-align:center;">शेअर्स</th>
								  <th colspan="3" style="background:#fff;text-align:center;">मासिक वर्गणी</th>
								  <th colspan="3" style="background:#fff;text-align:center;">कायम निधी</th>
								  <th colspan="4" style="background:#fff;text-align:center;">सर्वसाधारण कर्ज</th>
								  <th colspan="4" style="background:#fff;text-align:center;">तातडी कर्ज</th>
								  <th colspan="4" style="background:#fff;text-align:center;">शैक्षणिक कर्ज</th>
								   <th colspan="4" style="background:#fff;text-align:center;">कुटुंब आधार विमा योजना </th
							  </tr>
<tr style="position: sticky;top: 35;background: #fff;  border-bottom: 1px solid black;
">
								  <th style="background:#fff;">जमा</th>
								  <th style="background:#fff;">नावे</th>
								  <th style="background:#fff;">शिल्लक </th>
								  <th  style="background:#fff;">जमा</th>
								  <th style="background:#fff;">नावे</th>
								  <th style="background:#fff;">शिल्लक </th>
								  <th style="background:#fff;">जमा</th>
								  <th style="background:#fff;">नावे</th>
								  <th style="background:#fff;">शिल्लक </th>
								  <th style="background:#fff;">कर्ज दिले रुपये</th>
								  <th style="background:#fff;">कर्ज जमा रुपये</th>
								  <th style="background:#fff;">व्याज रुपये</th>
								  <th style="background:#fff;">शिल्लक रुपये</th>				 
								  <th style="background:#fff;">कर्ज दिले रुपये</th>
								  <th style="background:#fff;">कर्ज जमा रुपये</th>
								  <th style="background:#fff;">व्याज रुपये</th>								  
								  <th style="background:#fff;">शिल्लक रुपये</th>
								  <th style="background:#fff;">कर्ज दिले रुपये</th>
								  <th style="background:#fff;">कर्ज जमा रुपये</th>
								  <th style="background:#fff;">व्याज रुपये</th>
								  <th style="background:#fff;">शिल्लक रुपये</th>
								  <th style="background:#fff;">जमा रुपये</th>
								  <th style="background:#fff;">नावे रुपये</th>
								  <th style="background:#fff;">शिल्लक रुपये</th>						
							  </tr>
							  
						  </thead>   
						  <tbody>
						  <?php
						  $sql = mysql_query("SELECT * FROM  account_dtls where userID = '".$_SESSION['uid']   ."'ORDER BY id asc" );
						 
						//$sql = mysql_query(SELECT * FROM  `account_dtls` WHERE id ASC ='".$_SESSION['uid'] . "'");

						// $sql = mysql_query("SELECT * FROM account_dtls where  userID = '".$_SESSION['uid'] . "'");
						
						  while($row= mysql_fetch_array($sql))						
						    
						  {						
						
								echo "<tr>";
								
									echo "<td style='width:auto;    background: aquamarine;'>".$row['date']."</td>";
									echo "<td style='width:auto;background:antiquewhite;'>".$row['sh_1']."</td>";
									echo "<td style='width:auto;background:antiquewhite;'>".$row['sh_2']."</td>";
									echo "<td style='width:auto;background:antiquewhite;'>".$row['sh_3']."</td>";
									echo "<td style='width:auto;background: beige;'>".$row['mv_1']."</td>";
									echo "<td style='width:auto;background: beige;'>".$row['mv_2']."</td>";
									echo "<td style='width:auto;background: beige;'>".$row['mv_3']."</td>";
									echo "<td style='width:auto;background: mintcream;'>".$row['kn_1']."</td>";
									echo "<td style='width:auto;background: mintcream;'>".$row['kn_2']."</td>";
									echo "<td style='width:auto;background: mintcream;'>".$row['kn_3']."</td>";
									echo "<td style='width:auto;background:#ffa9a7;'>".$row['sk_1']."</td>";
									echo "<td style='width:auto;background:#ffa9a7;'>".$row['sk_2']."</td>";
									echo "<td style='width:auto;background:#ffa9a7;'>".$row['sk_3']."</td>";
									echo "<td style='width:auto;background:#ffa9a7;'>".$row['sk_4']."</td>";
									//echo "<td style='width:auto;'>".$row['sk_5']."</td>";
									echo "<td style='width:auto;background: #ffd4b0;'>".$row['tk_1']."</td>";
									echo "<td style='width:auto;background: #ffd4b0;'>".$row['tk_2']."</td>";
									echo "<td style='width:auto;background: #ffd4b0;'>".$row['tk_3']."</td>";
									echo "<td style='width:auto;background: #ffd4b0;'>".$row['tk_4']."</td>";
									//echo "<td style='width:auto;'>".$row['tk_5']."</td>";
									echo "<td style='width:auto;background:#e8cae8;'>".$row['shk_1']."</td>";
									echo "<td style='width:auto;background:#e8cae8;'>".$row['shk_2']."</td>";
									echo "<td style='width:auto;background:#e8cae8;'>".$row['shk_3']."</td>";
									echo "<td style='width:auto;background:#e8cae8;'>".$row['shk_4']."</td>";
									echo "<td style='width:auto;background:#f3f8cb;'>".$row['shk_5']."</td>";
										echo "<td style='width:auto;background:#f3f8cb;'>".$row['sk_a_y1']."</td>";
											echo "<td style='width:auto;background:#f3f8cb;'>".$row['sk_a_y2']."</td>";
								echo "</tr>";
								}

							?>	
						 <!--tr>
								  <th rowspan="2" style="background:aquamarine;">तारीख</th>
								  <th colspan="3" style="background:antiquewhite;text-align:center;">शेअर्स</th>
								  <th colspan="3" style="background:beige;text-align:center;">मासिक वर्गणी</th>
								  <th colspan="3" style="background:mintcream;text-align:center;">कायम निधी</th>
								  <th colspan="4" style="background:#ffa9a7;text-align:center;">सर्वसाधारण कर्ज</th>
								  <th colspan="4" style="background:#ffd4b0;text-align:center;">तातडी कर्ज</th>
								  <th colspan="4" style="background:#e8cae8;text-align:center;">शैक्षणिक कर्ज</th>
								     <th colspan="4" style="background:#f3f8cb;text-align:center;">कुटुंब आधार विमा योजना </th>
							  </tr>
							  <tr>
								  <th style="background:antiquewhite;">जमा</th>
								  <th style="background:antiquewhite;">नावे</th>
								  <th style="background:antiquewhite;">शिल्लक </th>
								  <th  style="background:beige;">जमा</th>
								  <th style="background:beige;">नावे</th>
								  <th style="background:beige;">शिल्लक </th>
								  <th style="background:mintcream;">जमा</th>
								  <th style="background:mintcream;">नावे</th>
								  <th style="background:mintcream;">शिल्लक </th>
								  <th style="background:#ffa9a7;">कर्ज दिले रुपये</th>
								  <th style="background:#ffa9a7;">कर्ज जमा रुपये</th>
								  <th style="background:#ffa9a7;">व्याज रुपये</th>
								  <th style="background:#ffa9a7;">शिल्लक रुपये</th>				 
								  <th style="background:#ffd4b0;">कर्ज दिले रुपये</th>
								  <th style="background:#ffd4b0;">कर्ज जमा रुपये</th>
								  <th style="background:#ffd4b0;">व्याज रुपये</th>								  
								  <th style="background:#ffd4b0;">शिल्लक रुपये</th>
								  <th style="background:#e8cae8;">कर्ज दिले रुपये</th>
								  <th style="background:#e8cae8;">कर्ज जमा रुपये</th>
								  <th style="background:#e8cae8;">व्याज रुपये</th>
								  <th style="background:#e8cae8;">शिल्लक रुपये</th>	
								  <th style="background:#f3f8cb;">जमा रुपये</th>
								  <th style="background:#f3f8cb;">नावे रुपये</th>
								  <th style="background:#f3f8cb;">शिल्लक रुपये</th>	
							  </tr-->
							  
						  </tbody>
					  </table>
					</div>
					<input type="button" id="btnSave" value="डाउनलोड" />
			</div><!--/span-->
			</div>


<?php include('footer.php'); ?>