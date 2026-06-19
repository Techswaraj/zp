<?php

  require('config.php');

  if(isset($_POST['action']) && $_POST['action'] == 'save')
     {
    
        $sql=mysql_query("SET NAMES utf8");

		 $msg=$_POST['msg'];
		// $msg1=$_POST['msg1'];
		 $no=$_POST['no'];
		 $mob=$_POST['mob'];
		 $utype=$_POST['utype'];
		
          $mno=array();
          $mno=explode(',',$mob);
    
       $l=sizeof($mno);

          $uid=array();
		  $uid=explode(',',$no);
		  $len=sizeof($uid);
          $resp="";	 
          $id="";

			$sql   = "select max(msg_id)+1 as id from msg";
			$query = mysql_query($sql);
			//print_r($query);				
			if($query=="")
			{
			     $id=1;
			}else{ 
			   	  $res=mysql_fetch_array($query);
				  $id=$res['id'];				  
		   }		
				$sql= "insert into msg values('".$id."','".$msg."')";
				$query = mysql_query($sql);
			

		  for($i=0;$i<$l;$i++)
		    {
		    	$no = $mno[$i];
                  
                  //echo  mb_detect_encoding( "092E093E091D094700200928093E09350020090509350927094209240020090609390947", "auto" );             
 				 //echo mb_convert_encoding($msg, "ASCII", "UTF-8");
		    	//$msg= mb_convert_encoding( $msg,"UTF-16","auto");
 				//$msg= mb_convert_encoding( $msg,"ASCII","auto");

		    	$msg=urlencode($msg);	
		    	 $url="http://login.bulksmsgateway.in/unicodesmsapi.php?username=zpsocnagar&password=Shri@9876&mobilenumber=$no&senderid=ZPSCSL&message=".$msg."&fl=0&dc=8&type=3";
//$url=urlencode($url);
		    	/*$url="http://sms.nagarzpsociety.org/sendsms/bulksms?username=bukl-zpscsl&password=zps@123&type=2&dlr=1&destination=$no&source=ZPSCSL&message=".$msg1;//mb_convert_encoding($msg, "ASCII", "auto") */	            
                $curl = curl_init();

				  curl_setopt_array($curl, array(
				  CURLOPT_RETURNTRANSFER => 1,
				  CURLOPT_URL => $url,
	              )); 

	             $resp = curl_exec($curl);
				  curl_close($curl);

					if ($resp!="")
		              {  		              		              	
			              	           if($mno[$i]!="")
			              	          {

							           $sql   = "select max(id) as id from sent_to";
									   $query = mysql_query($sql);				
										 if($query=="")
										 {
										     $idd=1;
										 }
										else
										 { 
										      $res=mysql_fetch_array($query);
											  $idd=$res['id'];
											//echo  "<br>".$idd=$idd+1;
										 }	

										  $sql= "insert into sent_to values('".$idd."','".$uid[$i]."','".$id."','".date("h:i:sa")."','".date("d-m-Y")."','".$utype."')";
										  $query = mysql_query($sql);
										  if($query>0)
										      {	

											  }	
							    }
							    else
							    {
							    	echo "मोबाईल नंबर उपलब्ध नाही .";
							    	//echo "<div class='alert alert-danger' role='alert'>Sorry Mobile Not Available.....!</div>";
							    }			  

						  


					  }//End of $resp if	*/
			     
             }	/* End of outer for*/
         if ($resp!="")
         {
         	echo "संदेश पाठवला आहे.";
         }
         else
		 {
			echo "संदेश पाठवण्यास असमर्थ.........!";
		  }

  }

 if(isset($_POST['action']) && $_POST['action']== 'show')	
     {
     	$tbl=""; 
        $id=$_POST['id'];
        $type=$_POST['type'];
$sql=mysql_query("SET NAMES utf8");

        if($type== "1")
        {
           $sql="SELECT members.userId,members.userName,members.userMobile,members.address from members,msg,sent_to WHERE members.userId=sent_to.user_id AND msg.msg_id=sent_to.msg_id AND members.userType='0'  AND sent_to.msg_id='".$id."' AND sent_to.type='".$type."'";
        	$query=mysql_query($sql);
        	$i=1;
	        while($row=mysql_fetch_array($query))
	        {
	           $tbl.="<tr>";
	           $tbl.="<td>".$i."</td>";
	          
               $tbl.="<td>".$row['userName']."</td>";
            	
               $tbl.="<td>".$row['userMobile']."</td>";
               $tbl.="<td>".$row['address']."</td>";
               $tbl.="</tr>";
               $i++;
	        }
	   }  

	    if($type== "2")
        {
           $result=mysql_query("SET NAMES utf8");	
           $sql="SELECT sanchalak.sname,sanchalak.mobileno from sanchalak,msg,sent_to WHERE sanchalak.sid=sent_to.user_id AND msg.msg_id=sent_to.msg_id AND sent_to.msg_id='".$id."' AND sent_to.type='".$type."'";
        	$query=mysql_query($sql);
        	$i=1;
	        while($row=mysql_fetch_array($query))
	        {
	           $tbl.="<tr>";
	           $tbl.="<td>".$i."</td>";	
               $tbl.="<td>".$row['sname']."</td>";
               $tbl.="<td>".$row['mobileno']."</td>";
               $tbl.="<td></td>";
               $tbl.="</tr>";
               $i++;
	        }
	   } 


	   if($type== "3")
        {
           $result=mysql_query("SET NAMES utf8");	
           $sql="SELECT karmachari.kname,karmachari.mobileno from karmachari,msg,sent_to WHERE karmachari.kid=sent_to.user_id AND msg.msg_id=sent_to.msg_id AND sent_to.msg_id='".$id."' AND sent_to.type='".$type."'";
        	$query=mysql_query($sql);
        	$i=1;
	        while($row=mysql_fetch_array($query))
	        {
	           $tbl.="<tr>";
	           $tbl.="<td>".$i."</td>";	
               $tbl.="<td>".$row['kname']."</td>";
               $tbl.="<td>".$row['mobileno']."</td>";
               $tbl.="<td></td>";
               $tbl.="</tr>";
               $i++;
	        }
	   } 
	    echo $tbl;    
     }	
  if(isset($_POST['action']) && ($_POST['action'])=="remove")
  	 {
  	 	$type=$_POST['type'];  	 	
  	   	$sql="Update sent_to set type=0 WHERE type=$type";
  	 	$query=mysql_query($sql);
  	 	if($query>0)
  	 	{ 
  	 	}
  	 }



	
ob_end_flush();
?>