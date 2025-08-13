<?php
session_start();
require 'connect.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $code = trim($_POST['code']);
    if ($code == $_SESSION['verification_code']) {
        // Update user verification status
        // $stmt = $db->prepare("UPDATE users SET is_verified = 1 WHERE id = ?");
        // $stmt->bind_param("i", $_SESSION['user_id']);
        // $stmt->execute();
        // Log in the user
        $_SESSION['success'] = "You are now logged in";
        $_SESSION['verified'] = 1;
        // Unset session variables
        unset($_SESSION['verification_code'], $_SESSION['user_id']);
        header("Location: index.php");
        exit();
    } else {
        array_push($errors,"Invalid verification code.");
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Verification</title>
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
        <h2>Verification</h2>
    </div>

    <form method="post">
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
        <input type="text" name="code" placeholder="Enter verification code" required class="form-control">
        <div style="margin-top: 30px;">
            <button type="submit" class="btn btn-danger ">Verify</button>
        </div>
        <p style="margin-top: 20px;">
			Create an account <a href="register.php">Sign up</a>
		</p>
    </form>
</body>

</html>