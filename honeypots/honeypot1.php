<?php
session_start();

require_once '../checkfunc.php';

if ($_SESSION['logincheck'] != true) {
  header('Location: /login.php');
}

// Check if the user is disabled
checkUserStatus($db);

// Database connection
$db = new SQLite3('/usr/share/nginx/Honeypot-group-33/honeypot.db');
if (!$db) {
    die("Database connection failed: " . SQLite3::lastErrorMsg());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Prepare the SQL query
    $sql = "SELECT * FROM users_honeypot WHERE username = '$username' AND password = '$password'";

    // Execute the query
    $result = $db->query($sql);
    $user = $result ? $result->fetchArray(SQLITE3_ASSOC) : null;

    // Check for successful login or SQL injection success
    if ($user) {
        echo "Congratulations! You have successfully logged in as " . htmlspecialchars($user['username']) . ".";
    } else {
        echo "Login failed. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Honeypot Login</title>
</head>
<body>
    <h1>Login Page</h1>
    <form method="POST" action="">
        <label for="username">Username:</label>
        <input type="text" name="username" id="username" required><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required><br>

        <button type="submit">Login</button>
    </form>
    <p><strong>Hint:</strong> Log in as admin.</p>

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