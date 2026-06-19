<?php include('header.php');
  require('config.php');
 ?>
 <?php


if (!empty($_FILES)) {
	$tempFile = $_FILES['fileInput']['tmp_name'];
	$desc=$_POST['filedesc'];
	//$targetPath = $_SERVER['DOCUMENT_ROOT'] . $targetFolder;
$sep="../";
$main='demonstration';

    $targetFolder =$sep.''.$main; // Relative to the root
	$targetFile = $targetFolder. '/' . $_FILES['fileInput']['name'];
	$main.='/' . $_FILES['fileInput']['name'];
	// Validate the file type
	$fileTypes = array('jpg','jpeg','gif','png'); // File extensions
	$fileParts = pathinfo($_FILES['fileInput']['name']);
	if(isset($_POST['sendfile']))
	{
	if (in_array($fileParts['extension'],$fileTypes)) {
		move_uploaded_file($tempFile,$targetFile);
		$path=$targetFile;
		
		$sql= "select max(imgid) as imgid from gallery";
		$query = mysql_query($sql);
		$id=0;
		if($query=="")
		 $id=1;
		 else
		 { $res=mysql_fetch_array($query);
		   $id=$res['imgid'];
		   $id=$id+1;
		  }
		   $query=mysql_query("SET NAMES utf8");
		  	$sql= "insert into gallery values('".$id."','".$path."','".$desc."')";
		$query = mysql_query($sql);
		if($query>0)
		{
			echo "<script>alert('नवीन फोटो जतन केला....!');</script>";
		}
		
	} else {
		echo 'चुकीची माहिती......!';
	}
	}
		if(isset($_POST['changefile']))
	{
	if (in_array($fileParts['extension'],$fileTypes)) {
		move_uploaded_file($tempFile,$targetFile);
		$path=$targetFile;
		
		$id=$_POST['imgid'];
		  $query=mysql_query("SET NAMES utf8");
		  	$sql= "update gallery set desc='".$descr."',path='".$path."' where imgid='".$id."'";
		$query = mysql_query($sql);
		if($query>0)
		{
			echo "<script>alert('माहिती मध्ये बदल केला...!');</script>";
		}
		else
		{
			echo "<script>alert('चुकीची माहिती .....!');</script>";
		}
		
		} else {
			$id=$_POST['imgid'];
		  $query=mysql_query("SET NAMES utf8");
		  	$sql= "update gallery set descr='".$desc."' where imgid='".$id."'";
		$query = mysql_query($sql);
		if($query>0)
		{
			echo "<script>alert('माहिती मध्ये बदल केला...!');</script>";
		}
		else
		{
			echo "<script>alert('चुकीची माहिती .....!.');</script>";
		}
			}
	
		}
		if(isset($_POST['deletefile']))
	{
	
		
		
		$id=$_POST['imgid'];
		  $query=mysql_query("SET NAMES utf8");
		  $sql= "delete from  gallery where imgid='".$id."'";
		$query = mysql_query($sql);
		if($query>0)
		{
			echo "<script>alert('माहिती काढून टाकली ...!');</script>";
		}
		
		 else {
			echo "<script>alert('चुकीची माहिती .....!.');</script>";
			}
	
		}
	
}
?>

			<div>
				<ul class="breadcrumb">
					<li>
						<a href="#">सोसायटी </a> <span class="divider">/</span>
					</li>
					<li>
						<a href="#">फोटो दालन </a>
					</li>
				</ul>
			</div>

			<div class="row-fluid sortable">
				<div class="box span12">
					<div class="box-header well" data-original-title>
						<h2><i class="icon-picture"></i> फोटो दालन </h2>
						<div class="box-icon">
							<a href="#" class="btn btn-setting btn-round"><i class="icon-cog"></i></a>
							<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>
							<a href="#" class="btn btn-close btn-round"><i class="icon-remove"></i></a>
						</div>
					</div>
					<div class="box-content">
						<p class="center">
							<button id="toggle-fullscreen" class="btn btn-large btn-primary visible-desktop" data-toggle="button">Toggle Fullscreen</button>
						</p>
						<br/>
						<ul class="thumbnails gallery">
						
							<?php

							$result=mysql_query("SET NAMES utf8");
							$result = mysql_query("SELECT * FROM gallery");
							$count=mysql_num_rows($result);
							$i=1;
							while($row=mysql_fetch_array($result)) { 
							
							?>
							<li id="IMG-<?php echo $i ?>" class="thumbnail">
								<a style="background:url(<?php echo $row[1] ?>)" title="Image-<?php echo $i ?>" href="<?php echo $row[1	] ?>">
									<img class="grayscale" src="<?php echo $row[1] ?>" alt="Image <?php echo $i ?>">
								</a>
							</li>
							<?php 
							$i++;
							} ?>
						</ul>
						<div class="box-content">
						<form action="gallery.php" class="form-horizontal" method="post" enctype="multipart/form-data">
						  <fieldset>
							 

							<div class="control-group" style="clear:both">
							   <i class="icon-edit"></i> <a href="#" onclick="showkarmchari()"> बदल करा </a> <i class="icon-edit"></i> <a href="#" onclick="hidekarmchari()"> बंद करा </a><br>
							  <label class="control-label" for="selname" id="knamelable">नाव निवडा</label>
							  <div class="controls">
								<select id="selname" name="selname" onchange="loadimginfo(this)" >
								
									<?php

							$result=mysql_query("SET NAMES utf8");
							$result = mysql_query("SELECT * FROM gallery");
							$count=mysql_num_rows($result);
						
							echo "<option value=''>----- निवडा-----</option>";
							while($row=mysql_fetch_array($result)) { 
							echo "<option value='".$row['imgid']."'>".$row['descr']."</option>";
							}
							
							?>
								</select> 
							  </div><br>
							  <label class="control-label" for="fileInput">फोटो निवडा</label>
							  <div class="controls">
								<input class="input-file uniform_on" id="fileInput" name="fileInput" type="file">
								    <input type="hidden" name="imgid" id="imgid">
							  </div>
							  <br>
							  <label class="control-label" for="filedesc">माहिती</label>
							  <div class="controls">
								<input class="input-text uniform_on" id="filedesc" name="filedesc" type="text" style="height:8px;">
								 
							  </div>
							</div>          
							
							<div class="form-actions">
						 <button type="submit" class="btn btn-primary" name="sendfile" id="sendfile" > जतन करा </button>
							  <button type="submit" class="btn btn-success" name="changefile" id="changefile" > बदल करा </button>
							   <button type="submit" class="btn btn-danger" name="deletefile" id="deletefile" > काढून टाका </button>
							  <button type="reset" class="btn btn-info">पुसा </button>
							</div>
						  </fieldset>
						</form>   

					</div>
						
					</div>
				</div><!--/span-->
			
			</div><!--/row-->
    
<?php include('footer.php'); ?>
