<?php
include 'db_connection.php';
session_start(); // Start session to get user level

// Fetch user level from session
$user_level = isset($_SESSION['user_level']) ? $_SESSION['user_level'] : 0;

// Fetch levels using PDO
$query = "SELECT * FROM course_levels";
$stmt = $conn->prepare($query);
$stmt->execute();
$levels = $stmt->fetchAll(PDO::FETCH_ASSOC); // Correct fetch method for PDO
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Course Level</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/coursefinal.css"> 
    <link rel="stylesheet" href="css/headerHome.css"> 


    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .main-courses {
            text-align: center;
            padding: 60px 40px;
            background-color: #fff;

            flex-grow: 1;
        }

        .courses-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-evenly;
            gap: 30px;
            margin-top: 40px;
        }

        .course-box {
            width: 300px;
            background-color: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
        }

        .course-box img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }

        .course-box h2 {
            margin-top: 20px;
            font-size: 24px;
            color: #333;
        }

        /* Disabled button styling */
        .disabled-btn {
            display: block;
            margin-top: 20px;
            padding: 15px 30px;
            background-color: gray;
            color: #ccc;
            text-decoration: none;
            border-radius: 10px;
            font-size: 20px;
            cursor: not-allowed;
            opacity: 0.6;
        }

        .enabled-btn {
            display: block;
            margin-top: 20px;
            padding: 15px 30px;
            background-color: #ff6600;
            color: #fff;
            text-decoration: none;
            border-radius: 10px;
            font-size: 20px;
            transition: background-color 0.3s ease;
        }

        .enabled-btn:hover {
            background-color: #ff4500;
        }

    </style>
</head>
<body>

<?php include "header.php"; ?>
<div class="main-courses">
        <h1>Select Your Course Level</h1>
        <div class="courses-container">
            <?php foreach ($levels as $level): ?>
                <div class="course-box">
                    <img src="<?= isset($level['photo_url']) ? $level['photo_url'] : 'default_image.jpg'; ?>" alt="<?= isset($level['level_name']) ? $level['level_name'] : 'Unknown Level'; ?>">
                    <h2><?= isset($level['level_name']) ? htmlspecialchars($level['level_name']) : 'No Name Available'; ?></h2>

                    <?php if ($level['id'] <= $user_level): ?>
                        <a href="main_courses.php?level_id=<?= $level['id'] ?>" class="enabled-btn">View Courses</a>
                    <?php else: ?>
                        <span class="disabled-btn">View Courses</span>
                    <?php endif; ?>
                
                    <?php if ($level['id'] <= $user_level): ?>
        <a href="usersubmit.php?level_id=<?= $level['id'] ?>" class="enabled-btn">Get Certificate</a>
    <?php else: ?>
        <span class="disabled-btn">Get Certificate</span>
    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <script src="js/script.js"></script>

    <?php include "footer.php" ?>

</body>
</html>
