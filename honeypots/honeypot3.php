<?php
$message = "";
if (isset($_GET['file'])) { 
    $file = $_GET['file'];
    $content = @file_get_contents("../files/$file"); 

    if ($content) {
        $message = nl2br(htmlspecialchars($content)); 

        if (strpos($file, '../') !== false) {
            $message .= "<h2 class='success'>Congratulations!: Directory Traversal Exploited!</h2>";
        }
    } else {
        $message = "File not found."; 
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
