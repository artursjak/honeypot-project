<?php
session_start();

require_once 'checkfunc.php';

// Database connection
$db = new SQLite3('/usr/share/nginx/Honeypot-group-33/database.db');

// Check if user is logged in by checking if the session variable 'logincheck' is set to true
if (!isset($_SESSION['logincheck']) || $_SESSION['logincheck'] !== true) {
    header('Location: login.php');
    exit(); // Ensure script stops after redirect
}


// Check if the user is disabled
checkUserStatus($db);

// Get the current user info from the database
function getUserInfo($db, $username) {
    $stmt = $db->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->bindValue(':username', $username, SQLITE3_TEXT);
    $result = $stmt->execute();
    return $result->fetchArray(SQLITE3_ASSOC);
}

// Assuming the user is logged in and their username is stored in the session
$username = $_SESSION['username'];

// Fetch current user data
$user_data = getUserInfo($db, $username);

// Handle form submission for updating data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_username = $_POST['username'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];

    // Handle avatar upload
    $avatar_path = $user_data['avatar']; // Default to the current avatar

    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $avatar = $_FILES['avatar'];

        // Validate the file type and extension
        $allowed_types = ['image/jpeg', 'image/png'];
        $allowed_extensions = ['jpg', 'jpeg', 'png'];
        $file_info = pathinfo($avatar['name']);
        $file_extension = strtolower($file_info['extension'] ?? '');

        // Check if the file type and extension are allowed
        if (!in_array($avatar['type'], $allowed_types) || !in_array($file_extension, $allowed_extensions)) {
            echo "Invalid file type. Only JPG and PNG files are allowed.<br>";
        } elseif ($avatar['size'] > 2 * 1024 * 1024) { // Limit file size to 2MB
            echo "File size exceeds the allowed limit of 2 MB.<br>";
        } else {
            // Generate a unique file name
            $avatar_name = uniqid('avatar_', true) . '.' . $file_extension;
            $new_avatar_path = 'Assets/images/user-images/' . $avatar_name;

            // Ensure the target directory exists
            if (!file_exists('Assets/images/user-images')) {
                mkdir('Assets/images/user-images', 0777, true);
            }

            // Delete the old avatar if it's not the default
            if (!empty($user_data['avatar']) && $user_data['avatar'] !== 'Assets/images/user-images/default-avatar.png') {
                if (file_exists($user_data['avatar'])) {
                    unlink($user_data['avatar']); // Delete the old avatar file
                }
            }

            // Move the uploaded file to the user-images directory
            if (move_uploaded_file($avatar['tmp_name'], $new_avatar_path)) {
                $avatar_path = $new_avatar_path; // Update the avatar path to the new file
                echo "Avatar uploaded successfully.<br>";
            } else {
                echo "Error uploading avatar.<br>";
            }
        }
    }

    // Update user data in the database
    $stmt = $db->prepare("UPDATE users SET username = :username, fullname = :fullname, email = :email, avatar = :avatar WHERE username = :current_username");
    $stmt->bindValue(':username', $new_username, SQLITE3_TEXT);
    $stmt->bindValue(':fullname', $fullname, SQLITE3_TEXT);
    $stmt->bindValue(':email', $email, SQLITE3_TEXT);
    $stmt->bindValue(':avatar', $avatar_path, SQLITE3_TEXT);
    $stmt->bindValue(':current_username', $username, SQLITE3_TEXT);
    $stmt->execute();

    // Refresh the user data after updating
    $user_data = getUserInfo($db, $new_username); // Use new username if it has changed
    $_SESSION['username'] = $new_username; // Update session username if changed
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
</head>
<body>
    <h1>Update Your Profile</h1>

    <form action="profile.php" method="POST" enctype="multipart/form-data">
        <label for="username">Username:</label>
        <input type="text" name="username" id="username" value="<?= htmlspecialchars($user_data['username']) ?>" required><br>

        <label for="fullname">Full Name:</label>
        <input type="text" name="fullname" id="fullname" value="<?= htmlspecialchars($user_data['fullname']) ?>" required><br>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" value="<?= htmlspecialchars($user_data['email']) ?>" required><br>

        <label for="avatar">Upload Avatar:</label>
        <input type="file" name="avatar" id="avatar"><br>

        <button type="submit">Update Profile</button>
    </form>

    <h2>Current Avatar:</h2>
    <?php if ($user_data['avatar']): ?>
        <img src="<?= htmlspecialchars($user_data['avatar']) ?>" alt="Avatar" width="100"><br>
    <?php else: ?>
        <p>No avatar uploaded.</p>
    <?php endif; ?>

    <!-- Button to go back to index.php -->
    <a href="index.php">Back to Home Page</a>
</body>
</html>
