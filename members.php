<?php

    require('config.php');
 /* if (!isset($_POST['action']))
         {
         	$result=mysql_query("SET NAMES utf8");
       $sqlSelect = "SELECT * from members WHERE userType = 0";      
			 $result=mysql_query($sqlSelect);	
			 if($result>0)
			 {									
				 while($rowCat =mysql_fetch_array($result))
				 {
				 $id=$rowCat["userId"];	
				 $mob=$rowCat["userMobile"];
				 echo '<tr id="'.$mob.'">
				 <td id="'.$id.'" class="user">
				 <input type="checkbox" class="unique_mem" onclick="addthisno(this)" name="unique_mem"> 
				                                
				 </td>
		                 <td>'.$rowCat["userId"].'</td>						
				 <td>'.$rowCat["userName"].'</td>
				 <td>'.$rowCat["userMobile"].'</td>
				 <td>'.$rowCat["address"].'</td>
											
				 </tr>';
			     }
		     } 
		   }  */ 
      if (isset($_POST['action']) &&  ($_POST['action'] == "sabhasad"))
         {$result=mysql_query("SET NAMES utf8");
         	 $sqlSelect = "SELECT * from members WHERE userType = 0";      
			 $result=mysql_query($sqlSelect);	
			 if($result>0)
			 {									
				 while($rowCat =mysql_fetch_array($result))
				 {
				 $id=$rowCat["userId"];	
				 $mob=$rowCat["userMobile"];
				 echo '<tr id="'.$mob.'">
				 <td id="'.$id.'" class="user">
				 <input type="checkbox" class="unique_mem" onclick="addthisno(this)" name="unique_mem"> 
				                                
				 </td>
				<td>'.$rowCat["userId"].'</td>							
				 <td>'.$rowCat["userName"].'</td>
				 <td>'.$rowCat["userMobile"].'</td>
				 <td>'.$rowCat["address"].'</td>
											
				 </tr>';
			     }
		     } 

         }




	  if (isset($_POST['action']) &&  ($_POST['action'] == "sanchalak"))
         {$result=mysql_query("SET NAMES utf8");
         	 $sqlSelect = "SELECT * from sanchalak";      
			 $result=mysql_query($sqlSelect);	
			 if($result>0)
			 {									
				 while($rowCat =mysql_fetch_array($result))
				 {
				 $id=$rowCat["sid"];	
				 $mob=$rowCat["mobileno"];
				 echo '<tr id="'.$mob.'">
				 <td id="'.$id.'" class="user">
				 <input type="checkbox" class="unique_mem" onclick="addthisno(this)" name="unique_mem"> 
				                                
				 </td>
				<td>'.$id.'</td>								
				 <td>'.$rowCat["sname"].'</td>
				 <td>'.$rowCat["mobileno"].'</td>
				 <td></td>
											
				 </tr>';
			     }
		     } 

         }

   
      if (isset($_POST['action']) &&  ($_POST['action'] == "karmchari"))
         {$result=mysql_query("SET NAMES utf8");
         	 $sqlSelect = "SELECT * from karmachari";      
			 $result=mysql_query($sqlSelect);	
			 if($result>0)
			 {									
				 while($rowCat =mysql_fetch_array($result))
				 {
				 $id=$rowCat["kid"];	
				 $mob=$rowCat["mobileno"];
				 echo '<tr id="'.$mob.'">
				 <td id="'.$id.'" class="user">
				 <input type="checkbox" class="unique_mem" onclick="addthisno(this)" name="unique_mem"> 
				                                
				 </td>
				<td>'. $id.'</td>								
				 <td>'.$rowCat["kname"].'</td>
				 <td>'.$rowCat["mobileno"].'</td>
				 <td></td>
											
				 </tr>';
			     }
		     } 

         }


	 if (isset($_POST['action']) &&  ($_POST['action'] == "ok"))
         {
         	  $result=mysql_query("SET NAMES utf8");
              $search = $_POST['search'];
     		  $val1 = $_POST['textfield'];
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
					 echo '<tr id="'.$mob.'">
					 <td id="'.$id.'" class="user">
					 <input type="checkbox" class="unique_mem" onclick="addthisno(this)" name="unique_mem"> 					                                
					 </td>	
                                         <td>'.$rowCat["userId"].'</td>											
					 <td>'.$rowCat["userName"].'</td>
					 <td>'.$rowCat["userMobile"].'</td>
					 <td>'.$rowCat["address"].'</td>												
					 </tr>';
			    }
             }
       }  

/*Search sanchalak*/
     if (isset($_POST['action']) &&  ($_POST['action'] == "san"))
         {$result=mysql_query("SET NAMES utf8");
              $search = $_POST['search'];
     		  $val1 = $_POST['textfield'];
     		  if ($search == "name")
				 {
					$sqlSelect = "SELECT * from sanchalak WHERE  sname LIKE '$val1%'";
				 } 
			  else if ($search == "mobile")
				 {
					$sqlSelect = "SELECT * from sanchalak WHERE  mobileno LIKE '$val1%'";
				 }
				 else
				 {
				 	$sqlSelect = "SELECT * from sanchalak";
				 }				
		 $result=mysql_query($sqlSelect);	
			 if($result>0)
			 {									
				 while($rowCat =mysql_fetch_array($result))
				 {
					 $id=$rowCat["sid"];	
					 $mob=$rowCat["mobileno"];
					 echo '<tr id="'.$mob.'">
					 <td id="'.$id.'" class="user">
					 <input type="checkbox" class="unique_mem" onclick="addthisno(this)" name="unique_mem"> 					                                
					 </td>
                                         <td>'.$rowCat["userId"].'</td>												
					 <td>'.$rowCat["sname"].'</td>
					 <td>'.$rowCat["mobileno"].'</td>
					 <td></td>												
					 </tr>';
			    }
             }
       }  
/* Search Karmchari */
    if (isset($_POST['action']) &&  ($_POST['action'] == "karm"))
         {$result=mysql_query("SET NAMES utf8");
              $search = $_POST['search'];
     		  $val1 = $_POST['textfield'];
     		  if ($search == "name")
				 {
					$sqlSelect = "SELECT * from karmachari WHERE kname LIKE '$val1%'";
				 } 
			  else if ($search == "mobile")
				 {
					$sqlSelect = "SELECT * from karmachari WHERE  mobileno LIKE '$val1%'";
				 }
				 else
				 {
				 	$sqlSelect = "SELECT * from karmachari";
				 }				
		 $result=mysql_query($sqlSelect);	
			 if($result>0)
			 {									
				 while($rowCat =mysql_fetch_array($result))
				 {
					 $id=$rowCat["kid"];	
					 $mob=$rowCat["mobileno"];
					 echo '<tr id="'.$mob.'">
					 <td id="'.$id.'" class="user">
					 <input type="checkbox" class="unique_mem" onclick="addthisno(this)" name="unique_mem"> 					                                
					 </td>	
                                         <td>'.$rowCat["userId"].'</td>											
					 <td>'.$rowCat["kname"].'</td>
					 <td>'.$rowCat["mobileno"].'</td>
					 <td></td>												
					 </tr>';
			    }
             }
       }  

						
?>