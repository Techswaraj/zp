<?php
ob_start();
session_start();
  include_once("config.php"); 
 $row = 1;
$str="";
$querystr="";
$query=mysql_query("SET NAMES utf8");
$sql=mysql_query("SET NAMES utf8");
		
		
if((!empty($_FILES["fname"])) && ($_FILES['fname']['error'] == 0)) {
  //Check if the file is JPEG image and it's size is less than 350Kb
  $filename = basename($_FILES['fname']['name']);
  $ext = substr($filename, strrpos($filename, '.') + 1);
  if (($ext == "csv") || ($ext == "xls")||($ext == "xlsx")) {
    //Determine the path to which we want to save this file
      $newname = "upload/";
	  $newname=$newname.basename($_FILES['fname']['name']);
      //Check if the file with the same name is already exists on the server
      if (!file_exists($newname)) {
        //Attempt to move the uploaded file to it's new place
        if ((move_uploaded_file($_FILES['fname']['tmp_name'],$newname))) 
		{
		
		
          // echo "It's done! The file has been saved as: ".$newname;
        } else {
           //echo "Error: A problem occurred during file upload!";
        }
      } else {
        // echo "Error: File ".$_FILES["fname"]["name"]." already exists";
      }
  } else {
     //echo "Error: Only .csv  files accepted for upload";
  }
  
$fname=$newname;

if (($handle = fopen($fname, "r")) !== FALSE) {
    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        $num = count($data);
        //echo "<p> $num fields in line $row: <br /></p>\n";
        $row++; 
			if($row>3)
			{
						$str.="<tr>";
						//if($num==2)
						//$num=4;
			for ($c=0; $c < $num; $c++) {
					if($c==0)
					{				$sql   = "select id from account_dtls where date='".$data[$c+1]."' and userId='".$data[$c]."'";
							$query = mysql_query($sql);
							if($query!="")
							{ 			$row=mysql_fetch_array($query);
										if($row['id']>0){
										//$st="<td>".$data[0]."</td>";
										//$str=str_replace($st, "", $str);
									break;
								}
						else
						{ 				
							$str.="<td>".$data[$c]."</td>";
							$querystr=$querystr."'".$data[$c]."',";
				
						}}
					}
					else
					{ 			$str.="<td>".$data[$c]."</td>";
						$querystr=$querystr."'".$data[$c]."',";
					}
			}
			$sql   = "select max(id) as id from account_dtls";
			$query = mysql_query($sql);
		
			if($query=="")
			$id=1;
			else
			{ 		$res=mysql_fetch_array($query);
				$id=$res['id'];
				$id=$id+1;
			}
				$str.="</tr>";
		  $querystr="'".$id."',".$querystr;
			$querystr=substr_replace($querystr,"", -1);


		echo $str;
		$str="";
		$sql="insert into account_dtls values($querystr)";
			mysql_query($sql);
		$querystr="";
    }
	}
		fclose($handle);
 
	


} 
}else {
 echo "Error";
}
unlink($fname);
ob_end_flush();
?>
