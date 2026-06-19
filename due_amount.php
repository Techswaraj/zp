<?php 
   require('config1.php');


	$rec_due_amt=$_POST['recived_amt'];

	if(isset($_POST['submit_recived_amt']))
	{
	
		   $id=$id+1;
		  }
		  //$query=mysql_query("SET NAMES utf8");
		  	$sql= "insert into master values('".$id."','".$rec_due_amt."')";
		if(mysqli_query($mysqli, $sql))
		{
		    	//	$query = mysql_query($sql);

			echo "<script>alert('नवीन माहिती यशस्वी जतन केली ...!');</script>";
		}
		
	 else {
			echo "<script>alert('चुकीची माहिती .....!');</script>";
			}
			
	echo "<a href=\"javascript:history.go(-1)\">GO BACK</a>";


?>