<?php
include 'config.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION['user_id'])){
    header("location: /cook/cookingPhp/login.php");
}
if ($_SESSION['user_placement']==1){
    header("location: /cook/cookingPhp/coursemain.php");   
}
// session_start();

// $user_id = $_SESSION['user_id'];

/*if(!isset($user_id)){
    header('location: login.php');
}*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

<!--font awesome-->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<!--CSS-->
<link rel="stylesheet" href="css/headerHome.css">
</head>
    <?php include "header.php"; ?>

    <style>
        /* Layout styling */
        .container {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .content {
            flex: 1;
            padding: 20px;
        }

        .content h1 {
            font-family: 'Roboto', sans-serif;

            font-size: 3em;
            margin-bottom: 15px;
            
        }

        .content p {
            font-family: 'Lora', serif;

            font-size: 1.8em;
            margin-bottom: 20px;
        }

        .content .btn {
            padding: 15px 30px;
            background-color: #007BFF;
            color: #fff;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 2em;
        }

        .content .btn:hover {
            background-color: #0056b3;
        }

        .image {
            flex: 1;
            text-align: center;
        }

        .image img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
        }
    </style>
</head>
<body>

    <div class="container">
        <!-- Text on the left -->
        <div class="content">
            <h1>Master the Art of Cooking with Us!</h1>
            <p>Welcome to your ultimate cooking companion! Learn to cook like a pro with our easy-to-follow recipes, expert tips, and engaging video tutorials. Whether you're a beginner or a seasoned chef, we've got something special for you. Let's make cooking fun and exciting together!.<br>How would you rate your cooking experience?</p>
            <a href="quiz_page.php" class="btn">Start Answering Quiz</a>
        </div>

        <!-- Image on the right -->
        <div class="image">
            <img src="https://img.freepik.com/premium-photo/famous-food-dish-isolated-white-background_941097-217506.jpg" alt="Sample Image">
        </div>
    </div>
    <?php include "footer.php"; ?>
    <script src="js/script.js" differ></script>

</body>
</html>


 