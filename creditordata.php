<?php

    require('config.php');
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
  if (!isset($_POST['action']))
         {
         	$result=mysql_query("SET NAMES utf8");
            $sqlSelect = "SELECT  thakbakidar.userId,members.userName ,members.address,members.userMobile,sum(thakbakidar.amount) from members,thakbakidar WHERE  members.userId=thakbakidar.userId  AND  members.userType = 0  AND thakbakidar.paid=0 AND thakbakidar.flag=1 GROUP BY thakbakidar.userId,members.userName ,members.address,members.userMobile";      
			 $result=mysql_query($sqlSelect);	
			 if($result>0)
			 {									
				 while($rowCat =mysql_fetch_array($result))
				 {
				 $id=$rowCat["userId"];	
				 $mob=$rowCat["userMobile"];
				 echo '<tr id="'.$mob.'">
				 <td id="'.$id.'" class="user">
				 <input type="checkbox" class="unique_mem" onclick="addmem(this)" name="unique_mem"> 				                                
				 </td>											
				 <td>'.$rowCat["userName"].'</td>
				 <td>'.$rowCat["userMobile"].'</td>
				 <td>'.$rowCat["address"].'</td>
				<td>'.$rowCat["sum(thakbakidar.amount)"].'</td>							
				 </tr>';
			     }
		     } 
		   }

       if (isset($_POST['action']) && ($_POST['action']=="clear"))
         {
         	$result=mysql_query("SET NAMES utf8");
             $id=$_POST['id'];
              
              $uid=array();
	          $uid=explode(',',$id);
	          $l=sizeof($uid); 
	          $res="";

	           for($i=0;$i<$l;$i++)
				 {	
		            $sqlSelect ="UPDATE thakbakidar set paid='1' WHERE userId='".$uid[$i]."'";      
					 $result=mysql_query($sqlSelect);	
					 if($result>0)
					 {									
						 $res="success";
				     } 
			    } 
			  if($res!="")
			   {   
                 echo "थकबाकीदार काढून टाकला आहे .......!";
               }
	   }  


