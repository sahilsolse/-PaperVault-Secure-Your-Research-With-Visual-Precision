<?php include('server.php') ?>
<!DOCTYPE html>
<html>

<head>
	<title>Login</title>
	<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css" rel="stylesheet"
		integrity="sha384-GJzZqFGwb1QTTN6wy59ffF1BuGJpLSa9DkKMp0DgiMDm4iYMj70gZWKYbI706tWS" crossorigin="anonymous">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" type="text/css" href="style.css">
	<style>
		td:hover {
			opacity: 0.8;
			transition: opacity 0.3s ease-in-out;
			cursor: pointer;
		}

		.image-container img {
			width: 100%;
			cursor: pointer;
		}

		td img {
			width: 100%;
			height: auto;
			padding: 10px;
		}
	</style>
</head>

<body class="container">
	<div class="header" style="  background-color: #08ca52;">
		<h2>Login</h2>
	</div>
	<form method="post" action="login.php">
		<?php if (isset($_SESSION['msg'])): ?>
			<div class="error success">
				<h3>
					<?php
					echo $_SESSION['msg'];
					unset($_SESSION['msg']);
					?>
				</h3>
			</div>
		<?php endif ?>
		<?php include('errors.php'); ?>
		<div>
			<label>Username</label>
			<input type="text" class="form-control" name="username">
		</div>
		<div style="margin-top: 30px;">
			<label>Password</label>
			<input type="password" class="form-control" name="password">
		</div>
		<div>
			<div style="display: flex; justify-content: space-between; align-items: center; margin: 0 50px">
				<h2 style="margin-top: 30px">Please select the pictures.
					<span style="color: red" id="count">0</span>
				</h2>
				<a href="login.php" class="btn btn-warning">Reset</a>
			</div>
			<div class="row" style="margin: 30px auto; width: 50%;">
				<input type="hidden" name="selected" id="selected">
				<table border="1" style="width: 100%">
					<tr>
						<td><img src="images/image1.png" onclick="selectImage(1)" alt="Img 1"></td>
						<td><img src="images/image2.png" onclick="selectImage(2)" alt="Img 2"></td>
						<td><img src="images/image3.png" onclick="selectImage(3)" alt="Img 3"></td>
					</tr>
					<tr>
						<td><img src="images/image4.png" onclick="selectImage(4)" alt="Img 4"></td>
						<td><img src="images/image5.png" onclick="selectImage(5)" alt="Img 5"></td>
						<td><img src="images/image6.png" onclick="selectImage(6)" alt="Img 6"></td>
					</tr>
					<tr>
						<td><img src="images/image7.png" onclick="selectImage(7)" alt="Img 7"></td>
						<td><img src="images/image8.png" onclick="selectImage(8)" alt="Img 8"></td>
						<td><img src="images/image9.png" onclick="selectImage(9)" alt="Img 9"></td>
					</tr>
				</table>
			</div>
			<div style="margin-top: 30px;">
				<button type="submit" class="btn" name="login_user">Login</button>
			</div>
		</div>
		<p style="margin-top: 20px;">
			Create an account <a href="register.php">Sign up</a>
		</p>
		<p style="margin-top: 20px;">
			<a href="password_reset/forgot_password.php">Forgot password</a>
		</p>
	</form>
</body>
<script>
	let selectedImages = [];
	let count = 0;
	function selectImage(num) {
		count++;
		document.getElementById('count').innerHTML = count;
		if (!selectedImages.includes(num)) {
			selectedImages.push(num);
			document.getElementById('selected').value = selectedImages.join(',');
		}
	}
</script>

</html>