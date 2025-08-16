<header class="header">
    <div class="flex">
    <a href="home.php" class="logo"><span>Yummify </span></a>
    <link rel="stylesheet" href="css/headerHome.css">

        <nav class="navbar">
            <a href="../home.php">Home</a>
            <a href="../explore.php">Explore</a>
            <a href="../course.php">Course</a>
            <a href="../about.php">About</a>
            <a href="../contact.php">Contact</a>
        </nav>
        <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>
            <!-- <div id="user-btn" class="fas fa-user"></div> -->
            <div style="display:inline-block;"><a href="<?php echo (isset($user_id)) ? 'userprofiled.php' : 'login.php?redirect=userprofiled.php';?>" id="user-btn" style="color:inherit;"> <i class="fas fa-user"></i> </a> </div>

        </div>
    </div>



</header>