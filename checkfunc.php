<?php
$db = new SQLite3('/usr/share/nginx/Honeypot-group-33/database.db');

function checkUserStatus($db) {
    if (isset($_SESSION['username'])) {
        $stmt = $db->prepare("SELECT isDisabled FROM users WHERE username = :username");
        if (!$stmt) {
            die('SQL preparation failed: ' . $db->lastErrorMsg());
        }

        $stmt->bindValue(':username', $_SESSION['username'], SQLITE3_TEXT);
        $result = $stmt->execute();
        if (!$result) {
            die('SQL execution failed: ' . $db->lastErrorMsg());
        }

        $user = $result->fetchArray(SQLITE3_ASSOC);
        if ($user && $user['isDisabled']) {
            session_unset();
            session_destroy();
            header("Location: /login.php?error=disabled");
            exit();
        }
    }
}
