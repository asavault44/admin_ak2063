<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<!-- Meta, title, CSS, favicons, etc. -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title> AKADEMIYA2063: The Expertise We Need. The Africa We Want.  </title>
	<!-- Bootstrap -->
	<link href="<?php echo base_url(); ?>assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
	<!-- Font Awesome -->
	<link href="<?php echo base_url(); ?>assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
	<!-- NProgress -->
	<link href="<?php echo base_url(); ?>assets/vendors/nprogress/nprogress.css" rel="stylesheet">
	<!-- Animate.css -->
	<link href="<?php echo base_url(); ?>assets/vendors/animate.css/animate.min.css" rel="stylesheet">

	<!-- Custom Theme Style -->
	<link href="<?php echo base_url(); ?>assets/build/css/custom.min.css" rel="stylesheet">
	<style>
	#motto{
		margin-bottom:50px;
		margin-top:10px;
	}
	.login_content h1, #motto, #copyright{
		color:#e3f2fd;
	}
	</style>
</head>
<body class="login" style="">
	<div>
		<a class="hiddenanchor" id="signup"></a>
		<a class="hiddenanchor" id="signin"></a>

		<div class="login_wrapper" style="margin-top: -1% !important;">
			<div class="animate form login_form">
				<section class="login_content">
					<img src="../assets/images/logo.png"/>
					<div id="motto">The Expertise We Need. The Africa We Want.</div>
					<form action="<?php echo base_url(); ?>auth/login" method="POST">
						<h1>Sign in to start your session</h1>
						<div>
							<input type="text" name="identity" class="form-control" placeholder="Username" required="" />
						</div>
						<div>
							<input type="password" name="password" class="form-control" placeholder="Password" required="" />
						</div>
						<div class="form-group">
            <button type="submit" name="send" class="btn btn-primary btn-block btn-lg submit" tabindex="4" style="background: #d9dbdc;color: #288bcb;border: #24709e;font-size: 23px;font-weight: bold;">Log In &nbsp; <i class="fa fa-play-circle"></i></button>
						<!-- <input type="submit" name="s" class="form-control" placeholder="Password" required="" /> -->

						</div>
						<div class="clearfix"></div>

						<div class="separator">
							<div class="clearfix"></div>
							<br />
							<div>
								<p id="copyright">© AKADEMIYA2063&nbsp;<?php echo date("Y"); ?></p>
							</div>
						</div>
					</form>
				</section>
			</div>

		</div>
	</div>
</body>

</body>
</html>
