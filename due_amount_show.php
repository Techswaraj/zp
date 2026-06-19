<?php 
  $servername = "localhost";
$username = "zpuser";
$password = "Nagarzp@1990";
$db = "zp2";
// Create connection
$mysqli = new mysqli("localhost", $username, $password, $db);
						$mysqli -> set_charset("utf8");

// Check connection
if (!$mysqli) {
die("Connection failed: " . mysqli_connect_error());
}
//echo "Connected successfully";

			     $query = "SELECT * FROM `master` ORDER BY `id` DESC LIMIT 1";
			    // echo "<b> <center>Database Output</center> </b> <br> <br>";

if ($result = $mysqli->query($query))
{
							while($row = $result->fetch_assoc()){
		$rec_due_amt = $row["rec_due_amt"];
	
        echo '<h4>एकूण जमा थकबाकी  :₹</h4>  '. $rec_due_amt.'<br />';
							}

}
			     ?>
			     