<?php
   require('config.php');
    if(!isset($_POST['action']))
    {
    	$result=mysql_query("SET NAMES utf8");
    	$sql = "SELECT newsimg.imgid,news.title,newsimg.imgtitle,newsimg.imgpath from news,newsimg WHERE news.newsid=newsimg.newsid AND newsimg.flag=1";
    	$qry = mysql_query($sql);
    	$i =1;  
    	if($qry > 0)
      {
          while ($row = mysql_fetch_array($qry))
         {  
          $td = "";
          $id = $row['imgid'];
          $td.='<tr>';
          $td.='<td>'.$i.'</td>';  
            $td.='<td>'.$row["title"].'</td>';  
            $td.='<td>'.$row["imgtitle"].'</td>'; 
            $td.='<td>'.$row["imgpath"].'</td>';  
            $td.='<td><button class="btn btn-success imgedit" data-id="'.$id.'" style="width:100px;">Select</button></td>';      
          $td.='</tr>';
                $i++;
                echo $td;
         }
      }
    }

?>
<script type="text/javascript">
    $('.imgedit').on('click',function(){
          var id = $(this).data('id');
          //console.log(id);
          $.post('fetchnews.php',{action:"imgfetch",id:id},function(res){
                //console.log(res);
                var data = JSON.parse(res);
                 $('#nimg_id').val(data.imgid);
                 $('#newstitle').val(data.title1);
		             $('#imgname').val(data.imgtitle);	
		             $('#uniform-filename').val(data.imgpath);
          });
    });
</script>
