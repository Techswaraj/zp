<?php
include_once("config.php");

if(isset($_POST['action']) && $_POST['action'] == 'OK') 
   {
      $sqlSelect=mysql_query("SET NAMES utf8");
      $sql="select count(userId) from members where userType=0";
      $Qry=mysql_query($sql);
      $tot="";
      $data=array();
         while ($row=mysql_fetch_array($Qry))
          {
         	$tot=$row['count(userId)'];
          }
    	$res=$tot/3;
        $thakbakidar=$tot-$res;
        $bakidar=round($thakbakidar);
        $nill=$tot-$thakbakidar;
        $data['total']=$tot;        
        $data['thakbakidar']=$bakidar;
        $data['nill']=$nill;

      $sql="select sum(sk_1) from account_dtls";
      $Qry=mysql_query($sql);      
         while ($row=mysql_fetch_array($Qry))
          {
         	$karj=$row['sum(sk_1)'];
          } 

       $data['karj']=$karj;   



       $data=json_encode($data);
       echo $data;

   }

/*if(isset($_POST['action']) && $_POST['action'] == 'Show') 
   {
      $sql="select * from information";
      $Qry=mysql_query($sql);
      $tot="";
      $data=array();
         while ($row=mysql_fetch_array($Qry))
          {
         	$data['shares']=$row['tot_sh'];        
        	$data['masik']=$row['tot_mv'];
        	$data['kayamnidhi']=$row['tot_kn'];
        	$data['sarwkarj']=$row['tot_sk'];        
        	$data['tatdikarj']=$row['tot_tk'];
        	$data['shaishnik']=$row['tot_shk'];
          }
    	
        

       $data=json_encode($data);
       echo $data;
*/
  // }




?>