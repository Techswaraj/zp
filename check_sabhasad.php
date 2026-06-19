<?php
ob_start();
 session_start();

 //$row=mysql_query("SET NAMES utf8");
 // $_SESSION['uid']=mysql_query("SET NAMES utf8");
  if($_POST['action'] == 'login' )
 {       

     require('config.php');
       /* $_SESSION['un'] = $_POST['uname'];
        $_SESSION['pw'] = $_POST['upass'];*/
       
        $myusername=mysql_real_escape_string($_POST['uname']); 
        $mypassword=mysql_real_escape_string($_POST['upass']);



 $result=mysql_query("SET NAMES utf8");

if($myusername!="" && $mypassword!="")
{
        $result = mysql_query("SELECT * FROM members WHERE un='".$myusername."' AND pass='".$mypassword."' ");
        $count=mysql_num_rows($result);


       if($count==1)
          {      
            $row=mysql_fetch_array($result); 
            $_SESSION['uid']=$row['userId'];
            //header("Location:admin.html");
            echo $row['userId'];
        }
        else
        {
          echo  "Sorry..User name or Password is Invalid"; 
                 
        
        }

}
        else
        {
          echo  "Sorry..User name or Password is Invalid"; 
                 
        
        }		

}
    ob_end_flush();    
?>