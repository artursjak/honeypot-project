<?php
session_start();

require_once '../checkfunc.php';

// Connect to the SQLite database
$db = new SQLite3('/usr/share/nginx/Honeypot-group-33/database.db');

// Check if the user is logged in
if ($_SESSION['logincheck'] != true) {
    header('Location: /login.php');
    exit();
}


// Check if the user is disabled
checkUserStatus($db);

// Fetch user's admin status from the database
$username = $_SESSION['username'];
$query = $db->prepare("SELECT isAdmin FROM users WHERE username = :username");
$query->bindValue(':username', $username, SQLITE3_TEXT);
$result = $query->execute();
$userData = $result->fetchArray(SQLITE3_ASSOC);

// Check if the user is an admin
if (!$userData || $userData['isAdmin'] != 1) {
    header('Location: /index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Basic -->
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="keywords" content="" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <link rel="shortcut icon" href="../Assets/images/favicon.png" type="image/x-icon">

    <title>Timups | Admin</title>

    <!-- Bootstrap core CSS -->
    <link rel="stylesheet" type="text/css" href="../Assets/css/bootstrap.css" />
    <!-- Owl carousel stylesheet -->
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <!-- Font Awesome style -->
    <link href="../Assets/css/font-awesome.min.css" rel="stylesheet" />
    <!-- Custom styles for this template -->
    <link href="../Assets/css/style.css" rel="stylesheet" />
    <!-- Responsive style -->
    <link href="../Assets/css/responsive.css" rel="stylesheet" />
</head>

<body class="sub_page">

    <?php include 'adminnav.php'; ?>

    <section class="feature_section layout_padding">
        <div class="container">
            <div class="heading_container">
                <h2>
                    Welcome <?php echo htmlspecialchars($_SESSION['username']); ?>
                </h2>
            </div>
            <div class="row">
                <!-- Only the "View Users" section remains -->
                <div class="col-sm-6 col-lg-3">
                    <div class="box">
                        <div class="img-box">
                            <img src="../Assets/images/f3.png" alt="">
                        </div>
                        <div class="detail-box">
                            <h5>
                                View Users
                            </h5>
                            <p>
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit,
                            </p>
                            <a href="users.php">
                                <span>
                                    View Users
                                </span>
                                <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="btn-box">
                <a href="/index.php" class="btn btn-primary">
                    Back To Home Page
                </a>
            </div>
        </div>
    </section>

    <!-- jQuery -->
    <script src="../Assets/js/jquery-3.4.1.min.js"></script>
    <!-- Popper JS -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3Z9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <!-- Bootstrap JS -->
    <script src="../Assets/js/bootstrap.js"></script>
    <!-- Owl slider -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <!-- Custom JS -->
    <script src="../Assets/js/custom.js"></script>
    <!-- Google Map -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCh39n5U-4IoWpsVGUHWdqB6puEkhRLdmI&callback=myMap"></script>
    <!-- End Google Map -->

</body>

</html>
