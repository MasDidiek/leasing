<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Responsive Admin &amp; Dashboard Template based on Bootstrap 5">
	<meta name="author" content="AdminKit">
	<meta name="keywords" content="a">

	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link rel="shortcut icon" href="img/icons/icon-48x48.png" />

	<title>Login Page</title>
	<link href="<?php echo base_url();?>assets/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo base_url();?>assets/css/remixicon/remixicon.css" />
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        .error-message{
            background-color: #fdfafa;
            color: #da4141;
            padding: 10px;
            margin-bottom: 10px;
            text-align: center;
            border: 1px solid #fae7e7;
        }
    </style>
</head>

<body>


<div class="kotak_login">



		<center>
			<div class="logo">
				<img src="<?php echo base_url();?>assets/images/logo.png" alt="">
			</div>
			<h3>LOGIN ADMIN</h3>
		</center>	
		<?php
	$error = $this->session->flashdata('error');

	if($error!= ''){
		echo '<div class="error-login">'.$error.'</div>';
	}
?>
 
		<form action="<?php echo base_url();?>auth/login" method="post" name="form-login" >
			<label>Username</label>
			<input type="text" name="username" class="form_login  <?= form_error('username') ? 'is-invalid' : '' ?>" value="<?php echo set_value('username'); ?>" placeholder="Username atau email ..">
			<span class="invalid-feedback"><?php echo form_error('username'); ?> </span>

			
			<div class="mt-2">
				<label>Password</label>
				<input type="password" name="password" class="form_login  <?= form_error('password') ? 'is-invalid' : '' ?>" placeholder="Password ..">
				<span class="invalid-feedback"> <?php echo form_error('password'); ?></span>
			</div>
			
			<br>
			<input type="submit" class="tombol_login" value="LOGIN">
 
			<br/>
			<br/>
			<center>
				<a class="link" href="https://www.malasngoding.com">kembali</a>
			</center>
		</form>
		
	</div>

</body>

</html>