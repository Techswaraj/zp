<?php
  require('config.php');

  if(isset($_POST['action']) && ($_POST['action']) == "fetch")
      {
          $id=$_POST['id'];
          $data=array();
          $sql="select * from bank_dtls where bank_id='".$id."'";
          $query=mysql_query($sql);
          while ($row = mysql_fetch_assoc($query)) 
            {
               $data['bank_id']=$row['bank_id'];
               $data['bank_name']=$row['bank_name'];
               $data['branch']=$row['branch'];
               $data['ifsc']=$row['ifsc'];
               $data['acno']=$row['acno'];
               $data['address']=$row['address'];
            }  
          $data1 =  json_encode($data);
            echo $data1;
      }


?>