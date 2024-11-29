<?php
error_reporting(E_ALL);
ini_set('display_errors', 1); //remove these too

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database path
    $db_path = '/usr/share/nginx/Honeypot-group-33/database.db';

    // Connect to SQLite3 database
    $db = new SQLite3($db_path);

    // Retrieve form data
    $username = $_POST["username"];
    $fullname = $_POST["fullname"];
    $email = $_POST["email"];
    $password = $_POST["pass1"];
    $cpassword = $_POST["pass2"];

    // Initialize error and success messages
    $showErr = "";
    $showAlert = false;

    // Check if passwords match
    if ($password == $cpassword) {
        // Check if username already exists
        $stmt = $db->prepare("SELECT COUNT(*) AS count FROM users WHERE username = :username");
        $stmt->bindValue(':username', $username, SQLITE3_TEXT);
        $result = $stmt->execute()->fetchArray(SQLITE3_ASSOC);

        if ($result['count'] > 0) {
            $showErr = "Username Already Exists";
        } else {
            // Insert new user into the database
            $stmt = $db->prepare("INSERT INTO users (username, fullname, email, password) VALUES (:username, :fullname, :email, :password)");
            $stmt->bindValue(':username', $username, SQLITE3_TEXT);
            $stmt->bindValue(':fullname', $fullname, SQLITE3_TEXT);
            $stmt->bindValue(':email', $email, SQLITE3_TEXT);
            $stmt->bindValue(':password', password_hash($password, PASSWORD_BCRYPT), SQLITE3_TEXT); // Use password hashing for security
            $result = $stmt->execute();

            if ($result) {
                $showAlert = true;
                header("Location: login.php");
                exit();
            } else {
                $showErr = "An error occurred while registering. Please try again:" . $db->lastErrorMsg(); //remove message later
            }
        }
    } else {
        $showErr = "Passwords do not match";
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
    <!-- for title img -->
    <link rel="shortcut icon" type="image/icon" href="Assets/images/favicon.jpg" />
    <link rel="stylesheet" href="Assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="Assets/css/userlogin.css" />
    <title>Register</title>
</head>

<body>

    <div class="container">
        <div class="forms-container">
            <div class="signin-signup">
                <form action="register.php" class="sign-in-form" method="post">
                    <h2 class="title">Register</h2>
                    <?php if (!empty($showErr)) { echo "<p style='color:red;'>$showErr</p>"; } ?>
                    <div class="input-field">
                        <i class="fa fa-user"></i>
                        <input type="text" name="username" placeholder="Username" required />
                    </div>
                    <div class="input-field">
                        <i class="fa fa-user-plus"></i>
                        <input type="text" name="fullname" placeholder="Fullname" required />
                    </div>
                    <div class="input-field">
                        <i class="fa fa-envelope"></i>
                        <input type="email" name="email" placeholder="Email" required />
                    </div>
                    <div class="input-field">
                        <i class="fa fa-lock"></i>
                        <input type="password" name="pass1" placeholder="Password" required />
                    </div>
                    <div class="input-field">
                        <i class="fa fa-lock"></i>
                        <input type="password" name="pass2" placeholder="Confirm Password" required />
                    </div>
                    <input type="submit" class="btn" value="Register" />
                </form>
            </div>
        </div>

        <div class="panels-container">
            <div class="panel left-panel">
                <div class="content">
                    <h3>Already Have account ?</h3>
                    <p>
                        Lorem ipsum, dolor sit amet consectetur adipisicing elit. Debitis,
                        ex ratione. Aliquid!
                    </p>
                    <a href="login.php">
                        <button class="btn transparent" id="sign-up-btn">
                            Login
                        </button>
                    </a>

                </div>
                <img src="Assets/images/login/register.svg" class="image" alt="" />
            </div>
        </div>
    </div>

    <script src="Assets/js/app.js"></script>
</body>

</html>
