<!DOCTYPE html>
<html>
<head>
    <title>XSS Honeypot</title>
</head>
<body>
    <h1>Search Page</h1>
    <form method='GET' action='/'>
        <input type='text' name='q' placeholder='Search'>
        <button type='submit'>Search</button>
    </form>
    <p>Results for: <span id='result'></span></p>
    <script>
        // Reflect user input without sanitization
        const params = new URLSearchParams(window.location.search);
        const query = params.get('q') || '';
        document.getElementById('result').innerHTML = query;
    </script>
</body>
</html>