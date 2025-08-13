<?php
session_start();

if (!isset($_SESSION['username']) || !isset($_SESSION['verified'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
}
if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['username']);
    unset($_SESSION['verified']);
    header("location: login.php");
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Home</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
</head>

<body class="dashboard">

    <div class="header" style="display: flex; justify-content: space-between; align-items: center;">
        <?php if (isset($_SESSION['username'])): ?>
            <h2>Welcome <strong><?php echo $_SESSION['username']; ?></strong></h2>
            <p> <a href="index.php?logout='1'" class="btn btn-danger ">logout</a> </p>
        <?php endif ?>
    </div>

    <div class="content">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="error success">
                <h3>
                    <?php
                    echo $_SESSION['success'];
                    unset($_SESSION['success']);
                    ?>
                </h3>
            </div>
        <?php endif ?>

        <?php if (isset($_SESSION['username'])): ?>

            <div class="container">

                <div class="container my-5">
                    <h1 class="text-center">Upload the file</h1>
                </div>

                <div class="container my-5 w-75">
                    <form action="handleInput.php" id="upload_form" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <input type="text" class="form-control" id="description" name="description" required>
                        </div>

                        <div class="mb-3">
                            <label for="photo" class="form-label">File</label>
                            <input type="file" class="form-control" id="photo" name="photo" accept="image/*" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <input type="hidden" name="submit">
                        <button type="submit" class="btn btn-primary" id="upload_btn" name="">Upload</button>
                        <div class="" id="spinner" role="status">
                        </div>
                    </form>
                </div>

                <div class="text-center">
                    <a href="displayuserdetails.php" class="btn btn-secondary">View Your Files</a>
                </div>

            </div>
        <?php endif ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>
    <script>
        document.getElementById("upload_form").addEventListener("submit", function () {
            document.getElementById("upload_btn").disabled = true; // Disable button
            document.getElementById("spinner").classList.add("spinner-border"); // Show spinner
            this.submit();
        });
    </script>
</body>

</html>