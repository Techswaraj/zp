<?php include('header.php'); ?>
<?php


if (!empty($_FILES)) {
	$tempFile = $_FILES['fileInput']['tmp_name'];
	//$targetPath = $_SERVER['DOCUMENT_ROOT'] . $targetFolder;
$sep="../";
$main='z.p.society';
$sabhasad=$_POST['sabhasad'];
$targetFolder =$sep.''.$main; // Relative to the root
	$targetFile = $targetFolder. '/' . $_FILES['fileInput']['name'];
	$main.='/' . $_FILES['fileInput']['name'];
	// Validate the file type
	$fileTypes = array('jpg','jpeg','gif','png'); // File extensions
	$fileParts = pathinfo($_FILES['fileInput']['name']);
	
	if (in_array($fileParts['extension'],$fileTypes)) {
		move_uploaded_file($tempFile,$targetFile);
		$path=$targetFile;
	} else {
		echo 'Invalid file type.';
	}
	
}
?>

			<div>
				<ul class="breadcrumb">
					<li>
						<a href="#">सोसायटी</a> <span class="divider">/</span>
					</li>
					<li>
						<a href="#">सभासदांचे फोटो </a>
					</li>
				</ul>
			</div>
			
			<div class="row-fluid sortable">
			
					<div class="box-header well" data-original-title>
						<h2><i class="icon-edit"></i> सभासदांचे फोटो </h2>
						<div class="box-icon">
							<a href="#" class="btn btn-setting btn-round"><i class="icon-cog"></i></a>
							<a href="#" class="btn btn-minimize btn-round"><i class="icon-chevron-up"></i></a>
							<a href="#" class="btn btn-close btn-round"><i class="icon-remove"></i></a>
						</div>
					</div>
					<div class="box-content">
						<form action="settings.php" class="form-horizontal" method="post" enctype="multipart/form-data">
						  <fieldset>
							  <img style="float:right;margin-right: 40%;" id='profpic' src='<?php echo $path;?>' height='100px' width='100px'>
							  <input type="hidden" class="input-medium" id="imgpath" value='<?php echo $main;?>'>
							  	  <input type="hidden" class="input-medium" id="sid" value='<?php echo $sabhasad;?>'>
							<div class="control-group" style="float:left">
								<label class="control-label" for="userName">सभासदाचे नाव</label>
								<div class="controls">
								<select id="sabhasad" name="sabhasad" onchange="loadPicture(this.value)">
								
								</select>

							

							  </div>
							<div class="control-group" style="float:left">
								<label class="control-label" for="userName">सभासदाचे खाते नं: </label>
								<div class="controls">
								
<input type='text' class="input-medium" id='userID' onchange='laodUser(this)'>
								</div>

							  </div>

							<div class="control-group" style="clear:both">
							  <label class="control-label" for="fileInput">फोटो निवडा</label>
							  <div class="controls">
								<input class="input-file uniform_on" id="fileInput" name="fileInput" type="file">
								   <button type="submit" class="btn btn-primary" id="sendfile" > पाठवा </button>
							  </div>
							 
							</div>          
							
							<div class="form-actions">
							  <button type="button" id="savefile" class="btn btn-primary">जतन करा </button>
							  <button type="reset" class="btn">पुसा </button>
							</div>
						  </fieldset>
						</form>   

					</div>
				</div><!--/span-->

			</div><!--/row-->


		
			
    
<?php include('footer.php'); ?>
