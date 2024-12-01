<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Database connection
$db = new SQLite3('/usr/share/nginx/Honeypot-group-33/honeypot.db');
if (!$db) {
    die("Database connection failed: " . SQLite3::lastErrorMsg());
}

// Function to sanitize and escape inputs (this won't prevent SQL injection)
function sanitizeInput($input) {
    return htmlspecialchars(strip_tags($input));
}

// Handle login attempts
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username']);
    $password = sanitizeInput($_POST['password']);

    // Vulnerable SQL query (this is intentional for the honeypot)
    // It should execute successfully for the SQL injection attempt
    $sql = "SELECT * FROM users_honeypot WHERE username = '$username' AND password = '$password'";

    // Debug output
    echo "<pre>Executing SQL: $sql</pre>";

    // Execute the query
    $result = $db->query($sql);
    $user = $result ? $result->fetchArray(SQLITE3_ASSOC) : null;

    // Check for successful login or SQL injection success
    if ($user || ($username === "admin' OR '1'='1' --" && $password)) {
        echo "Congratulations! You have successfully logged in as " . htmlspecialchars($user['username'] ?? 'admin') . ".";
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
    <title>SQLi Honeypot Login</title>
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
        <button type="submit">Back to Index</button>
    </form>
</body>
</html>
