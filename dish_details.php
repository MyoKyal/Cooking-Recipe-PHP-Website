<?php
include 'db_connection.php';

// Check if dish ID is provided in URL
if (isset($_GET['dish_id']) && !empty($_GET['dish_id'])) {
    $dish_id = $_GET['dish_id'];

    // Fetch the dish details from the database
    $query = "SELECT * FROM dishes WHERE id = :dish_id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':dish_id', $dish_id, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if the dish exists
    if ($result) {
        $dish = $result;
    } else {
        echo "Dish not found.";
        exit;
    }
} else {
    echo "Dish ID is missing.";
    exit;
}

// Function to convert YouTube URL to embed format
function convertToEmbed($youtubeUrl) {
    if (strpos($youtubeUrl, 'youtu.be/') !== false) {
        $videoId = explode('youtu.be/', $youtubeUrl)[1];
        $videoId = explode('?', $videoId)[0];
    } elseif (strpos($youtubeUrl, 'youtube.com/watch?v=') !== false) {
        parse_str(parse_url($youtubeUrl, PHP_URL_QUERY), $queryParams);
        $videoId = $queryParams['v'] ?? '';
    } else {
        return $youtubeUrl;
    }
    return 'https://www.youtube.com/embed/' . $videoId;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($dish['name']); ?> - Details</title>
    <link rel="stylesheet" href="css/dishdetail.css"> <!-- Link to CSS file -->
    <link rel="stylesheet" href="css/headerHome.css"> 

    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #ffefba, #ffffff);
            margin: 0;
            padding: 0;
        }

        /* Container */
        .container {
            max-width: 1100px;
            margin: auto;
            padding: 30px;
        }

        /* Top Section (Photo + Description) */
        /* Top Section (Photo + Description) */
        .top-section {
    display: flex;
    align-items: flex-start;
    background: rgba(255, 255, 255, 0.8);
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0px 5px 12px rgba(0, 0, 0, 0.1);
    margin-bottom: 30px;
    width: 1050px; /* Fixed width */
    height: 400px; /* Fixed height */
    overflow: hidden; /* Prevents content from spilling out */
}

/* The description area inside the .top-section */
.description {
    max-height: 100%; /* Ensures it doesn’t overflow the section */
    overflow-y: auto; /* Adds a vertical scrollbar if the content exceeds the height */
    font-size: 18px;
}


/* Dish Image */
.dish-image img {
    width: 250px; /* Increased width of the image */
    height: 250px;
    margin-right: 20px; /* Adds space to the right of the image */
     border-radius: 50%;
    object-fit: cover;
    border: 5px solid #ddd;
    position: sticky;
    top: 25px;
    flex-shrink: 0;
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
}


        /* Navigation Buttons (1, 2, 3, 4, 5) */
        .nav-buttons {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        .nav-buttons button {
            background-color: #ff6600;
            color: white;
            font-size: 20px;
            padding: 12px 20px;
            border: none;
            border-radius: 50%;
            margin: 0 5px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .nav-buttons button:hover {
            background-color: #ff4500;
            transform: scale(1.1);
        }

        .nav-buttons button.active {
            background-color: #f44336;
            transform: scale(1.2);
        }

        /* Content Sections */
        .section {
            display: none;
        }

        .section.active {
            display: block;
        }

        /* Video Section */
        .video-container {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
        }

        .video-container iframe {
            width: 32%;
            height: 250px;
            border-radius: 12px;
            transition: box-shadow 0.3s ease-in-out, transform 0.3s ease-in-out;
        }

        .video-container iframe:hover {
            transform: scale(1.05);
            box-shadow: 0px 5px 12px rgba(0, 0, 0, 0.3);
        }

        /* Back Button */
        .back-button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #ff6600;
            color: white;
            border-radius: 20px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s ease-in-out;
            margin-top: 25px;
            font-size: 18px;
        }

        .back-button:hover {
            background-color: #ff4500;
        }
    </style>
</head>
<body>
<?php include "header.php"; ?>

<div class="container">
    <!-- Top Section (Photo + Description) -->
    <div class="top-section">
        <!-- Dish Image -->
        <div class="dish-image">
            <?php if (!empty($dish['photo_url'])): ?>
                <img src="<?php echo htmlspecialchars($dish['photo_url']); ?>" alt="Dish Image">
            <?php else: ?>
                <p>No image available</p>
            <?php endif; ?>
        </div>

        <!-- Description Section -->
        <div class="description">
            <h1><?php echo htmlspecialchars($dish['name']); ?></h1>
            <div id="section1" class="section active">
                <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($dish['description'])); ?></p>
            </div>
            <div id="section2" class="section">
                <p><strong>Preparation:</strong> <?php echo nl2br(htmlspecialchars($dish['how_to_cook'])); ?></p>
            </div>
            <div id="section3" class="section">
                <p><strong>Recipes:</strong> <?php echo nl2br(htmlspecialchars($dish['recipes'])); ?></p>
            </div>
            <div id="section4" class="section">
                <p><strong>Step-by-Step:</strong> <?php echo nl2br(htmlspecialchars($dish['step_by_step'])); ?></p>
            </div>
            <div id="section5" class="section">
                <p><strong>Plating:</strong> <?php echo nl2br(htmlspecialchars($dish['plating'] ?? 'No plating information available')); ?></p>
            </div>
        </div>
    </div>

    <!-- Navigation Buttons (1, 2, 3, 4, 5) -->
    <div class="nav-buttons">
        <button onclick="toggleSection(1)" class="active">1</button>
        <button onclick="toggleSection(2)">2</button>
        <button onclick="toggleSection(3)">3</button>
        <button onclick="toggleSection(4)">4</button>
        <button onclick="toggleSection(5)">5</button> <!-- Added this for Plating -->
    </div>

    <!-- Video Section (3 videos in a row) -->
    <div class="video-container">
        <?php
        $videos = [$dish['video_url_1'], $dish['video_url_2'], $dish['video_url_3']];
        foreach ($videos as $video) {
            if (!empty($video)) {
                $embedUrl = convertToEmbed($video);
                echo "<iframe src='$embedUrl' frameborder='0' allowfullscreen></iframe>";
            }
        }
        ?>
    </div>

    <!-- Back Button 
    <a href="dishes.php?main_course_id=<?php echo urlencode($dish['main_course_id']); ?>" class="back-button">Back to Dishes</a>-->
    </div>

<script>
    function toggleSection(sectionNumber) {
        const sections = document.querySelectorAll('.section');
        sections.forEach(function(section) {
            section.classList.remove('active');
        });

        const section = document.getElementById('section' + sectionNumber);
        if (section) {
            section.classList.add('active');
        }

        const buttons = document.querySelectorAll('.nav-buttons button');
        buttons.forEach(function(button) {
            button.classList.remove('active');
        });

        buttons[sectionNumber - 1].classList.add('active');
    }
</script>

<?php include "footer.php"; ?>

</body>
</html>
