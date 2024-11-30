<?php
session_start();

// Database connection
$db = new SQLite3('/usr/share/nginx/Honeypot-group-33/database.db');

// Check if the user is logged in
if (!isset($_SESSION['logincheck']) || $_SESSION['logincheck'] !== true) {
    header('Location: /login.php');
    exit();
}

// Check if the user is an admin
$username = $_SESSION['username'];
$stmt = $db->prepare("SELECT isAdmin FROM users WHERE username = :username");
$stmt->bindValue(':username', $username, SQLITE3_TEXT);
$result = $stmt->execute();
$user_data = $result->fetchArray(SQLITE3_ASSOC);

if (!$user_data || $user_data['isAdmin'] != 1) {
    header('Location: /index.php');
    exit();
}

// Handle enabling/disabling a user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_user_id'])) {
    $user_id = intval($_POST['toggle_user_id']);
    $current_status = intval($_POST['current_status']); // 0 for enabled, 1 for disabled
    $new_status = $current_status ? 0 : 1; // Toggle the status

    $toggle_stmt = $db->prepare("UPDATE users SET isDisabled = :new_status WHERE id = :id");
    $toggle_stmt->bindValue(':new_status', $new_status, SQLITE3_INTEGER);
    $toggle_stmt->bindValue(':id', $user_id, SQLITE3_INTEGER);
    $toggle_stmt->execute();
}

// Determine if we should filter by logged in users
$filter_logged_in = isset($_GET['filter']) && $_GET['filter'] === 'logged_in';
$users_stmt = $filter_logged_in 
    ? $db->prepare("SELECT id, fullname, email, username, password, isDisabled, isAdmin, isLoggedIn, created_at FROM users WHERE isLoggedIn = 1")
    : $db->prepare("SELECT id, fullname, email, username, password, isDisabled, isAdmin, isLoggedIn, created_at FROM users");

$users_result = $users_stmt->execute();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Basic -->
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <!-- Site Metas -->
    <title>Admin Panel</title>

    <!-- Bootstrap core CSS -->
    <link rel="stylesheet" type="text/css" href="../Assets/css/bootstrap.css" />
    <!-- Font Awesome -->
    <link href="../Assets/css/font-awesome.min.css" rel="stylesheet" />
    <!-- Custom styles -->
    <link href="../Assets/css/style.css" rel="stylesheet" />

    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            text-align: center;
            padding: 8px;
        }

        th {
            background-color: #f4f4f4;
        }

        .disable-btn {
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 5px;
            border: none;
        }

        .disable-btn.disable {
            background-color: red;
            color: white;
        }

        .disable-btn.enable {
            background-color: green;
            color: white;
        }

        .toggle-btn {
            margin-bottom: 20px;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 5px;
            border: none;
            background-color: #007bff;
            color: white;
        }

        .back-btn {
            margin-bottom: 20px;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 5px;
            border: none;
            background-color: #6c757d; /* Grey color for back button */
            color: white;
        }

        /* New style for responsive table */
        .table-responsive {
            overflow-x: auto; /* Enable horizontal scrolling */
            -webkit-overflow-scrolling: touch; /* Smooth scrolling on iOS */
        }
    </style>
</head>

<body>
    <?php include 'adminnav.php'; ?>

    <section class="admin_section">
        <div class="container">
            <h2>Admin Panel - User Management</h2>
            
            <!-- Back to Admin Panel Button -->
            <form method="GET" action="index.php" style="display: inline;">
                <button type="submit" class="back-btn">
                    Back to Admin Panel
                </button>
            </form>
            
            <form method="GET" style="display: inline;">
                <input type="hidden" name="filter" value="<?= $filter_logged_in ? 'all' : 'logged_in' ?>">
                <button type="submit" class="toggle-btn">
                    <?= $filter_logged_in ? 'View All Users' : 'View Currently Logged In Users' ?>
                </button>
            </form>

            <!-- Responsive table wrapper -->
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th>isDisabled</th>
                            <th>isAdmin</th>
                            <th>isLoggedIn</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($user = $users_result->fetchArray(SQLITE3_ASSOC)) { ?>
                            <tr>
                                <td><?= htmlspecialchars($user['fullname']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= htmlspecialchars($user['username']) ?></td>
                                <td><?= htmlspecialchars($user['password']) ?></td>
                                <td><?= $user['isDisabled'] ? 'Yes' : 'No' ?></td>
                                <td><?= $user['isAdmin'] ? 'Yes' : 'No' ?></td>
                                <td><?= $user['isLoggedIn'] ? 'Yes' : 'No' ?></td>
                                <td><?= htmlspecialchars($user['created_at']) ?></td>
                                <td>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="toggle_user_id" value="<?= $user['id'] ?>">
                                        <input type="hidden" name="current_status" value="<?= $user['isDisabled'] ?>">
                                        <button type="submit" class="disable-btn <?= $user['isDisabled'] ? 'enable' : 'disable' ?>">
                                            <?= $user['isDisabled'] ? 'Enable' : 'Disable' ?>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div> <!-- End of table-responsive -->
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
