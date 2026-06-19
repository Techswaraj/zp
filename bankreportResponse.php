<?php
 require('config.php');
                                  

 if (isset($_POST['action']) &&  ($_POST['action'] == "ok"))
         {
         	  $result=mysql_query("SET NAMES utf8");
              $search = $_POST['search'];
     		  $val1 = $_POST['textfield'];
                 if ($search == "number")
				 {
				 	$sqlSelect=mysql_query("SET NAMES utf8");
				   	$sqlSelect = "SELECT userId,userName, from members,bank_dtls  WHERE bank_dtls.userId =members.userId  and  members.userType = 0  and flag=0 AND members.userId LIKE '$val1%'";
				 } 
     		  if ($search == "name")
				 {
				 	$sqlSelect=mysql_query("SET NAMES utf8");
				   	$sqlSelect = "SELECT * from members,bank_dtls  WHERE bank_dtls.userId =members.userId  and members.userType = 0  and flag=0 AND members.userName LIKE '$val1%'";
				 } 
			  if ($search == "mobile")
				 {
				 	$sqlSelect=mysql_query("SET NAMES utf8");
				    $sqlSelect = "SELECT * from members,bank_dtls  WHERE bank_dtls.userId =members.userId  and  members.userType = 0  and flag=0 AND bank_dtls.acno LIKE '$val1%'";
				 }
		 $result=mysql_query($sqlSelect);	
			 $result=mysql_query($sqlSelect);
          $d="1";   
          if($result>0)
          {                         
             while($rowCat =mysql_fetch_array($result))
             {
                $id=$rowCat["userId"]; 
                echo '<tr id="'.$id.'">                                              
                <td>'.$d.'</td>
 <td>'.$rowCat["userId"].'</td> 
 <td>'.$rowCat["userName"].'</td> 
                <td>'.$rowCat["bank_name"].'</td>             
                <td>'.$rowCat["branch"].'</td>
                <td>'.$rowCat["ifsc"].'</td>
                <td>'.$rowCat["acno"].'</td>               
                <td><button class="btn btn-success edit" data-id="'.$id.'"  onclick="showbank(this);" style="width:100px;">निवडा</button></td>                     
                </tr>';
                $d++;
              }
           } 
       }  

						
							?>