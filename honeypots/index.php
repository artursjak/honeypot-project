<?php
session_start();

require_once '../checkfunc.php';

if ($_SESSION['logincheck'] != true) {
  header('Location: /login.php');
}

// Check if the user is disabled
checkUserStatus($db);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Honeypots</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h1 {
            color: #333;
        }
        ul {
            list-style-type: none;
            padding: 0;
        }
        li {
            margin: 10px 0;
        }
        a {
            text-decoration: none;
            color: #007BFF;
        }
        a:hover {
            text-decoration: underline;
        }
        .button {
            display: inline-block;
            padding: 10px 15px;
            margin-top: 20px;
            background-color: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h1>Honeypots page</h1>
    <p>Welcome to the Honeypots page. Here are the available honeypots:</p>
    <ul>
        <li><a href="honeypot1.php">Honeypot 1</a></li>
        <li><a href="honeypot2.php">Honeypot 2</a></li>
        <li><a href="honeypot3.php">Honeypot 3</a></li>
    </ul>

    <!-- Link to go back to the home page (root index.php) -->
    <a class="button" href="/index.php">Back to Home Page</a>

    <!-- Optional: Add a back button to the login page -->
    <form action="/login.php" method="get">
        <button type="submit">Back to Login</button>
    </form>
</body>
</html>
