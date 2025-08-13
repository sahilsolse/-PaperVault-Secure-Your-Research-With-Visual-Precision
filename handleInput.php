<?php
// Include the file that establishes the database connection
include("connect.php");
include("get_pdf_data.php");
session_start(); // Start the session to access session variables

// Check if the form is submitted
if (isset($_POST["submit"])) {
    try {
        // Check if the user is logged in
        if (!isset($_SESSION['username']) || !isset($_SESSION['verified'])) {
            echo "You must log in first.";
            exit;
        }

        // Retrieve user input from the form
        $title = $_POST["title"];
        $description = $_POST["description"];
        $username = $_SESSION['username']; // Get the logged-in username

        // File upload handling
        $photo = $_FILES['photo']['name'];
        $temp_name = $_FILES['photo']['tmp_name'];
        $folder = "uploads/";

        // Move the uploaded file from the temporary location to the specified folder
        move_uploaded_file($temp_name, $folder . $photo);

        //Parse pdf file and extract data from it

        $data = get_pdf_data($folder . $photo);

        // Get current datetime
        $current_datetime = date("Y-m-d H:i:s");

        // Hash the password
        $password = $_POST['password'];
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert user data into the database, including the username, current date, and hashed password
        $sql = "INSERT INTO `file` (`name`, `description`, `photo`, `user`, `date`, `password`, `data`) 
            VALUES ('$title', '$description', '$photo', '$username', '$current_datetime', '$hashed_password', '$data')";
        $result = mysqli_query($conn, $sql);

        // Check if the database insertion was successful
        if ($result) {
            header("location: displayuserdetails.php");
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } catch (\Throwable $th) {
        echo $th->getMessage();
        exit;
    }
}
