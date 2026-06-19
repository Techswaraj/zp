<?php
   require('config.php');

    if (!isset($_POST['action']))
         {
            $result=mysql_query("SET NAMES utf8");
            $sqlSelect = "select * from bank_dtls where userId='".$_SESSION['uid']."' and flag=0";      
          $result=mysql_query($sqlSelect);
          $d="1";   
          if($result>0)
          {                         
             while($rowCat =mysql_fetch_array($result))
             {
                $id=$rowCat["bank_id"]; 
                echo '<tr id="'.$id.'">                                              
                <td>'.$d.'</td>
                <td>'.$rowCat["bank_name"].'</td>
             
                <td>'.$rowCat["branch"].'</td>
                <td>'.$rowCat["ifsc"].'</td>
                <td>'.$rowCat["acno"].'</td>
                <td>'.$rowCat["address"].'</td> 
                <td><button class="btn btn-success edit" data-id="'.$id.'"  onclick="showbank(this);" style="width:100px;">निवडा</button></td>                     
                </tr>';
                $d++;
              }
           } 
         }


   
   if(isset($_POST['action']) && ($_POST['action']) == "save")
   {
         $sql=mysql_query("SET NAMES utf8");
   	   $bname = $_POST['bname'];
   	   $branch = $_POST['branch'];
   	   $ifsc = $_POST['ifsc'];
   	   $acno = $_POST['acno'];
   	   $add = $_POST['add'];      
   	    $sql="select max(bank_id) as id from bank_dtls";
   	    $query=mysql_query($sql);
   	    $id="";
   	    if($query == "")
   	    {
           $id=1;
   	    }
   	    else
   	    {
   	    	$res=mysql_fetch_array($query);
   	    	$id=$res['id'];
   	    	$id=$id+1;
   	    }
   	    
          $sql="insert into bank_dtls values('".$id."','".$_SESSION['uid']."','".$bname."','".$branch."','".$ifsc."','".$acno."','".$add."','0')";
          $query=mysql_query($sql);
          if($query > 0)
          {
             echo "बँकेची माहिती जतन केली आहे .";
          }          
   }

   if(isset($_POST['action']) && ($_POST['action']) == "update")
   {
         $sql=mysql_query("SET NAMES utf8");
         $bid = $_POST['bid'];
         $bname = $_POST['bname'];
         $branch = $_POST['branch'];
         $ifsc = $_POST['ifsc'];
         $acno = $_POST['acno'];
         $add = $_POST['add'];               
          
          $sql="update bank_dtls set bank_name='".$bname."',branch='".$branch."',ifsc='".$ifsc."',acno='".$acno."',address='".$add."' where bank_id='".$bid."'";
          $query=mysql_query($sql);
          if($query > 0)
          {
             echo "बँकेच्या माहितीत बदल केला आहे .";
          }          
   }

  if(isset($_POST['action']) && ($_POST['action']) == "delete")
   {
         $sql=mysql_query("SET NAMES utf8");
         $bid = $_POST['bid'];                               
          $sql="update bank_dtls set flag='1' where bank_id='".$bid."'";
          $query=mysql_query($sql);
          if($query > 0)
          {
             echo "बँकेची माहिती काढून टाकली आहे .";
          }          
   }



?>
