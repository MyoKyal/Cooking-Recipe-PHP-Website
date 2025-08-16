<?php
include 'db_connection.php';

$course_id = $_GET['course_id'] ?? null;

$query = "SELECT * FROM dishes WHERE main_course_id = :course_id";
$stmt = $conn->prepare($query);
$stmt->bindParam(':course_id', $course_id);
$stmt->execute();
$dishes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dishes</title>
    <link rel="stylesheet" href="css/coursefinal.css">
    <style>
        /* General Body Style */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        /* Dishes Section */
        .dishes {
            text-align: center;
            padding: 60px 40px;
            background-color: #fff;
        }

        .dishes h1 {
            font-size: 48px;
            color: #333;
            margin-bottom: 40px;
        }

        /* Container for Dishes */
        .dishes-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-evenly;
            gap: 30px;
            margin-top: 40px;
        }

        /* Each Dish Box */
        .dish-box {
            width: 300px;
            background-color: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
        }

        .dish-box img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }

        .dish-box h2 {
            margin-top: 20px;
            font-size: 24px;
            color: #333;
        }

        .dish-box p {
            font-size: 16px;
            color: #777;
            margin-top: 10px;
        }

        .dish-box a {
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

        .dish-box a:hover {
            background-color: #ff4500;
        }

        /* Hover Effect for Dish Boxes */
        .dish-box:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .dish-box {
                width: 250px;
            }
        }

        @media (max-width: 768px) {
            .dish-box {
                width: 230px;
            }
        }

        @media (max-width: 480px) {
            .dish-box {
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

    <div class="dishes">
        <h1>Dishes for Main Course</h1>
        <div class="dishes-container">
            <?php foreach ($dishes as $dish): ?>
                <div class="dish-box">
                    <!-- Dish Image -->
                    <img src="<?php echo $dish['photo_url'] ?? 'default_image.jpg'; ?>" alt="<?= $dish['name'] ?>">
                    <!-- Dish Name -->
                    <h2><?= htmlspecialchars($dish['name']) ?></h2>
                    <!-- Chef Name -->
                    <p>Chef: <?= htmlspecialchars($dish['chef_name'] ?? 'Unknown') ?></p> <!-- Display chef's name -->
                    <!-- Link to Dish Details -->
                    <a href="dish_details.php?dish_id=<?= $dish['id'] ?>">View Details</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php include "footer.php"; ?>

</body>
</html>
