<?php
  require('config.php');
          
  if($_POST['action'] == "show")
  {     
     $id=$_POST['id'];
	 
	  $data=array();
	   $qry=mysql_query("SET NAMES utf8");
	  $sq="select * from sanchalak where type='1' or type='2'" ;
	  $qry = mysql_query($sq);
	  while($row=mysql_fetch_array($qry))
	  {
	   
		$newpath=str_replace("../","",$row['path']);
		echo "<li>";
            echo "<figure class='clear'>";
              echo "<div class='imgl boxholder'><img src='".$newpath."' alt=''></div>";
              echo "<figcaption> ".$row['sname']."<br>".$row['soccupation'].",<br>मो.".$row['mobileno'];
			  echo "<br>";
                echo "<footer class='read-more'><a href='sanchalakmahiti.html'>सविस्तर माहिती  &raquo;</a></footer>";
              echo "</figcaption>";
            echo "</figure>";
          echo "</li>";
	
	  }
	
	}

	if($_POST['action'] == "news")
	{
		$sql=mysql_query("SET NAMES utf8");
		$sql = "select newsid,title from news where flag=1";
		$qry = mysql_query($sql);
		while ($row = mysql_fetch_array($qry))
		 {   $newsid=$row['newsid'];
			echo "<br><li style='color:#666666;font-size: 15px;'><a href='chalughadamodi.php?nid=$newsid' style='color:#666666;'>".$row['title']."</a></li><br>";
		 }
	}
	
?>	
	