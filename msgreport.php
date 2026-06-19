<?php
require('config.php');

    if(!isset($_POST['action']))  
    {
    	  $sqlSelect=mysql_query("SET NAMES utf8");
    	  $sqlSelect = "SELECT DISTINCT (msg.msg_id),msg.msg,sent_to.sent_time,sent_to.sent_date from msg,sent_to WHERE msg.msg_id=sent_to.msg_id  AND sent_to.type=1 group by msg.msg_id ORDER BY msg.msg_id DESC";
		  $result=mysql_query($sqlSelect);
		  $i=1;
		  while($rowCat =mysql_fetch_array($result))
		  {
			  $id=$rowCat["msg_id"];	
			  echo '<tr id="sent">
			  <td>'.$i.'</td>
			  <td>'.$rowCat["msg"].'</td>
			  <td>'.$rowCat["sent_time"].'</td>
			  <td>'.$rowCat["sent_date"].'</td>
			  <td><button  class="btn btn-info" onclick="ViewReceiver('.$id.')">प्राप्तकर्ता यादी </button><button onclick="forward('.$id.')" class="btn btn-danger"> पुन्हा पाठवा </button></td>
								
			  </tr>';
			  $i++;
		  }

    }

/* View By Filteration */
  if(isset($_POST['action']) && ($_POST['action']=="filter"))  
    {
    	  $sqlSelect=mysql_query("SET NAMES utf8");	
    	  $type=$_POST['type'];  
    	  $sqlSelect = "SELECT Distinct msg.msg_id,msg.msg,sent_to.sent_time,sent_to.sent_date from msg,sent_to WHERE msg.msg_id=sent_to.msg_id  AND sent_to.type='".$type."' ORDER BY msg.msg_id DESC";
		  $result=mysql_query($sqlSelect);
		  $i=1;
		  while($rowCat =mysql_fetch_array($result))
		  {
			  $id=$rowCat["msg_id"];	
			  echo '<tr id="sent">
			  <td>'.$i.'</td>
			  <td>'.$rowCat["msg"].'</td>
			  <td>'.$rowCat["sent_time"].'</td>
			  <td>'.$rowCat["sent_date"].'</td>
			  <td><button  class="btn btn-info" onclick="ViewReceiver('.$id.')">प्राप्तकर्ता यादी </button><button onclick="forward('.$id.')" class="btn btn-danger"> पुन्हा पाठवा </button></td>
								
			  </tr>';
			  $i++;
		  }

    }




?>