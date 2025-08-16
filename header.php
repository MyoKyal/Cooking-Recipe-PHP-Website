<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $user_placement = $_SESSION['user_placement'];

    // Fetch user photo from the database
    $queryy = "SELECT photo FROM users WHERE id='$user_id'";
    $resultt = mysqli_query($conn, $queryy);
    $userP = mysqli_fetch_assoc($resultt);
    $user_photo = $userP['photo'] ?? null; // Default to null if no photo is uploaded
} else {
    $user_photo = null; // No photo if user is not logged in
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
     .user-icon {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    object-fit: cover;
    }
    </style>
</head>
<body>

<header class="header">
    <div class="flex">
        <a href="home.php" class="logo"><span>Yummify </span></a>

        <nav class="navbar">
            <a href="home.php">Home</a>
            <a href="explore.php">Explore</a>
            <a href="<?php echo (isset($user_id)) ? ( ($user_placement == 0) ? 'coursemain.php' : 'select_level.php') : 'login.php'; ?>">Course</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
        </nav>
        <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>
            <div style="display:inline-block;">
                <!-- If user has uploaded a profile photo, show that, otherwise show default icon -->
                <a href="<?php echo (isset($user_id)) ? 'userprofiled.php' : 'login.php?redirect=userprofiled.php'; ?>" id="user-btn" style="color:inherit;">
                    <?php if ($user_photo): ?>
                        <img src="./uploads/<?= $user_photo ?>" alt="User Profile Photo" class="user-icon" />
                    <?php else: ?>
                        <i class="fas fa-user"></i>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </div>
</header>
    
</body>
</html>