<?php
session_start();

$correct_payload = '"></iframe><script>alert(123)</script>';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_payload = $_POST['payload'];

    if ($user_payload === $correct_payload) {
        $_SESSION['message'] = '<h2 style="color: green;">Challenge Completed: XSS attack successful!</h2>';
    } else {
        $_SESSION['message'] = '<h2 style="color: red;">Incorrect payload. Try again!</h2>';
    }

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Honeypot System takeover</title>
</head>
<body>
    <h1>Console input</h1>
    <p>Enter your input below:</p>

    <form method="POST" action="">
        <textarea name="payload"></textarea><br>
        <button type="submit">Submit</button>
    </form>

    <div class="message">
        <?php
        if (isset($_SESSION['message'])) {
            echo $_SESSION['message'];
            unset($_SESSION['message']);
        }
        ?>
    </div>
</body>
</html>
