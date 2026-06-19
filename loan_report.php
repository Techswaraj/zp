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
						<a href="#">ऑनलाईन कर्ज   रिपोर्ट </a>
					</li>
				</ul>
			</div>
			<div class="row-fluid sortable">
				<div class="box span12 ">
					<div class="box-header well">
						<h2><i class="icon-picture"></i>ऑनलाईन कर्ज   रिपोर्ट</h2>
					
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
						<table class="table table-condensed bootstrap-datatable datatable" id="loan_report">
						  <thead>
							  <tr id="header" style="background-color:#fafafa;">
							       <th width="5%">अर्ज  क्र.</th>
                                   <th>कर्ज प्रकार</th>
									<th>अर्जाची दिनांक</th>
									 <th>खाते क्रमांक</th>
							      <th>अर्जदाराचे  नाव</th>
								  <th>मोबाईल  नंबर</th>								  
								  <th>कर्ज मागणी रु.</th>	
                                   <th>Status</th>									  
								  <th class="NonPrintable" width="18%" >Action</th>
                                 							  
							  </tr>
						  </thead>   
						 
                 <?php 		
			$result=mysql_query("SET NAMES utf8");
            $sqlSelect = "select case when applicationstatus = 1 then 'Approved'when applicationstatus = 0 then 'Rejected' end as applicationstatusnew  , case when loantype = 1 then 'तातडी' when loantype = 2 then 'शैक्षणिक' end as loantype, application_id,applicationdate,khateno  , loanamt ,username , mobileno  from loanapplication where applicationstatus = 0 OR applicationstatus = 1 OR applicationstatus IS NULL order by application_id desc";      
          $result=mysql_query($sqlSelect);
          $d="1";   
          if($result>0)
          {                         
             while($rowCat =mysql_fetch_array($result))
             {
                $id=$rowCat["application_id"]; 
		    				
				
                echo '<tr id="'.$id.'">                                              
                <td>'.$rowCat["application_id"].'</td> 
                <td>'.$rowCat["loantype"].'</td>   
                <td>'.$rowCat["applicationdate"].'</td>   				
                <td>'.$rowCat["khateno"].'</td>
                <td>'.$rowCat["username"].'</td>
				 <td>'.$rowCat["mobileno"].'</td>
                <td>'.$rowCat["loanamt"].'</td>
				 <td>'.$rowCat["applicationstatusnew"].'</td>
				
				<td class="NonPrintable">
				<a href="#" id="edit-'.$rowCat["application_id"].'"  class="btn btn-primary" title="View"><i class="icon-zoom-in icon-white"></i> </a>
				<a href="#" id="edit-'.$rowCat["application_id"].'" name="accept" class="btn btn-success" title="Accept"><i class="icon-check icon-white" ></i></a>	
				<a href="#" id="delete-'.$rowCat["application_id"].'"  class="btn btn-danger" title="Reject"><i class="icon icon-white icon-cancel" ></i></a>	
				<a href="#" id="delete-'.$rowCat["application_id"].'"  class="btn btn-warning" title="Delete"><i class="icon icon-white icon-trash" ></i></a></td>	
				

                </tr>';				
						
				 
                $d++;
              }
           } 
		   
