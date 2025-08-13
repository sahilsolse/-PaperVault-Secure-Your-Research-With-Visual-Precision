<?php
// displayuserdetails.php

session_start();
include("connect.php");

// Check if the user is logged in
if (!isset($_SESSION['username']) || !isset($_SESSION['verified'])) {
    echo "You need to log in to upload and view files.";
    exit;
}

$current_user = mysqli_real_escape_string($conn, $_SESSION['username']);

// Fetch user-uploaded files
$sql = "SELECT id, name, description, photo, date FROM file WHERE user='$current_user' ORDER BY date DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Files</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: gainsboro;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .file-link {
            text-decoration: none;
            color: blue;
        }

        .file-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="header">
            <h2 class="text-center">Your Files</h2>
            <a class="btn btn-primary" href="index.php">Upload New File</a>
        </div>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Uploaded On</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td><?= htmlspecialchars($row['date']) ?></td>
                            <!-- <td>
                                <a href="download.php?file=<?= urlencode($row['photo']) ?>" class="btn btn-success">Download</a>
                            </td> -->
                            <td>
                                <a href="generate_pdf.php?id=<?= urlencode($row['id']) ?>" class="btn btn-success">Download</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No files uploaded yet.</p>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>