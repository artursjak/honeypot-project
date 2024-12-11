<?php
session_start();

require_once '../checkfunc.php';

if ($_SESSION['logincheck'] != true) {
  header('Location: /login.php');
}

// Check if the user is disabled
checkUserStatus($db);
$message = "";
if (isset($_GET['file'])) { 
    $file = $_GET['file'];

    if ($file === '../files/passwords.txt') {
        $message = "<h2 class='success'>Congratulations!: You found the correct file!</h2>";
    } elseif (strpos($file, '../') !== false) {
        $message = "Directory traversal attempt detected, but incorrect file.";
    } else {
        $message = "Your input has been processed.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Honeypot Directory</title>
</head>
<body>
<div class="container">
    <h1>Directory input</h1>
    <form method="GET">
        <div class="form-group">
            <label for="file">Enter File Name:</label>
            <input type="text" id="file" name="file" required>
        </div>
        <button type="submit">View File</button>
    </form>
    <div class="message">
        <?php if (isset($message)) echo $message; ?>
    </div>
</div>
    <!-- <p><strong>Hint:</strong> Li4vZmlsZXMvcGFzc3dvcmRzLnR4dA==</p> -->
<form action="index.php" method="get">
        <button type="submit">Back To Honeypots</button>
    </form>

    <form action="/index.php" method="get">
        <button type="submit">Back To Home Page</button>
    </form>

    <form action="/login.php" method="get">
        <button type="submit">Go To Log In Page</button>
    </form>
</body>
</html>
