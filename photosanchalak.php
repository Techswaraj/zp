<?php
  require('config1.php');
         
  if($_POST['action'] == "show")
  {     
    
	 
	
	//  $qry=mysql_query("SET NAMES utf8");
	  $sq="select * from sanchalak order by type, sid  " ;
	 // $qry = mysql_query($sq);
	  	  $qry = $mysqli->query($sq);

	    $i=0;
	  while($row=$qry->fetch_assoc())
	  {
	   
		$newpath=str_replace("../","",$row['path']);
		 if(($i%6)==0)
		 {
			 echo "<br>";
	      echo "<li class='one_quarter'>";
		 }	
		 else{  echo "<li class='one_quarter'>";}
	    
            echo "<figure class='team-member'><div class='boxholder'><img class='img-container' src='".$newpath."'alt='' style=height:140px;></div>";
             echo "<figcaption>";
                echo "<p class='team-name'style=font-size:13px;> ".$row['sname']."</p>";
                echo "<p class='team-title' style=font-size:12px;>".$row['soccupation'].", ".$row['mobileno']."</p>";
                 echo "</figcaption>";
            echo "</figure>";
          echo "</li>";	
		 
		  $i++;
	  }
	
	}
?>	
	