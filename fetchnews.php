<?php
   require('config.php');
     if(isset($_POST['action']) && ($_POST['action']) == "fetch")
   	 {
      $sql=mysql_query("SET NAMES utf8");
   	 	$id = $_POST['id'];
   	 	$sql = "SELECT * FROM news WHERE newsid=".$id;
   	 	$qry =  mysql_query($sql);
   	 	$data = array();
   	 	while($row = mysql_fetch_array($qry))
   	 		 {
   	 		 	$data['newsid'] = $row['newsid'];
   	 		 	$data['title1'] = $row['title'];
   	 		 	$data['desc1'] = $row['desc1'];
   	 		 	$data['ndate'] = $row['ndate'];
   	 		 }
   	 		$data1 = json_encode($data);
   	 		 echo $data1;
   	 }
   
      if(isset($_POST['action']) && ($_POST['action']) == "update")
	    {
        $sql=mysql_query("SET NAMES utf8");
	    	$id = $_POST['id'];
	    	$title = $_POST['title'];
	    	$details = $_POST['details'];
	    	$ndate = $_POST['ndate'];
	    	$sql = "UPDATE news set title='".$title."',desc1='".$details."',ndate='".$ndate."' WHERE newsid=".$id;
	    	$qry = mysql_query($sql);
	    	if($qry > 0)
	    		 {
	    		 	echo "बातमीमध्ये बदल केला आहे .";
	    		 }

	    }

	    if(isset($_POST['action']) && ($_POST['action']) == "delete")
	    {
	    	$id = $_POST['id'];
	    	$sql=mysql_query("SET NAMES utf8");
	    	$sql = "UPDATE news set flag=0 WHERE newsid=".$id;
	    	$qry = mysql_query($sql);
	    	if($qry > 0)
	    		 {
	    		 	echo "बातमी काढुन टाकली आहे .";
	    		 }

	    }
    
     if(isset($_POST['action']) && ($_POST['action']) == "save")
    {
    	$sql=mysql_query("SET NAMES utf8");
     	$title = $_POST['title'];
    	$details = $_POST['details'];
    	$ndate = $_POST['ndate'];
    	$sql = "select max(newsid) as id from news";
    	$query = mysql_query($sql);
    	$id="";
    	if($query == "")
    	{
			$id=1;
    	}
    	else
    	{
    		$res = mysql_fetch_array($query);
    		$id = $res['id'];
    		$id = $id+1;
    	}

    	$sql = "insert into news values('".$id."','".$title."','".$details."','".$ndate."','1')";
    	$qry = mysql_query($sql);
    	if($qry > 0)
    	{
    		 echo "बातमी जतन केली आहे.";
    	}
    }

    if(isset($_POST['action']) && ($_POST['action']) == "imgfetch")
     {   
      $sql=mysql_query("SET NAMES utf8"); 
      $sql = "SELECT * FROM newsimg,news WHERE news.newsid=newsimg.newsid  AND newsimg.imgid=". $_POST['id'];
      $qry =  mysql_query($sql);
      $data = array();
      while($row = mysql_fetch_array($qry))
         {
          $data['imgid'] = $row['imgid'];
          $data['title1'] = $row['title'];
          $data['imgtitle'] = $row['imgtitle'];
          $data['imgpath'] = $row['imgpath'];
         }
        $data1 = json_encode($data);
         echo $data1;
     }

     if(isset($_POST['action']) && ($_POST['action']) == "imgdelete")
      {
        $id = $_POST['id'];
        $sql=mysql_query("SET NAMES utf8");
        $sql = "UPDATE newsimg set flag=0 WHERE imgid=".$id;
        $qry = mysql_query($sql);
        if($qry > 0)
           {
            echo "बातमीचा फोटो काढुन टाकला आहे .";
           }

      }

?>