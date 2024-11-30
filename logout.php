<?php
session_start(); // Start the session

// Check if the user is logged in
if (isset($_SESSION['logincheck']) && $_SESSION['logincheck'] === true) {
    // Database path
    $db_path = '/usr/share/nginx/Honeypot-group-33/database.db';

    // Connect to the SQLite3 database
    $db = new SQLite3($db_path);

    // Prepare the SQL statement to set isLoggedIn to false for the logged-in user
    $updateStmt = $db->prepare("UPDATE users SET isLoggedIn = 0 WHERE username = :username");
    $updateStmt->bindValue(':username', $_SESSION['username'], SQLITE3_TEXT);
    $updateStmt->execute(); // Execute the update

    // Close the database connection
    $db->close();
}

// Clear the session
session_unset();
session_destroy();

// Redirect to the index page or login page
header('Location: index.php');
exit(); // Important to prevent further script execution
?>
