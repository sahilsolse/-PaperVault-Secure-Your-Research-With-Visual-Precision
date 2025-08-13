<?php
// download.php

session_start();
include("connect.php");

// Ensure the user is logged in
if (!isset($_SESSION['username']) || !isset($_SESSION['verified'])) {
    echo "You need to log in to download files.";
    exit;
}

// Get the file name from the URL
if (isset($_GET['file'])) {
    $file_name = basename($_GET['file']); // Prevent directory traversal
    $file_path = "uploads/" . $file_name; // Ensure this matches your actual upload path

    // Check if the file exists before attempting to download
    if (file_exists($file_path)) {
        // Send headers to force download
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $file_name . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($file_path));

        // Read the file and send it to the user
        readfile($file_path);
        exit;
    } else {
        echo "Error: File not found.";
    }
} else {
    echo "Error: No file specified.";
}
?>
