<?php
ob_start();
/*
if(isset($_POST['username']) && strlen($_POST['username'])>0)
{
	$un = $_POST['username'];
	if($un == "admin"){
	//header('location: index.php');
	}else{
	header('location: account.php');
	}
}
*/
$no_visible_elements=true;
require_once('header.php'); ?>

			<div class="row-fluid">
				<div class="span12 center login-header" >
					<h2>Welcome to Society Backend</h2>
					 <div class="logo">
            <a href="/index.html"><img src="/img/logo1.png" alt="nagarzp" height=150></a></img>
          </div>    
				</div><!--/span-->
			</div><!--/row-->
			  <div class="f-hr"></div>
			<div class="row-fluid" style="margin-top:70px;">
				<div class="well span5 center login-box" style="background:#b4312c;">
					<div class="alert alert-info" id='status'>
						Please login with your Username and Password.
					</div>
					<form class="form-horizontal"  method="post">
						<fieldset>
							<div class="input-prepend" title="Username" data-rel="tooltip">
								<span class="add-on"><i class="icon-user"></i></span><input autofocus class="input-large span10" name="username" id="username" type="text" value="" style="padding:2px;"/>
							</div>
							<div class="clearfix"></div>

							<div class="input-prepend" title="Password" data-rel="tooltip">
								<span class="add-on"><i class="icon-lock"></i></span><input class="input-large span10" name="password" id="password" type="password" value="" style="padding:2px;"/>
							</div>
							<div class="clearfix"></div>

							<div class="input-prepend">
							<label class="remember" for="remember"><input type="checkbox" id="remember" />Remember me</label>
							</div>
							<div class="clearfix"></div>

							<p class="center span5">
							<button type="button" id="log_in" class="btn btn-primary">Login</button>
							</p>
						</fieldset>
					</form>
				</div><!--/span-->
			</div><!--/row-->
<?php include('footer.php'); ob_end_flush();?>
