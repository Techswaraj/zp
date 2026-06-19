<?php	


 function String2Hex($string){
    $hex='';
   
    for ($i=0; $i < strlen($string); $i++){
        $hex .= dechex(ord($string[$i]));
    }
    return $hex;
}
 function adddelim($string){
    $hex='';
      
    for ($i=0; $i < strlen($string); $i++){
    	if($i%2==0)
    		$hex .="00".$string[$i];
    	else
            $hex .= $string[$i];
    }
    return $hex;
}
	
include_once("config.php");	
$result=mysql_query("SET NAMES utf8");
$query=mysql_query("SET NAMES utf8");
if(isset($_POST["userId"]) && strlen($_POST["userId"])>0)
{
$userId = $_POST['userId'];
$userName = $_POST['userName'];
$dob0 = $_POST["dob"];
$dob = date("d-m-Y",strtotime("$dob0"));
$doj0 = $_POST["doj"];
$doj = date("d-m-Y",strtotime("$doj0"));
$address = $_POST['address'];
$userMobile = $_POST['userMobile'];
$un = $_POST['un'];
$pass = $_POST['pass'];
$occupation = $_POST['occupation'];
$salary = $_POST['salary'];
//$profilepic = $_POST['profilepic'];
$witness1 = $_POST['witness1'];
$witness2 = $_POST['witness2'];
$dorraw = $_POST['dob'];
$dor = substr($dorraw, -4)+58; 

	$userType = 3;
	$result = mysql_query("SELECT * FROM members where userId = '".$userId."'");
        $count=mysql_num_rows($result);
        


    $files = array();

    //$uploaddir = './p/';
   // foreach($_FILES as $file)
   // {
        if (isset($_POST['upload'])) {

	$filename = $_FILES["profilepic"]["name"];
	$tempname = $_FILES["profilepic"]["tmp_name"];
	$folder = "p/";
	// Now let's move the uploaded image into the folder: image
	if (move_uploaded_file($tempname, $folder)) {
		echo "<h3> Image uploaded successfully!</h3>";
	} else {
		echo "<h3> Failed to upload image!</h3>";
	}
//$profilepic="./p/".$userId.".jpg";
			if($count>=1)
			{      
				$row=mysql_fetch_array($result); 
				$query="update members set userName='".$userName."',userMobile='".$userMobile."',address='".$address."',doj='".$doj."',dob='".$dob."',un='".$un."',pass='".$pass."',occupation='".$occupation."',dor='".$dor."',salary='".$salary."',profilepic='".$profilepic."',witness1='".$witness1."',witness2='".$witness2."' where userId='".$userId."'";
					$stmt = mysql_query($query);
             
			}
			else
			{
	$query = "INSERT INTO members(userId,userName,userMobile,address,doj,dob,un,pass,occupation,dor,salary,profilepic,witness1,witness2,userType) VALUES('".$userId."','".$userName."','".$userMobile."','".$address."','".$doj."','".$dob."','".$un."','".$pass."','".$occupation."','".$dor."','".$salary."','".$filename."','".$witness1."','".$witness2."','".$userType."')";
	$stmt = mysql_query($query);
	
}

echo '<script type="text/javascript">

            window.onload = function () { alert("Submitted Successfully"); 
                window.location.replace("https://www.nagarzpsociety.org/");

            }

</script>';


		}
}// for file upload move}

 // } for each
//	}
elseif(isset($_POST["recordToView"]) && strlen($_POST["recordToView"])>0)
{
$recordToView = $_POST["recordToView"];
$query = "SELECT `userId`, `userName`, `userMobile`, `address`, `doj`, `dob`, `un`, `pass`, `occupation`,  `salary`, `witness1`, `profilepic`, `witness2`, `userType`,  `dor` FROM members WHERE userId = '".$recordToView."' LIMIT 1";
$result=mysql_query($query);
	//$result = $conn->query($query);
	//$result->data_seek(0);
	while($rowItem = mysql_fetch_array($result)){
		$userId = $recordToView;
		$userName = $rowItem["userName"];
		$userMobile = $rowItem["userMobile"];
		$address = $rowItem["address"];
		$doj = $rowItem["doj"];
		$dob = $rowItem["dob"];
		$un = $rowItem["un"];
		$pass = $rowItem["pass"];
		$occupation = $rowItem["occupation"];
		$dor = $rowItem["dor"];
		$salary = $rowItem["salary"];
		$profilepic = $rowItem["profilepic"];
		$witness1 = $rowItem["witness1"];
		$witness2 = $rowItem["witness2"]; 
		}
		echo $userId;
		echo '`'.$userName;
		echo '`'.$userMobile;
		echo '`'.$address;
		echo '`'.$doj;
		echo '`'.$dob;
		echo '`'.$un;
		echo '`'.$pass;
		echo '`'.$occupation;
		echo '`'.$dor;
		echo '`'.$salary;
		echo '`'.$profilepic;
		echo '`'.$witness1;
		echo '`'.$witness2;
	
		
}
else
{
echo "Invalid Operation";
}
	//--------------------------

?>