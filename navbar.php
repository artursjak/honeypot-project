<?php
session_start();

// Connect to the SQLite database
$db = new SQLite3('/usr/share/nginx/Honeypot-group-33/database.db');

// Check if the user is logged in
if (isset($_SESSION['username'])) {
    // Fetch isAdmin status from the database
    $username = $_SESSION['username'];
    $stmt = $db->prepare("SELECT isAdmin FROM users WHERE username = :username");
    $stmt->bindValue(':username', $username, SQLITE3_TEXT);
    $result = $stmt->execute();
    $user = $result->fetchArray(SQLITE3_ASSOC);
    
    // Check if the user is an admin
    $isAdmin = $user && $user['isAdmin'] == 1; // Assume isAdmin is stored as 1/0
} else {
    $isAdmin = false; // Default to not admin if user is not logged in
}
?>

<header class="header_section">
  <div class="container-fluid">
    <nav class="navbar navbar-expand-lg custom_nav-container">
      <a class="navbar-brand" href="index.php">
        <span>Timups</span>
      </a>

      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class=""> </span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav">
          <li class="nav-item active">
            <a class="nav-link" href="index.php">Home <span class="sr-only">(current)</span></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="watches.php">Watches</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="about.php">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="contact.php">Contact Us</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/honeypots/index.php">Honeypots</a>
          </li>
          <?php if ($_SESSION['logincheck'] == true) { ?>
            <li class="nav-item">
              <a class="nav-link" href="profile.php">Edit Profile</a>
            </li>
          <?php } ?>

          <?php if ($isAdmin) { // Show Admin Panel button if the user is an admin ?>
            <li class="nav-item">
              <a class="nav-link" href="/admin/index.php">Admin Panel</a>
            </li>
          <?php } ?>
        </ul>
        <?php if ($_SESSION['logincheck'] == true) { ?>
          <div class="user_option-box">
            Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>
            <a href="logout.php">logout</a>
          </div>
        <?php } ?>
      </div>
    </nav>
  </div>
</header>
