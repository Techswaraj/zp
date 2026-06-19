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

	$userType = 0;
	$result = mysql_query("SELECT * FROM members where userId = '".$userId."'");
        $count=mysql_num_rows($result);


    $files = array();

    //$uploaddir = './p/';
    //foreach($_FILES as $file)
    //{
        //if(move_uploaded_file($file['tmp_name'], $uploaddir .basename($file['name'])))
         //{  $files[] = $uploaddir .$file['name'];
$profilepic="p/".$userId.".jpg";
			if($count>=1)
			{      
				$row=mysql_fetch_array($result); 
				$query="update members set userName='".$userName."',userMobile='".$userMobile."',address='".$address."',doj='".$doj."',dob='".$dob."',un='".$un."',pass='".$pass."',occupation='".$occupation."',dor='".$dor."',salary='".$salary."',profilepic='".$profilepic."',witness1='".$witness1."',witness2='".$witness2."',userType=0 where userId='".$userId."'";
					$stmt = mysql_query($query);
                               $msg2="जि. प. सोसायटीच्या वेबसाईटवर आपले अकांउट तयार झाले आसून त्यावरील तुमचे युजरनेम: $un पासवर्ड: $pass हा आहे. लॉगीन करण्यासाठी www.nagarzpsociety.org या संकेतस्थळावर जा. धन्यवाद.";
//$msg2=urlencode($msg2);	
                              // $template_id="15071617095523";
                              $template_id="191608";
							  // $username="APIqpGzb4ru123803";
                              // $password ="1MwbLHcn";
                               $sender="ZPSOCE";
                               
// $url="http://login.bulksmsgateway.in/unicodesmsapi.php?username=zpsocnagar&password=Shri@9876&mobilenumber=$userMobile&senderid=ZPSCSL&message=".$msg2."&fl=0&dc=8&type=3"; 
//$url="http://api.bulksmsgateway.in/unicodesmsapi.php?username=".urlencode($username)."&password=".urlencode($password)."&mobilenumber=".urlencode($userMobile)."&senderid=".urlencode($sender)."&message=".urlencode($msg2)."&type=".urlencode('3')."&template_id=".urlencode($template_id);
$url = "https://www.bulksmsplans.com/api/send_sms"
     . "?api_id=APIqpGzb4ru123803"
     . "&api_password=1MwbLHcn"
     . "&sms_type=Transactional"
     . "&sms_encoding=unicode"
     . "&sender="      . urlencode($sender)
     . "&number="      . urlencode($userMobile)
     . "&message="     . urlencode($msg2)
     . "&template_id=" . urlencode($template_id);
 $curl = curl_init();
				  curl_setopt_array($curl, array(
				  CURLOPT_RETURNTRANSFER => 1,
				  CURLOPT_URL => $url,
	              )); 

	          $resp = curl_exec($curl);
				  curl_close($curl);
	
				if(!$stmt){
					echo '0';
					}else{
					echo '1';
					}
			}
			else
			{
	$query = "INSERT INTO members(userId,userName,userMobile,address,doj,dob,un,pass,occupation,dor,salary,profilepic,witness1,witness2,userType) VALUES('".$userId."','".$userName."','".$userMobile."','".$address."','".$doj."','".$dob."','".$un."','".$pass."','".$occupation."','".$dor."','".$salary."','".$profilepic."','".$witness1."','".$witness2."','".$userType."')";
	$stmt = mysql_query($query);
	
	if(!$stmt){
		echo '0';
		}else{
                               $template_id="191608";
							  // $username="zpsocnagar";
                              // $password ="Shri@9876";
                               $sender="ZPSOCE";
$msg1="जि. प. सोसायटीच्या वेबसाईटवर आपले अकांउट तयार झाले आसून त्यावरील तुमचे युजरनेम:  “.$un.” पासवर्ड:  “.$pass.” हा आहे. लॉगीन करण्यासाठी www.nagarzpsociety.org या संकेतस्थळावर जा. धन्यवाद.";
//$msg1="प्रिय सभासद, हा संदेश आपणास अ.नगर जि.प.सर्व्हन्ट्स को.ऑप क्रेडीट सोसायटी लि.,अहमदनगर कडून पाठवण्यात येत आहे. सोसायटीच्या वेबसाईटवर आपले अकांउट  तयार झाले आसून त्यावरील तुमचे युजरनेम:  $un पासवर्ड: $pass  हा आहे . लॉगीन करण्यासाठी www.nagarzpsociety.org या संकेतस्थळावर जा .धन्यवाद...!";											    	
	//$msg1=urlencode($msg1);													          
 	// $url="http://login.bulksmsgateway.in/unicodesmsapi.php?username=zpsocnagar&password=Shri@9876&mobilenumber=$userMobile&senderid=ZPSCSL&message=".$msg1."&fl=0&dc=8&type=3";	

$url = "https://www.bulksmsplans.com/api/send_sms"
     . "?api_id=APIqpGzb4ru123803"
     . "&api_password=1MwbLHcn"
     . "&sms_type=Transactional"
     . "&sms_encoding=unicode"
     . "&sender="      . urlencode($sender)
     . "&number="      . urlencode($userMobile)
     . "&message="     . urlencode($msg1)
     . "&template_id=" . urlencode($template_id);
                  $curl = curl_init();
				  curl_setopt_array($curl, array(
				  CURLOPT_RETURNTRANSFER => 1,
				  CURLOPT_URL => $url,
	              )); 

	             $resp = curl_exec($curl);
				  curl_close($curl);
		echo '1';
		}
}// for file upload move}

 // } for each
}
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