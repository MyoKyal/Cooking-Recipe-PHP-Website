
<?php
$servername = "localhost"; // Change if needed
$username = "root"; // Change if needed
$password = ""; // Change if needed
$dbname = "recipe_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch recipes from the database
$sql = "SELECT * FROM recipes_testing"; // Adjust table name if different
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="css/headerHome.css">
    <link rel="stylesheet" href="css/explore.css">
</head>

<body>
    <?php include "header.php"; ?>

    <section class="searchMenu">
        <div class="search-container">
            <input type="text" class="search-input" id="search-input" placeholder="Search by name, type, country, or time">
            <button type="button" class="search-btn" id="search-btn"><i class="fa-solid fa-magnifying-glass"></i></button>
        </div>

        <!-- Filter Dropdowns -->
        <div class="menu">
            <div class="item">
                <label for="type-filter">Type:</label>
                <select id="type-filter" class="filter-select">
                    <option value="">All</option>
                    <option value="Fast">Fast</option>
                    <option value="Sweet">Sweet</option>
                    <option value="Hot">Hot</option>
                    <option value="Drink">Drink</option>
                    <option value="Soup">Soup</option>
                </select>
            </div>
            <div class="item">
                <label for="country-filter">Country:</label>
                <select id="country-filter" class="filter-select">
                    <option value="">All</option>
                    <option value="American">American</option>
                    <option value="Myanmar">Myanmar</option>
                    <option value="Thai">Thai</option>
                    <option value="Japanese">Japanese</option>
                    <option value="Chinese">Chinese</option>
                    <option value="French">French</option>
                    <option value="Italian">Italian</option>
                </select>
            </div>
        </div>
    </section>

    <section class="cards">
        <div class="box-container" id="cards-container">
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<form action='recipe.php' method='GET' enctype='multipart/form-data' class='formt'>"; // Added form here
                    echo '<div class="box" data-name="' . htmlspecialchars($row['name']) . '" data-type="' . htmlspecialchars($row['type']) . '" data-country="' . htmlspecialchars($row['country']) . '" data-time="' . htmlspecialchars($row['time']) . '">';
                    echo '<img src="homeimage/' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['name']) . '">';
                    echo '<div class="content">';
                    echo '<h3><i class="fa-solid fa-utensils"></i> ' . htmlspecialchars($row['name']) . '</h3>';
                    echo '<p class="type">Type: ' . htmlspecialchars($row['type']) . '</p>';
                    echo '<p class="country">Country: ' . htmlspecialchars($row['country']) . '</p>';
                    echo '<div class="price">Time: <span>' . htmlspecialchars($row['time']) . ' mins</span></div>';
                    echo "<button type='submit' class='btn' name='name' value='" . htmlspecialchars($row['name']) . "'>View Recipe</button>";
                    echo '</div>';
                    echo '</div>';
                    echo "</form>";
                }
            } else {
                echo '<p>No recipes found.</p>';
            }
            ?>
        </div>
    </section>

    <?php include "footer.php"; ?>
    <script src="js/explore.js"></script>
    <script src="js/script.js" differ></script>
</body>

</html>

<?php $conn->close(); ?>
