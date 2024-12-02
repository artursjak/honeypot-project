<?php
$message = "";
$allowed_files = ['config.txt', 'passwords.txt'];
$base_dir = realpath('../files/')
if (isset($_GET['file'])) {
    $file = $_GET['file'];
    $content = @file_get_contents("../files/$file");

    if (in_array($file, $allowed_files)) {
        $file_path = realpath($base_dir . '/' . $file);

        if (strpos($file_path, $base_dir) === 0 && file_exists($file_path)) {
            $content = file_get_contents($file_path);
            $message = nl2br(htmlspecialchars($content));
        } else {
            $message = "File not found or access denied.";
        }
    } else {
        $message = "Access denied.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Honeypot Directory</title>
</head>
<body>
<div class="container">
    <h1>Directory input</h1>
    <form method="GET">
        <div class="form-group">
            <label for="file">Enter File Name:</label>
            <input type="text" id="file" name="file" required>
        </div>
        <button type="submit">View File</button>
    </form>
    <div class="message">
        <?php if (isset($message)) echo $message; ?>
    </div>
</div>
</body>
</html>
