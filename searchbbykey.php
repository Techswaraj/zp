<?php
 require('config.php');
                                  

 if (isset($_POST['action']) &&  ($_POST['action'] == "ok"))
         {
         	  $result=mysql_query("SET NAMES utf8");
              $search = $_POST['search'];
     		  $val1 = $_POST['textfield'];
     		    if ($search == "type")
				 {
				 	$sqlSelect=mysql_query("SET NAMES utf8");
				   	$sqlSelect = "SELECT * from members WHERE userType = 3  AND userId LIKE '$val1%'";
				 } 
                 if ($search == "number")
				 {
				 	$sqlSelect=mysql_query("SET NAMES utf8");
				   	$sqlSelect = "SELECT * from members WHERE userType = 0  AND userId LIKE '$val1%'";
				 } 
     		  if ($search == "name")
				 {
				 	$sqlSelect=mysql_query("SET NAMES utf8");
				   	$sqlSelect = "SELECT * from members WHERE userType = 0  AND userName LIKE '$val1%'";
				 } 
			  if ($search == "mobile")
				 {
				 	$sqlSelect=mysql_query("SET NAMES utf8");
				    $sqlSelect = "SELECT * from members WHERE userType = 0  AND userMobile LIKE '$val1%'";
				 }
		 $result=mysql_query($sqlSelect);	
			 if($result>0)
			 {									
				 while($rowCat =mysql_fetch_array($result))
				 {
					 $id=$rowCat["userId"];	
					 $mob=$rowCat["userMobile"];
					echo '<tr id="'.$rowCat["userId"].'">
							<td>'.$rowCat["userId"].'</td>
							<td>'.$rowCat["userName"].'</td>
							<td>'.$rowCat["userMobile"].'</td>
							<td>'.$rowCat["address"].'</td>
							<td>'.$rowCat["doj"].'</td>
							<td>'.$rowCat["dob"].'</td>
							
							<th><a href="#" id="edit-'.$rowCat["userId"].'" class="btn btn-edit" ><i class="icon-edit"></i></a></th>
							</tr>';
			    }
             }
       }  

						
							?>