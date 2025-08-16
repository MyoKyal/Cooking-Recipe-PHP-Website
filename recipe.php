<?php
// session_destroy();
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

$recipeName = isset($_GET['name']) ? $conn->real_escape_string($_GET['name']) : '';


$sql = "SELECT * FROM recipes_testing WHERE name='$recipeName'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

$isLoggedIn = isset($_SESSION['user_id']);
//$userID = $isLoggedIn ? $_SESSION['user_id'] : null;
if($isLoggedIn){
    $userID = $_SESSION['user_id'];
}
else{
    $userID = null;
}
$recipeID = $row['id'];


$isFav = false;
if ($isLoggedIn) {
    $favSql = "SELECT * FROM favourite WHERE userID = ? AND recipeID = ?";
    $stmt = $conn->prepare($favSql);
    $stmt->bind_param("ii", $userID, $recipeID);
    $stmt->execute();
    $favResult = $stmt->get_result();
    $isFav = $favResult->num_rows > 0;
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($row['name']); ?></title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- CSS -->
    <link rel="stylesheet" href="css/headerHome.css">
    <link rel="stylesheet" href="css/recipe.css">
</head>

<body>
    <?php include "header.php"; ?>
    <section class="recipe">
        <div class="recipe-container">
            <h1><?php echo htmlspecialchars($row['name']); ?>
                  
            </h1>
            <div class="recipeInfo"><?php echo htmlspecialchars($row['description']); ?></div>

            <?php
            
            $youtubeUrl = htmlspecialchars($row['link']);
            preg_match('/(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $youtubeUrl, $matches);
            $videoId = $matches[1] ?? null;
            if ($videoId) {
                echo "<div class='video'>";
                echo "<iframe width='800' height='400' src='https://www.youtube.com/embed/$videoId?autoplay=1&loop=1'></iframe>";
                echo "</div>";
            }
            ?>

            <div class="rating">
                <p>Add to Favourite:</p>
                <div class="addFav" data-recipe="<?php echo $recipeID; ?>" data-logged-in="<?php echo $isLoggedIn ? 'true' : 'false'; ?>">
                    <i id="fav-icon" class="<?php echo $isFav ? 'fas' : 'far'; ?> fa-heart"></i>
                </div>
            </div>

            <div class="chefInfo">
                <p><?php echo htmlspecialchars($row['ChefName']); ?></p>
            </div>

            <div class="requirement">
                <h2>Requirements</h2>
                <p class="req"><?php echo nl2br(htmlspecialchars($row['requirements'])); ?></p>
            </div>
        </div>
    </section>

    <?php include "footer.php"; ?>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelector(".addFav").addEventListener("click", function() {
            let isLoggedIn = this.getAttribute("data-logged-in") == "true";
            if (!isLoggedIn) {
                alert("You need to log in first!");
                return;
            }

            let recipeID = this.getAttribute("data-recipe");
            let favIcon = document.getElementById("fav-icon");

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "add_favorite.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onload = function() {
                if (xhr.status === 200) {
                    if (xhr.responseText === "added") {
                        favIcon.classList.remove("far");
                        favIcon.classList.add("fas");
                    } else if (xhr.responseText === "removed") {
                        favIcon.classList.remove("fas");
                        favIcon.classList.add("far");
                    }
                }
            };
            xhr.send("recipeID=" + recipeID);
        });
    });
    </script>
    <script src="js/script.js" differ></script>

</body>

</html>

<?php $conn->close(); ?>