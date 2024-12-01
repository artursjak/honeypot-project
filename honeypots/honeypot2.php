<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = $_POST['payload'] ?? '';
    $timestamp = date('Y-m-d\TH:i:s'); 

    if ($payload === '"></iframe><script>alert(123)</script>') {
        $logEntry = json_encode([
            'timestamp' => $timestamp,
            'status' => 'allowed',
            'payload' => $payload
        ]) . PHP_EOL;
        file_put_contents('/var/log/xss_honeypot.log', $logEntry, FILE_APPEND);

        echo "<h1>Congratulations!</h1>";
        echo "<p>You successfully hacked the system!</p>";
    } else {
        $logEntry = json_encode([
            'timestamp' => $timestamp,
            'status' => 'blocked',
            'payload' => $payload
        ]) . PHP_EOL;
        file_put_contents('/var/log/xss_honeypot.log', $logEntry, FILE_APPEND);

        echo "<h1>Blocked!</h1>";
        echo "<p>Your attempt was detected and blocked.</p>";
    }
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
        <textarea name="payload" rows="4" cols="50" required></textarea><br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>
