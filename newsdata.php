<?php
   require('config.php');
    if(!isset($_POST['action']))
    {
    	$query=mysql_query("SET NAMES utf8");
$sql=mysql_query("SET NAMES utf8");
    	$sql = "SELECT * from news WHERE flag=1";
    	$qry = mysql_query($sql);
    	$i =1;  
    	while ($row = mysql_fetch_array($qry))
    	 { 	
    	 	$td = "";
    	 	$id = $row['newsid'];
    		$td.='<tr>';
    		$td.='<td>'.$i.'</td>';	 
    	    $td.='<td>'.$row["title"].'</td>';	
    	    $td.='<td>'.$row["desc1"].'</td>';	
    	    $td.='<td>'.$row["ndate"].'</td>';	
    	    $td.='<td><button class="btn btn-success edit" data-id="'.$id.'" style="width:100px;">Select</button></td>';		  
    		$td.='</tr>';
    		      $i++;
    		      echo $td;
    	 }
    }
   



?>
<script type="text/javascript">
    $('.edit').on('click',function(){
          var id = $(this).data('id');
          //console.log(id);
          $.post('fetchnews.php',{action:"fetch",id:id},function(res){
              /*  console.log(res);*/
                var data = JSON.parse(res);
                 $('#news_id').val(data.newsid);
                $('#newsname').val(data.title1);
		        $('#newsdetails').val(data.desc1);	
		        $('#ndate').val(data.ndate);
          });
    });
</script>
