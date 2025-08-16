<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "recipe_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die("Please log in first!");
}
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
// Get the level_id from the query string
$level_id = isset($_GET['level_id']) ? (int)$_GET['level_id'] : 1;

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate the level_id
    $valid_levels = [1, 2, 3]; // Assuming 1 = Beginner, 2 = Intermediate, 3 = Advanced
    if ($level_id == 1){
        $course = "Basic";
    } elseif ($level_id == 2){
        $course = "Intermediate";
    } elseif($level_id==3){
        $course = "Advance";
    }
    if (!in_array($level_id, $valid_levels)) {
        echo "Invalid level.";
        exit();
    }

    // Get uploaded video file name
    $video = $_FILES['video']['name'];
    $target_dir = "Admin/uploads/videos/"; // Directory to store the video
    $target_file = $target_dir . basename($video);
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Validate file type
    if ($file_type != "mp4") {
        echo "Only MP4 files are allowed.";
        exit();
    }

    // Move file to uploads folder
    if (move_uploaded_file($_FILES["video"]["tmp_name"], $target_file)) {
        // Store video details in database with level_id
        $sql = "INSERT INTO submissions (user_id,user_name, course_id, course, video_path) VALUES ('$user_id', '$user_name', '$level_id','$course', '$target_file')";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Video uploaded successfully. Awaiting admin review.'); window.location.href='userprofiled.php'</script>";
            
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "Error uploading file.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Video</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        /* Basic Reset and Body Styling */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f0f0f0;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            background-color: white;
            width: 100%;
            max-width: 1200px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .info-section, .form-section {
            width: 48%;
            padding: 30px;
        }
        .info-section {
            background-color:#ff6600;
            color: white;
            border-radius: 8px;
        }
        .info-section h2 {
            font-size: 1.8em;
            margin-bottom: 15px;
        }
        .info-section p {
            font-size: 1.1em;
            line-height: 1.6;
        }
        .info-section ul {
            list-style-type: none;
            padding: 0;
        }
        .info-section ul li {
            margin: 10px 0;
            font-size: 1.1em;
        }
        .form-section h2 {
            font-size: 1.8em;
            margin-bottom: 20px;
            color: #333;
        }
        .form-section input[type="file"] {
            width: 100%;
            padding: 12px;
            margin: 15px 0;
            background-color: #f9f9f9;
            border: 2px solid #ccc;
            border-radius: 8px;
        }
        .form-section button {
            padding: 12px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .form-section button:hover {
            background-color: #218838;
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            .info-section, .form-section {
                width: 100%;
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <!-- Info Section -->
        <div class="info-section">
            <h2>Get Your Certificate</h2>
            <p>By completing the video submission for this course, you'll be eligible to receive a certificate once your submission is reviewed by an admin.</p>
            <p>The certificates are awarded based on your performance and completion of all course activities.</p>
            <h3>Certificate Level</h3>
            <p>Your certificate will be awarded based on the course level you've chosen.</p>
        </div>

        <!-- Form Section -->
        <div class="form-section">
            <h2>Submit Your Video</h2>
            <form method="post" enctype="multipart/form-data">
                <label for="video">Upload Your Video (MP4 only)</label>
                <input type="file" name="video" id="video" required>

                <button type="submit">Submit Video</button>
            </form>
        </div>
    </div>

</body>
</html>