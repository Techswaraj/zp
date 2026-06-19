<?php
   include_once("admin/config.php");

     if(!isset($_POST['action']))
     	  {
     	  	 $option="";
             $sql=mysql_query("SET NAMES utf8");
             $sql="SELECT members.userName,members.profilepic,thakbakidar.amount from members,thakbakidar WHERE  members.userId=thakbakidar.userId  AND  members.userType = 0  AND thakbakidar.paid=0 AND thakbakidar.flag=1";
             
             $query=mysql_query($sql);
             //$option.="<div class='imgl boxholder'><img src='images/demo/team-member -80.gif' alt='></div>";
               while ($row=mysql_fetch_array($query)) 
               {

               /*  $option.="  <div><img style='height:80x;width:100px;' src=".$row['profilepic']." alt='NA'>
                   <h2 style='font-size:15px;'>श्री./सौ.".$row['userName']."<br>बाकी:<u>".$row['amount']."</u> रुपये.</h2><br> 
                   
                 </div>";*/
                 echo "<li>";
            echo "<figure class='clear'>";
              echo "<div class='imgl boxholder'><img src='".$row['profilepic']."' alt='NA'></div>";
              echo "<figcaption class='clear'><br> श्री./सौ.".$row['userName']."<br>बाकी:<u>".$row['amount']."</u> रुपये.</h2><br> ";
        echo "<br>";
               // echo "<footer class='read-more'><a href='sanchalakmandal.html'>सविस्तर माहिती  &raquo;</a></footer>";
              echo "</figcaption>";
            echo "</figure>";
          echo "</li>";

               }
             echo $option;  
     	  }
?>