?>				 
						  </tbody>
					  </table> 
					  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
		<script>	
		
 $('.table tbody').on("click", ".btn-primary", function(e) {
		e.preventDefault();
		    var control = $(this);
			var oldHtml = control.html();
		control.html("Loading..");
		 var clickedID = this.id.split('-');
		 var DbNumberID = clickedID[1];
		 var myData = 'recordToView='+ DbNumberID;
		 
		 jQuery.ajax({
			type: "POST",
			url: "loanapplicationdata.php",
			dataType:"text",
			data:myData ,
			success:function(response){
				control.html(oldHtml);
				var myvar = response.toString();
				
				  
				var arr = myvar.split('`'); 				
				 var application_id = arr[0];				 
				var username = arr[1]; 
				var khateno =   arr[2]; 
				var mobileno =   arr[3]; 
				var dob =  arr[4];
				var address =   arr[5]; 
				var position =  arr[6]; 
			    var division = arr[7]; 
				var jobcompletedyear = arr[8];
				var jobcompletedmonth = arr[9];
				var salary = arr[10];
				var extrasalary = arr[11];
				var totalsalary = arr[12];
				var loantype = arr[13];
				var loanamt = arr[14];			 
				var loanamtword = arr[15];
				var reason = arr[16];
				var jobtype = arr[17];
				var sharescount = arr[18];
				var witnessname = arr[19];
				var witnessposition = arr[20];
				var witnessaddress = arr[21];
				var applicationdate = arr[22];
                var profilepic = arr[23];
				var witnesskhateno = arr[24];
				var bankaccountnumber = arr[25];
				var bankname = arr[26];
				var bankbranch = arr[27];
				var ifsccode = arr[28];
				
					 var button = '<button onClick="window.print()"> <svg width="2em" height="2em" viewBox="0 0 16 16" class="bi bi-printer-fill" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M5 1a2 2 0 0 0-2 2v1h10V3a2 2 0 0 0-2-2H5z"/><path fill-rule="evenodd" d="M11 9H5a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1z"/><path fill-rule="evenodd" d="M0 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1v-2a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2H2a2 2 0 0 1-2-2V7zm2.5 1a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/></svg></button>';
						
  						var result = "<center><p style='padding-top:20px';><h3>ऑनलाईन "+loantype +" मागणी अर्ज  -&nbsp;अर्ज नं. &nbsp;" +application_id +"</h3>"+
						"<b style='border-bottom: 1px solid black;'>अहमदनगर जिल्हा परिषद सर्व्हन्टस को- ऑप. क्रेडिट सोसायटी लि.अहमदनगर </b>" + " <br> <br><img  src = '../"+ profilepic +"' height='100px' width='100px'><b></br>&nbsp;&nbsp;अर्ज दिनांक  :  &nbsp;" +applicationdate+"&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;खाते क्रमांक:&nbsp;"+ khateno + "</b></center>" +
						"<p style='line-height:30px;'><b>मा  चेअरमन,</b>" +
						"<br>अहमदनगर जिल्हा परिषद सर्व्हन्टस को- ऑप. क्रेडिट सोसायटी लि.अहमदनगर यांना - </p>" +
						"<div class='row-fluid show-grid' style='margin-bottom:5px;'> १) &nbsp;&nbsp;&nbsp;मी अर्जदार   " + "&nbsp;"+"<b>"+ username +"</b>" + "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;मोबा.नं : <b>"  + mobileno  + "</b></div>" +
						"<div class='row-fluid show-grid' style='margin-bottom:5px;'>२) &nbsp;&nbsp;&nbsp;पत्ता मु.पो.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>" + address + "</b></div>" +
						"<div class='row-fluid show-grid' style='margin-bottom:5px;'>३) &nbsp;&nbsp;&nbsp;खाते अगर विभाग &nbsp;&nbsp;&nbsp;&nbsp;<b>" + division + "</b>" +
						"&nbsp;&nbsp;&nbsp;हुद्दा &nbsp;&nbsp;&nbsp;&nbsp;<b>" + position + "</b>" +
						"&nbsp;&nbsp;&nbsp;दरमहाचा मुळ पगार  रु &nbsp;&nbsp;&nbsp;&nbsp;<b>" + salary + "</b></div>" +
						"<div class='row-fluid show-grid' style='margin-bottom:5px;'> ४) &nbsp;&nbsp;&nbsp;नोकरी वर्ष &nbsp;&nbsp;&nbsp;&nbsp;<b>" + jobcompletedyear + "</b>" +
						"&nbsp;&nbsp;&nbsp;महिने  &nbsp;&nbsp;&nbsp;&nbsp;<b>" + jobcompletedmonth + "</b>" +
						"&nbsp;&nbsp;&nbsp;अधिक महागाई रु. &nbsp;&nbsp;&nbsp;&nbsp;<b>" + extrasalary + "</b>" +
						"&nbsp;&nbsp;&nbsp;एकूण रु. &nbsp;&nbsp;&nbsp;&nbsp;<b>" + totalsalary + "</b></div>" +
						"<div class='row-fluid show-grid' style='margin-bottom:5px;'> ५) &nbsp;&nbsp;&nbsp;नोकरी कायम अगर टेम्पररी &nbsp;&nbsp;&nbsp;&nbsp;<b>" + jobtype + "</b>" +
						"&nbsp;&nbsp;&nbsp;जन्मतारीख   &nbsp;&nbsp;&nbsp;&nbsp;<b>" + dob + "</b></div>" +
						"<div class='row-fluid show-grid' style='margin-bottom:5px;'> ६) &nbsp;&nbsp;&nbsp;शेअर्स घेतले असल्यास किती रु. &nbsp;&nbsp;&nbsp;&nbsp;<b>" + sharescount + "</b></div>" +
						"<div class='row-fluid show-grid' style='margin-bottom:5px;'> ७) &nbsp;&nbsp;&nbsp;कर्ज मागणी रक्कम रु.&nbsp;&nbsp;&nbsp;&nbsp;<b>" + loanamt + "</b>" +
						"&nbsp;&nbsp;&nbsp;अक्षरी रु.   &nbsp;&nbsp;&nbsp;&nbsp;<b>" + loanamtword + "</b></div>" +
						"<div class='row-fluid show-grid' style='margin-bottom:5px;'> ८) &nbsp;&nbsp;&nbsp;कर्ज मागणी कारण  &nbsp;&nbsp;&nbsp;&nbsp;<b>" + reason + "</b></div>" +
						"<div class='row-fluid show-grid' style='margin-bottom:5px;'> ९)  &nbsp;&nbsp;&nbsp;बँक खाते क्रमांक &nbsp;&nbsp;&nbsp;&nbsp;<b>" + bankaccountnumber + "</b>" +
						"&nbsp;&nbsp;&nbsp; बँकेचे नाव &nbsp;&nbsp;&nbsp;&nbsp;<b>" + bankname + "</b>" +
						"&nbsp;&nbsp;&nbsp;बँकेची शाखा  &nbsp;&nbsp;&nbsp;&nbsp;<b>" + bankbranch + "</b>" +
						"&nbsp;&nbsp;&nbsp;बँक IFSC  &nbsp;&nbsp;&nbsp;&nbsp;<b>" + ifsccode + "</b></div>" +						
						"<div class='row-fluid show-grid' style='margin-bottom:5px;'> १०)  &nbsp;&nbsp;&nbsp;जामिनादाराचा खाते क्रमांक &nbsp;&nbsp;&nbsp;&nbsp;<b>" + witnesskhateno + "</b>" +
						"&nbsp;&nbsp;&nbsp;जामिनादाराचे संपूर्ण नाव  &nbsp;&nbsp;&nbsp;&nbsp;<b>" + witnessname + "</b><br>" +
						"&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;जामिनादाराचा हुद्दा &nbsp;&nbsp;&nbsp;&nbsp;<b>" + witnessposition + "</b>" +						
						"&nbsp;&nbsp;&nbsp;जामिनादाराचा पत्ता  &nbsp;&nbsp;&nbsp;&nbsp;<b>" + witnessaddress + "</b></div>" +							
						"<div class='row-fluid show-grid'style='line-height:30px;padding-top:15px;border-bottom: 1px solid black;'>&nbsp;&nbsp;&nbsp;मला या संस्थेचे हल्ली अंमलात असलेले  व पुढेही अंमलात येणारे  नियम , पोटनियम जनरल सभेचे व मॅनेजमेंट कमिटीचे निर्णय हे सर्वमान्य असून , त्याप्रमाणे वागण्यास मी कबुल आहे. तरी मला वरील  मागणीप्रमाणे  कर्ज मिळावे , हि विनंती.</div><br><br><br>" +
						"<div class='row-fluid show-grid' style='line-height:30px;padding-top:30px;'><b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;उपव्यवस्थापक&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;व्यवस्थापक"+
						"&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;व्ह.चेअरमन &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;चेअरमन</b></div>"+
						"<div class='row-fluid show-grid' style='font-size: 14px;'>&nbsp;&nbsp;&nbsp;अ.नगर जि. प. सर्व्हंट्स &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+
						"अ.नगर जि. प. सर्व्हंट्स&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;अ.नगर जि. प. सर्व्हंट्स&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;अ.नगर जि. प. सर्व्हंट्स</div>"+
						"<div class='row-fluid show-grid' style='font-size: 14px;'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;को.क्रेडीट.सोसा.ली.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"+
						"को.क्रेडीट.सोसा.ली.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;को.क्रेडीट.सोसा.ली.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;को.क्रेडीट.सोसा.ली.</div><br><br>"+
						"<span style='float:right;padding-bottom:15px;'>" + button +"</span>";
						  
                          let newWin = window.open();
                           
                          newWin.document.write(result);
						  
				
                				
			},
			error:function (xhr, ajaxOptions, thrownError){ 
				alert(thrownError);
			}
			});
	}); 
		
