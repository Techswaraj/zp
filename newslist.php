<?php
    require('config.php');
    $query=mysql_query("SET NAMES utf8");
$sql=mysql_query("SET NAMES utf8");
    $sql = "select * from news where flag=1";
    $qry = mysql_query($sql);
    echo "<option value=''>---निवडा---</option>";
    while ($row = mysql_fetch_array($qry)) 
    {
     	echo "<option value='".$row['newsid']."'>".$row['title']."</option>";
    } 





?>