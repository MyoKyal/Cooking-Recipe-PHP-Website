<?php
include 'config.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();

if (!isset($_SESSION['user_id'])) {
    exit("not_logged_in");
}


$userID = $_SESSION['user_id'];
$recipeID = isset($_POST['recipeID']) ? intval($_POST['recipeID']) : 0;

if ($recipeID === 0) {
    exit("error");
}

// Check if the recipe is already in favourites
$checkSql = "SELECT * FROM favourite WHERE userID = ? AND recipeID = ?";
$stmt = $conn->prepare($checkSql);
$stmt->bind_param("ii", $userID, $recipeID);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Remove from favourites
    $deleteSql = "DELETE FROM favourite WHERE userID = ? AND recipeID = ?";
    $stmt = $conn->prepare($deleteSql);
    $stmt->bind_param("ii", $userID, $recipeID);
    $stmt->execute();
    exit("removed");
} else {
    // Add to favourites
    $insertSql = "INSERT INTO favourite (userID, recipeID) VALUES (?, ?)";
    $stmt = $conn->prepare($insertSql);
    $stmt->bind_param("ii", $userID, $recipeID);
    $stmt->execute();
    exit("added");
}

$stmt->close();
$conn->close();
}
?>
