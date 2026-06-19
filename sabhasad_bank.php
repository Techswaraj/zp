<?php
     require('config.php');
	  if (!isset($_POST['action']))
	         {
	         	$result=mysql_query("SET NAMES utf8");
	            $sqlSelect = "SELECT members.userId,members.userName,bank_dtls.bank_name,bank_dtls.branch,bank_dtls.ifsc,bank_dtls.acno from members,bank_dtls WHERE  members.userId=bank_dtls.userId  AND  members.userType = 0  AND bank_dtls.flag=0";      
				 $result=mysql_query($sqlSelect);
				 $i="1";	
				 if($result>0)
				 {									
					 while($rowCat =mysql_fetch_array($result))
					 {
					
					 echo '<tr>	
					 
                                         <td>'.$rowCat["userId"].'</td>				 						
					 <td><input type="hidden" value="'.$rowCat["userId"].'">'.$rowCat["userName"].'</td>
					 <td>'.$rowCat["bank_name"].'</td>
					 <td>'.$rowCat["branch"].'</td>
					 <td>'.$rowCat["ifsc"].'</td>
					 <td>'.$rowCat["acno"].'</td>							
					 </tr>';
					 $i++;
				     }
			     } 
			   }

/*Searching bank data*/
if (isset($_POST['action']) &&  ($_POST['action'] == "search"))
         {
         	$result=mysql_query("SET NAMES utf8");
              $search = $_POST['search'];
     		  $val1 = $_POST['textfield'];
                        if ($search == "number")
				 {
				 	$sqlSelect=mysql_query("SET NAMES utf8");
				   	
				    $sqlSelect = "SELECT members.userId, members.userName,bank_dtls.bank_name,bank_dtls.branch,bank_dtls.ifsc,bank_dtls.acno from members,bank_dtls WHERE  members.userId=bank_dtls.userId  AND  members.userType = 0  AND bank_dtls.flag=0  AND members.userId LIKE '$val1%'";
				 } 
     		   if ($search == "name")
				 {
				    $sqlSelect = "SELECT members.userId, members.userName,bank_dtls.bank_name,bank_dtls.branch,bank_dtls.ifsc,bank_dtls.acno from members,bank_dtls WHERE  members.userId=bank_dtls.userId  AND  members.userType = 0  AND bank_dtls.flag=0  AND members.userName LIKE '$val1%'";
				 } 
			  if ($search == "acno")
				 {
					$sqlSelect = "SELECT members.userId, members.userName,bank_dtls.bank_name,bank_dtls.branch,bank_dtls.ifsc,bank_dtls.acno from members,bank_dtls WHERE  members.userId=bank_dtls.userId  AND  members.userType = 0  AND bank_dtls.flag=0  AND members.userId LIKE '$val1%'";
				 }
		 $result=mysql_query($sqlSelect);
		     $i="";	
			 if($result>0)
			 {									
				 while($rowCat =mysql_fetch_array($result))
				 {
					 echo '<tr>	
					 <td>'.$rowCat["userId"].'</td>				 						
					 <td><input type="hidden" value="'.$rowCat["userId"].'">'.$rowCat["userName"].'</td>
					 <td>'.$rowCat["bank_name"].'</td>
					 <td>'.$rowCat["branch"].'</td>
					 <td>'.$rowCat["ifsc"].'</td>
					 <td>'.$rowCat["acno"].'</td>							
					 </tr>';
					 $i++;
			    }
             }
       }  		   


?>