</script>
			<script>	
			
	
	$('.table tbody').on("click", ".btn-danger", function(e) {
		e.preventDefault();
		    var control = $(this);
			var oldHtml = control.html();
		 var clickedID = this.id.split('-');
		 var DbNumberID = clickedID[1];
		 var myData = 'recordToView='+ DbNumberID;
		 
		 jQuery.ajax({
			type: "POST",
			url: "rejectloanapllication.php",
			dataType:"text",
			data:myData ,
			success:function(response){
				control.html(oldHtml);
				var myvar = response.toString();
				
				  
				var arr = myvar.split('`'); 				
				 var application_id = arr[0];		 
						
						
			alert ("अर्ज क्रमांक "+application_id+"  हा नाकारण्यात आला आहे");
			window.location.reload();

	},
			error:function (xhr, ajaxOptions, thrownError){
				alert(thrownError);
			}
			});
	}); 
	
	
	
	
	
</script>
<script>	
			
	
	$('.table tbody').on("click", ".btn-success", function(e) {
		e.preventDefault();
		    var control = $(this);
			var oldHtml = control.html();
		 var clickedID = this.id.split('-');
		 var DbNumberID = clickedID[1];
		 var myData = 'recordToView='+ DbNumberID;
		 
		 jQuery.ajax({
			type: "POST",
			url: "acceptloanapplication.php",
			dataType:"text",
			data:myData ,
			success:function(response){
				control.html(oldHtml);
				var myvar = response.toString();
				
				  
				var arr = myvar.split('`'); 				
				 var application_id = arr[0];		 
						
						
			alert ("अर्ज क्रमांक "+application_id+"  हा स्वीकारण्यात आला आहे");
             window.location.reload();

	},
			error:function (xhr, ajaxOptions, thrownError){
				alert(thrownError);
			}
			});
	}); 
	</script>
		<script>	
			
	
	$('.table tbody').on("click", ".btn-warning", function(e) {
		e.preventDefault();
		    var control = $(this);
			var oldHtml = control.html();
		 var clickedID = this.id.split('-');
		 var DbNumberID = clickedID[1];
		 var myData = 'recordToView='+ DbNumberID;
		 
		 jQuery.ajax({
			type: "POST",
			url: "deleteloanapllication.php",
			dataType:"text",
			data:myData ,
			success:function(response){
				control.html(oldHtml);
				var myvar = response.toString();
				
				  
				var arr = myvar.split('`'); 				
				 var application_id = arr[0];		 
						
						
			alert ("अर्ज क्रमांक "+application_id+"  हा काढून टाकण्यात आला आहे");
			window.location.reload();

	},
			error:function (xhr, ajaxOptions, thrownError){
				alert(thrownError);
			}
			});
	}); 
	
	
	
	
	
</script>
	<script>

	</script>
					  <style type="text/css" media="print">
    .NonPrintable
    {
      display: none;
    }
  </style>
					
                                         <input type="button" id="printloanreport" value="प्रिंट" class="NonPrintable";/><input type="button" id="downloadbank" value="डाउनलोड" class="NonPrintable"/>
										 <!-- Modal -->
<!--div class="modal fade bd-example-modal-xl" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
	  <form class"class="border-0">
      <div class="control-group">
							   
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
       <!-- <button type="button" class="btn btn-primary">Print</button>-->
		<!--input type='button' id='btn' value='Print' onclick='printDiv();'>
		
      </div>
    </div>
  </div>
</div>
										 	 
				</div-->				 
			 			 
			</div><!--/row-->
				</div><!--/span-->			
			</div><!--/row-->  
<?php include('footer.php'); ?>

 
	