/*Searching Creditors data*/
if (isset($_POST['action']) &&  ($_POST['action'] == "creditors"))
         {
         	$result=mysql_query("SET NAMES utf8");
              $search = $_POST['search'];
     		  $val1 = $_POST['textfield'];
     		   if ($search == "name")
				 {
				   $sqlSelect = "SELECT thakbakidar.userId,members.userName,members.address,members.userMobile,thakbakidar.amount from members,thakbakidar WHERE  members.userId=thakbakidar.userId  AND  members.userType = 0  AND thakbakidar.paid=0  AND members.userName LIKE '$val1%'";
				 } 
			  if ($search == "mobile")
				 {
					$sqlSelect = "SELECT thakbakidar.userId,members.userName,members.address,members.userMobile,thakbakidar.amount from members,thakbakidar WHERE  members.userId=thakbakidar.userId  AND  members.userType = 0  AND thakbakidar.paid=0  AND members.userMobile LIKE '$val1%'";
				 } 
				 if ($search == "number")
				 {
				   $sqlSelect = "SELECT thakbakidar.userId,members.userName,members.address,members.userMobile,thakbakidar.amount from members,thakbakidar WHERE  members.userId=thakbakidar.userId  AND  members.userType = 0  AND thakbakidar.paid=0  AND members.userId LIKE '$val1%'";
				 } 
		 $result=mysql_query($sqlSelect);	
			 if($result>0)
			 {									
				 while($rowCat =mysql_fetch_array($result))
				 {
					$id=$rowCat["userId"];	
					 $mob=$rowCat["userMobile"];
					 echo '<tr id="'.$mob.'">
					 <td id="'.$id.'" class="user">
					 <input type="checkbox" class="unique_mem" onclick="addmem(this)" name="unique_mem"> 
					                                
					 </td>
												
					 <td>'.$rowCat["userName"].'</td>
					 <td>'.$rowCat["userMobile"].'</td>
					 <td>'.$rowCat["address"].'</td>
					<td>'.$rowCat["amount"].'</td>							
					 </tr>';
			    }
             }
       }  


 if(isset($_POST['action']) && ($_POST['action'])=="sms")
 {
 	     $id=$_POST['id'];
		 $mob=$_POST['mob'];
		 $utype="1";
		 $R=0;
		 $S=0;
		 $result="";
		 $mno=array();
         $mno=explode(',',$mob);
         $l=sizeof($mno);
          $uid=array();
		  $uid=explode(',',$id);
		  $len=sizeof($uid);
          $resp="";	 
          $id=""; 
		  for($i=0;$i<$l;$i++)
		    {		    	 
				  $credit="";
				  $name="";
				  $sql=mysql_query("SET NAMES utf8"); 
				  $sql="SELECT members.userName,thakbakidar.amount from members,thakbakidar WHERE members.userId=thakbakidar.userId AND members.userType=0 AND thakbakidar.userId='".$uid[$i]."'"; 
				  $query=mysql_query($sql);
				  while ($row=mysql_fetch_array($query)) 
				  {
				  	  $name=$row['userName'];
				  	  $credit=$row['amount'];
				  	  	$hxname = String2Hex($name);
		    	   $fhxname=adddelim($hxname);
		    	    	$hxcredit = String2Hex($credit);
		    	   $fhxcredit=adddelim($hxcredit);
				    $msg1="प्रिय सभासद $name,आपली एकुण थकबाकी $credit  रुपये आहे.तरी आपण ती त्वरित भरावी.अ.नगर जि.प.सर्व्हन्ट्स को.ऑप क्रेडीट सोसायटी लि.,अहमदनगर.";

				  	    //$msg="Dear Councillor $name, your total credit amount is $credit /- Rs. So please immediate deposit it as early as possible.Z.P.Servants Co.Op Credit Society Li.,Ahmednagar.";
				  }  				    
				   	$id=fetchMsgMax();				   
				   	sendMsg($id,$msg1);					
		    	    $no=$mno[$i];
		$msg1=urlencode($msg1);	     
    	 $url="http://login.bulksmsgateway.in/unicodesmsapi.php?username=zpsocnagar&password=Shri@9876&mobilenumber=$no&senderid=ZPSCSL&message=".$msg1."&fl=0&dc=8&type=3";	                
                  $curl = curl_init();
				  curl_setopt_array($curl, array(
				  CURLOPT_RETURNTRANSFER => 1,
				  CURLOPT_URL => $url,
	              )); 
	              $resp = curl_exec($curl);
				  curl_close($curl);				  					
					//echo $resp;
					if ($resp!="")
		              {   		                		              	
			              	    if($mno[$i]!="")
			              	    {    
										  $idd=fetchMaxSent();	
										  $R=insertSentMsg($idd,$uid[$i],$id);
									   		if($R>0)
									   		{									   		
										      	      $sql=mysql_query("SET NAMES utf8");
										      		  $sql= "select witness1,witness2 from members where userId='".$uid[$i]."'";
													  $query = mysql_query($sql);
													   while ($row=mysql_fetch_array($query)) 
													   {
													   			$wt1=$row['witness1'];
													   			$wt2=$row['witness2'];
													   			$sql=mysql_query("SET NAMES utf8");
													   			$mob="";
													   			$mob1="";
													   			$sql="SELECT members.userName,members.userMobile from members WHERE members.userType=0 AND members.userId='".$wt1."'"; 
																$query=mysql_query($sql);
																while ($row=mysql_fetch_array($query)) 
																{
																    $witness1=$row['userName'];
																    $mob=$row['userMobile'];
																    $hxwitness1 = String2Hex($witness1);
		    	   													$fhxwitness1=adddelim($hxwitness1);
$msg1="प्रिय जामीनदार  $witness1, आपण  $name  यास साक्षीदार आहात. त्यांची एकुण थकबाकी $credit  रुपये आहे. तरी त्यांना ती थकबाकी भरवायची  विनंती करावी . अ.नगर जि.प.सर्व्हन्ट्स को.ऑप क्रेडीट सोसायटी लि.,अहमदनगर. ";
																	 // 
													}
													   	    	$id=fetchMsgMax();
													   	    	sendMsg($id,$msg1);																														   		
														   		$idd=fetchMaxSent();
														   		 $msg1=urlencode($msg1);	     
    	 $url="http://login.bulksmsgateway.in/unicodesmsapi.php?username=zpsocnagar&password=Shri@9876&mobilenumber=$mob&senderid=ZPSCSL&message=".$msg1."&fl=0&dc=8&type=3";	                
      	                
												                  $curl = curl_init();
																  curl_setopt_array($curl, array(
																  CURLOPT_RETURNTRANSFER => 1,
																  CURLOPT_URL => $url,
													              )); 
													              $resp = curl_exec($curl);
																  curl_close($curl);
																	//echo $resp;
																	if ($resp!="")
														              {  
														   		        $R=insertSentMsg($idd,$wt1,$id);														   		
														   	          }														   	  
																$sql=mysql_query("SET NAMES utf8");      
																$sql="SELECT members.userName,members.userMobile from members WHERE members.userType=0 AND members.userId='".$wt2."'"; 
																$query=mysql_query($sql);
																while ($row=mysql_fetch_array($query)) 
																{
																    $witness2=$row['userName'];
																    $mob1=$row['userMobile'];
																     $hxwitness2 = String2Hex($witness2);
		    	   													$fhxwitness2=adddelim($hxwitness2);
																    $msg1="प्रिय जामीनदार  $witness2, आपण  $name  यास साक्षीदार आहात. त्यांची एकुण थकबाकी $credit  रुपये आहे. तरी त्यांना ती थकबाकी भरवायची  विनंती करावी . अ.नगर जि.प.सर्व्हन्ट्स को.ऑप क्रेडीट सोसायटी लि.,अहमदनगर";
																													}
																$id=fetchMsgMax();
																sendMsg($id,$msg1);																														   		
														   		$idd=fetchMaxSent();
														   		 $msg1=urlencode($msg1);	     
    	 $url="http://login.bulksmsgateway.in/unicodesmsapi.php?username=zpsocnagar&password=Shri@9876&mobilenumber=$mob1&senderid=ZPSCSL&message=".$msg1."&fl=0&dc=8&type=3";	                
      	                
												                  $curl = curl_init();
																  curl_setopt_array($curl, array(
																  CURLOPT_RETURNTRANSFER => 1,
																  CURLOPT_URL => $url,
													              )); 
													              $resp = curl_exec($curl);
																  curl_close($curl);
																	//echo $resp;
																	if ($resp!="")
														              { 
																   		$R=insertSentMsg($idd,$wt2,$id);																   		
														   	          }														   	  
													   }
											  }	
							    }							    			  
					 }//End of $resp if	
			     
             }/* End of outer for*/             
         if ($resp!="")
         {
         	echo $Result="संदेश पाठवला आहे.";        	
         }
         else
		{
		   echo "संदेश पाठवण्यास असमर्थ.........!";
		}	       
 }

 function insertSentMsg($idd,$uid,$id)
 {
 	 $sql=mysql_query("SET NAMES utf8");	
 	 $sql= "insert into sent_to values('".$idd."','".$uid."','".$id."','".date("h:i:sa")."','".date("d-m-Y")."','1')";
	 $query = mysql_query($sql);
	 if($query>0)
	   {
	   	  return 1;
	   }

 }

 function sendMsg($id,$msg)
  {
  	$sql=mysql_query("SET NAMES utf8");
    $sql= "insert into msg values('".$id."','".$msg."')";
	$query = mysql_query($sql);
	if($query>0)
	{

    }

  }

 function fetchMaxSent()
   {

       $sql   = "select max(id) as id from sent_to";
	   $query = mysql_query($sql);				
		 if($query=="")
		   return  $idd=1;
		else
		 { 
		      $res=mysql_fetch_array($query);
			  $idd=$res['id'];
			 return $idd=$idd+1;
		 }	
   }

 function fetchMsgMax()
   {
   	  $sql   = "select max(msg_id) as id from msg";
		  $query = mysql_query($sql);
						
		if($query=="")
		   return $id=1;
		else
		   { 
		   	  $res=mysql_fetch_array($query);
			  $id=$res['id'];
			 return $id=$id+1;
		   }	
   }


?>		   