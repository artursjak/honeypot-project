<?php
session_start();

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
        <input type="text" id="username" name="username" required><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br>
        <input type="submit" value="Login">
    </form>
    <p>Hint: Log in as admin.</p>
    <a href="index.php">Back to Honeypots</a>
</body>
</html>