<?php
   include_once("config.php");

     if(!isset($_POST['action']))
     	  {
             $sqlSelect=mysql_query("SET NAMES utf8"); 
     	  	   $option="";
             $sql="SELECT * from members WHERE userType='0'";
             $option="<option value=''>--Select--</option>";
             $query=mysql_query($sql);
               while ($row=mysql_fetch_array($query)) 
               {
               	   $option.="<option value=".$row['userId'].">".$row['userName']."</option>";
               }
             echo $option;  
     	  }
?>
