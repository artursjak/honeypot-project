<?php
session_start(); // Start session at the top

if (isset($_GET['error']) && $_GET['error'] == 'disabled') {
    echo "<p style='color: red;'>Your account has been disabled.</p>";
}
$login = false;
$showErr = ""; // Initialize the error message

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database path
    $db_path = '/usr/share/nginx/Honeypot-group-33/database.db';

    // Connect to SQLite3 database
    $db = new SQLite3($db_path);

    // Retrieve form data
    $username = $_POST["username"];
    $password = $_POST["pass"];

    // Check if a session is already active for another user
    if (isset($_SESSION['username'])) {
        $previousUser = $_SESSION['username'];

        // Set isLoggedIn to false for the previous user
        $logoutStmt = $db->prepare("UPDATE users SET isLoggedIn = 0 WHERE username = :username");
        $logoutStmt->bindValue(':username', $previousUser, SQLITE3_TEXT);
        $logoutStmt->execute();

        // Destroy the previous session
        session_unset();
        session_destroy();

        // Start a new session
        session_start();
    }

    // Prepare SQL statement to prevent SQL injection
    $stmt = $db->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->bindValue(':username', $username, SQLITE3_TEXT);
    $result = $stmt->execute();

    // Fetch user data
    $user = $result->fetchArray(SQLITE3_ASSOC);

    // Check if user exists and verify password
    if ($user) {
        // Check if the user account is disabled
        if ($user['isDisabled'] == 1) {
            $showErr = "Your account is disabled"; // Account is disabled
        } else {
            // Verify the password using password_verify
            if (password_verify($password, $user['password'])) {
                // Password is correct, start the session
                $login = true;
                $_SESSION['username'] = $username;
                $_SESSION['logincheck'] = $login;

                // Update isLoggedIn to true for the current user
                $updateStmt = $db->prepare("UPDATE users SET isLoggedIn = 1 WHERE username = :username");
                $updateStmt->bindValue(':username', $username, SQLITE3_TEXT);
                $updateStmt->execute();

                // Redirect to the index page
                header("Location: index.php");
                exit(); // Important to prevent further script execution
            } else {
                $showErr = "Invalid Credentials"; // Invalid password
            }
        }
    } else {
        $showErr = "Invalid Credentials"; // User not found
    }

    // Close the database connection
    $db->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" type="image/icon" href="Assets/images/favicon.jpg" />
    <link rel="stylesheet" href="Assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="Assets/css/userlogin.css" />
    <title>Login</title>
</head>

<body>
    <div class="container">
        <div class="forms-container">
            <div class="signin-signup">
                <form action="login.php" class="sign-in-form" method="post">
                    <h2 class="title">Login</h2>
                    <?php
                    if (!empty($showErr)) {
                        echo '<h3 style="color:red">' . $showErr . '</h3>';
                    }
                    ?>
                    <div class="input-field">
                        <i class="fa fa-user"></i>
                        <input type="text" name="username" placeholder="Username" required />
                    </div>
                    <div class="input-field">
                        <i class="fa fa-lock"></i>
                        <input type="password" name="pass" placeholder="Password" required />
                    </div>
                    <input type="submit" value="Login" class="btn solid" />
                </form>
            </div>
        </div>

        <div class="panels-container">
            <div class="panel left-panel">
                <div class="content">
                    <h3>New here?</h3>
                    <p>
                        Lorem ipsum, dolor sit amet consectetur adipisicing elit. Debitis,
                        ex ratione. Aliquid!
                    </p>
                    <a class="register" href="register.php">
                        <button class="btn transparent" id="sign-up-btn">
                            Register
                        </button>
                    </a>
                </div>
                <img src="Assets/images/login/log.svg" class="image" alt="" />
            </div>
        </div>
    </div>
</body>

</html>
