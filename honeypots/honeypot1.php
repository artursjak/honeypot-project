<?php
session_start();

// Database connection
$db = new SQLite3('/usr/share/nginx/Honeypot-group-33/honeypot.db'); // Ensure this path is correct and accessible

// Create the users table if it doesn't exist



// Function to sanitize and escape inputs
function sanitizeInput($input) {
    return htmlspecialchars(strip_tags($input));
}

// Handle login attempts
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username']);
    $password = sanitizeInput($_POST['password']);

    // Attempt to log in using user input
    $sql = "SELECT * FROM users_honeypot WHERE username = '$username' AND password = '$password'";
    $result = $db->query($sql);
    $user = $result ? $result->fetchArray(SQLITE3_ASSOC) : null;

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
