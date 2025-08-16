<?php

session_start();
$user_id = $_SESSION['user_id'];

print_r($_POST);

// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "recipe_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input data
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $old_password = htmlspecialchars($_POST['old_password']);
    $new_password_one = htmlspecialchars($_POST['new_password_one']);
    $new_password_two = htmlspecialchars($_POST['new_password_two']);
    $birthday = htmlspecialchars($_POST['birthday']);
    $bio = htmlspecialchars($_POST['bio']);
    $user_type = "user";
    $country = htmlspecialchars($_POST['country']);
    $phone = htmlspecialchars($_POST['phone']);
    $photo = "";
    if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] == 0) {
        // File information
        $file_name = $_FILES["photo"]["name"];
        $file_tmp = $_FILES["photo"]["tmp_name"];
        $file_size = $_FILES["photo"]["size"];
        $file_type = $_FILES["photo"]["type"];

        // Define allowed file types
        $allowed_types = ["image/jpeg", "image/png", "image/gif"];
        $max_file_size = 5 * 1024 * 1024; // 5MB

        // Validate file type
        if (in_array($file_type, $allowed_types)) {
            // Validate file size
            if ($file_size <= $max_file_size) {
                // Define the upload directory
                $upload_dir = "uploads/";

                // Create the directory if it doesn't exist
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                // Generate a unique file name to avoid overwriting
                $file_name_unique = uniqid() . "_" . basename($file_name);

                // Move the uploaded file to the desired directory
                if (move_uploaded_file($file_tmp, $upload_dir . $file_name_unique)) {
                    // echo "File uploaded successfully!";
                    // echo "<br>File path: " . $upload_dir . $file_name_unique;
                    $photo = $file_name_unique;

                } else {
                    echo "Error: Failed to move the uploaded file.";
                }
            } else {
                echo "Error: File size exceeds the maximum allowed size (5MB).";
            }
        } else {
            echo "Error: Only JPEG, PNG, and GIF files are allowed.";
        }
    } else {
        echo "Error: No file uploaded or an error occurred during upload.";
    }


    // Prepare and bind
    $stmt = $conn->prepare("UPDATE users SET name=?, email=?,  password=?, user_type=? ,bio=? , birthday=? , country=? , phone=? , photo=? where id=?");
    $stmt->bind_param("ssssssssss", $name, $email, $old_password, $user_type, $bio,$birthday , $country, $phone, $photo, $user_id);


    // Execute the statement
    if ($stmt->execute()) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
}

$conn->close();
header("location: ./userprofiled.php ");
?>