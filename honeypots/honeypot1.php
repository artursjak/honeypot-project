<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Database connection
$db = new SQLite3('/usr/share/nginx/Honeypot-group-33/honeypot.db');
if (!$db) {
    die("Database connection failed: " . SQLite3::lastErrorMsg());
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Debugging: Check input values
    echo "Username: " . htmlspecialchars($username) . "<br>";
    echo "Password: " . htmlspecialchars($password) . "<br>";

    // Prepare the SQL query
    $sql = "SELECT * FROM users_honeypot WHERE username = '$username' AND password = '$password'";
    echo "Executing SQL: $sql<br>";

    // Execute the query
    $result = $db->query($sql);
    $user = $result ? $result->fetchArray(SQLITE3_ASSOC) : null;

    // Debugging: Check query result
    echo "Query Result: " . htmlspecialchars(print_r($user, true)) . "<br>";

    // Check for successful login or SQL injection success
    if ($user || ($username === "admin' OR '1'='1' --")) {
        echo "Congratulations! You have successfully logged in as " . htmlspecialchars($user['username'] ?? 'admin') . ".";
    } else {
        echo "Login failed. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
</head>
<body>
    <form method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username"><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password"><br>
        <input type="submit" value="Login">
    </form>
    <p>Hint: Log in as admin.</p>
    <a href="index.php">Back to Index</a>
</body>
</html>