<?php
$db = new SQLite3('/usr/share/nginx/Honeypot-group-33/database.db');

function checkUserStatus($db) {
    if (isset($_SESSION['username'])) {
        // Prepare the SQL statement to check if the user is disabled
        $stmt = $db->prepare("SELECT isDisabled FROM users WHERE username = :username");
        if (!$stmt) {
            // Log the error without displaying it to the user
            error_log('SQL preparation failed: ' . $db->lastErrorMsg());
            die('An error occurred, please try again later.'); // Generic user message
        }

        // Bind the username to the statement
        $stmt->bindValue(':username', $_SESSION['username'], SQLITE3_TEXT);
        $result = $stmt->execute();
        if (!$result) {
            error_log('SQL execution failed: ' . $db->lastErrorMsg());
            die('An error occurred, please try again later.'); // Generic user message
        }

        // Fetch the user data
        $user = $result->fetchArray(SQLITE3_ASSOC);
        
        // Check if the user is disabled
        if ($user && $user['isDisabled']) {
            // Set isLoggedIn to false
            $updateStmt = $db->prepare("UPDATE users SET isLoggedIn = :isLoggedIn WHERE username = :username");
            if (!$updateStmt) {
                error_log('SQL preparation for update failed: ' . $db->lastErrorMsg());
                die('An error occurred, please try again later.'); // Generic user message
            }

            // Bind values for the update
            $updateStmt->bindValue(':isLoggedIn', false, SQLITE3_INTEGER); // Assuming isLoggedIn is stored as an integer (0/1)
            $updateStmt->bindValue(':username', $_SESSION['username'], SQLITE3_TEXT);

            // Execute the update
            if (!$updateStmt->execute()) {
                error_log('SQL execution for update failed: ' . $db->lastErrorMsg());
                die('An error occurred, please try again later.'); // Generic user message
            }

            // Log the user out
            session_unset();
            session_destroy();
            header("Location: /login.php?error=disabled");
            exit();
        }
    }
}
