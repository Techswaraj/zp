<?php	

include_once("config.php");	
$result=mysql_query("SET NAMES utf8");
$query=mysql_query("SET NAMES utf8");
if(isset($_POST["recordToView"]) && strlen($_POST["recordToView"])>0)
{
$recordToView = $_POST["recordToView"];
$query = "SELECT  * ,DATE_FORMAT(`applicationdate`,'%d-%m-%Y') as newappdate FROM loanapplication WHERE application_id = '".$recordToView."' LIMIT 1";
$result=mysql_query($query);  
 
			  
	while($rowItem = mysql_fetch_array($result)){
		$application_id = $recordToView;
		$username = $rowItem["username"]; 
		 $khateno = $rowItem["khateno"];  
        $mobileno =$rowItem["mobileno"];   	
         $dob =$rowItem["bithdate"];   
        $address =$rowItem["address"];   
	   $position = $rowItem["position"];
	    $division = $rowItem["division"];
		 $jobcompletedyear = $rowItem["jobcompletedyear"];
		  $jobcompletedmonth = $rowItem["jobcompletedmonth"];
	   $salary = $rowItem["salary"];
	     $extrasalary = $rowItem["extrasalary"];
		   $totalsalary = $rowItem["totalsalary"];
      $loantype = $rowItem["loantype"];	  				  
	    $loanamt = $rowItem["loanamt"];	
        $loanamtword = $rowItem["loanamtword"];	
        $reason = $rowItem["reason"];			
		 $jobtype = $rowItem["jobtype"];		
		  $sharescount = $rowItem["sharescount"];
		  $witnessname = $rowItem["witnessname"];
		  $witnessposition = $rowItem["witnessposition"];
		  $witnessaddress = $rowItem["witnessaddress"];
		  $applicationdate = $rowItem["newappdate"];
	   	  $profilepic = $rowItem["profilepic"];
		  $witnesskhateno = $rowItem["witnesskhateno"];
		   $bankaccountnumber = $rowItem["bankaccountnumber"];
		    $bankname = $rowItem["bankname"];
		     $bankbranch = $rowItem["bankbranch"];
		      $ifsccode = $rowItem["ifsccode"];
		  
		  
          
		} 
		
		echo $application_id;
		echo '`'.$username;
		echo '`'.$khateno;
		echo '`'.$mobileno;
		echo '`'.$dob;
		echo '`'.$address;
		echo '`'.$position;
		echo '`'.$division;
		echo '`'.$jobcompletedyear;
		echo '`'.$jobcompletedmonth;
		echo '`'.$salary;
		echo '`'.$extrasalary;
		echo '`'.$totalsalary;
		//echo '`'.$loantype;
		if( $loantype ==1)
	                { 
				       echo '`'."तातडी" ;
				    }	 
                  else
				  {
					  echo '`'."शैक्षणिक";
				  }	
				  
		echo '`'.$loanamt;
		echo '`'.$loanamtword;
		echo '`'.$reason;
		echo '`'.$jobtype;
		echo '`'.$sharescount;
		echo '`'.$witnessname;
		echo '`'.$witnessposition;
		echo '`'.$witnessaddress;
		echo '`'.$applicationdate;
        echo '`'.$profilepic;
		 echo '`'.$witnesskhateno;
		 echo '`'.$bankaccountnumber;
		 echo '`'.$bankname;
		 echo '`'.$bankbranch;
		 echo '`'.$ifsccode;
		
}
else
{
echo "Invalid Operation";
}
 
?>