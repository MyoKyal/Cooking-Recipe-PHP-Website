<?php
include 'db_connection.php';

// Get level from URL parameter (default: Advanced)
$level_id = $_GET['level_id'] ?? 3; // Default: 3 (Advanced)
$level_name = "Advanced Courses"; // Default name

// Fetch the level name dynamically
$levelQuery = "SELECT level_name FROM course_levels WHERE id = :level_id";
$levelStmt = $conn->prepare($levelQuery);
$levelStmt->bindParam(':level_id', $level_id);
$levelStmt->execute();
$levelRow = $levelStmt->fetch();
if ($levelRow) {
    $level_name = htmlspecialchars($levelRow['level_name']) . " Courses";
}

// Fetch only courses that match the selected level
$query = "SELECT * FROM main_courses WHERE level_id = :level_id";
$stmt = $conn->prepare($query);
$stmt->bindParam(':level_id', $level_id);
$stmt->execute();
$courses = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Main Courses</title>
    <link rel="stylesheet" href="css/coursefinal.css">
    <style>
        /* General Body Style */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Main Course Section */
        .main-courses {
            text-align: center;
            padding: 60px 40px;
            background-color: #fff;
            flex-grow: 1;
        }

        .main-courses h1 {
            font-size: 48px;
            color: #333;
            margin-bottom: 40px;
        }

        /* Container for Courses */
        .courses-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-evenly;
            gap: 30px;
            margin-top: 40px;
        }

        /* Each Course Box */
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

        /* Description Style */
        .course-box p {
            font-size: 16px;
            color: #777;
            margin-top: 10px;
            margin-bottom: 20px;
        }

        .course-box a {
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

        .course-box a:hover {
            background-color: #ff4500;
        }

        /* Hover Effect for Course Boxes */
        .course-box:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .course-box {
                width: 250px;
            }
        }

        @media (max-width: 768px) {
            .course-box {
                width: 230px;
            }
        }

        @media (max-width: 480px) {
            .course-box {
                width: 100%;
                margin-bottom: 20px;
            }
        }
    </style>
            <link rel="stylesheet" href="css/headerHome.css">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>
<body>

    <?php include "header.php"; ?>

    <div class="main-courses">
        <h1><?= $level_name ?></h1>
        <div class="courses-container">
            <?php if (empty($courses)): ?>
                <p>No courses found for this level.</p>
            <?php else: ?>
                <?php foreach ($courses as $course): ?>
                    <div class="course-box">
                        <!-- Course Image -->
                        <img src="<?= htmlspecialchars($course['photo_url'] ?? 'default_image.jpg'); ?>" alt="<?= htmlspecialchars($course['name']) ?>">
                        <!-- Course Name -->
                        <h2><?= htmlspecialchars($course['name']) ?></h2>
                        <!-- Course Description -->
                        <p><?= htmlspecialchars($course['description']) ?></p>
                        <!-- Link to Dishes -->
                        <a href="dishes.php?course_id=<?= $course['id'] ?>">View Dishes</a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <?php include "footer.php"; ?>

</body>
</html>
