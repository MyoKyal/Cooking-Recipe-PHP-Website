<!--Website: wwww.codingdung.com-->
<?php

session_start();
if (!isset($_SESSION['user_id'])) {
    header("location: /COOKFINAl/COOK/cookingPhp/login.php");
}
include 'config.php';
$user_id = $_SESSION['user_id'];
$select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE id='$user_id'") or die('Query Failed');
if (mysqli_num_rows($select_users) > 0) {
    $row = mysqli_fetch_assoc($select_users);
}

$query = "
    SELECT R.name, R.ChefName, R.image 
    FROM recipes_testing R 
    JOIN favourite f ON f.recipeID = R.id 
    WHERE f.userID = '$user_id';
";
$favourites = mysqli_query($conn, $query) or die('Query Failed');
if (mysqli_num_rows($favourites) > 0) {
    $favs = [];
    while ($fav_row = mysqli_fetch_assoc($favourites)) {
        $favs[] = $fav_row;
    }
} else {
    $favs = [];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Profile Template</title>
    <link rel="stylesheet" href="./css/styler.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container light-style flex-grow-1 container-p-y">

        <h4 class="font-weight-bold py-3 mb-4">Account settings
        </h4>
        <div class="carde overflow-hidden">
            <div class="row no-gutters row-bordered row-border-light">
                <div class="col-md-3 pt-0">
                    <div class="list-group list-group-flush account-settings-links ">
                        <a class="list-group-item list-group-item-action active " data-toggle="list"
                            href="#account-general">General</a>
                            <a class="list-group-item " style="text-decoration: none;" href="user_profile_certi.php">Get Certificate</a>                        

                            <a class="list-group-item list-group-item-action " data-toggle="list"href="#account-favourite">My Favourites</a>
                        <a class="list-group-item list-group-item-action " data-toggle="list"
                            href="#account-change-password">Change password</a>
                        <a class="list-group-item list-group-item-action " data-toggle="list"
                            href="#account-info">Info</a>
                        <a class="list-group-item " style="text-decoration: none;" href="home.php">Back Home</a>

                        <a class="list-group-item text-danger" style="text-decoration: none;" href="logout.php">Logout</a>
                    </div>
                </div>
                <div class="col-md-9">
                    <form action="./test.php" method="POST" enctype="multipart/form-data">

                    <div class="tab-content">
                            <div class="tab-pane fade active show" id="account-general">
                                <div class="card-body media align-items-center">
                                    <img src="./uploads/<?= $row['photo']; ?>" alt
                                        class="d-block ui-w-80" height=100px width=100px>
                                    <div class="media-body ml-4">
                                        <label class="btn btn-outline-primary" for="photo">Choose a photo:</label> &nbsp;
                                        <input type="file" id="photo" class="account-settings-fileinput" name="photo" accept="image/*">
                                    </div>
                                </div>
                                <hr class="border-light m-0">
                                <div class="card-body">
                                    <div class="form-group">
                                        <label class="form-label">Username</label>
                                        <input type="text" name="name" class="form-control mb-1" value="<?= $row['name'] ?>">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">E-mail</label>
                                        <input type="text" name="email" class="form-control mb-1" value="<?= $row['email'] ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="account-change-password">
                                <div class="card-body pb-2">
                                    <div class="form-group">
                                        <label class="form-label">Current password</label>
                                        <input type="password" name="old_password" class="form-control" value="<?= $row['password'] ?>">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">New password</label>
                                        <input type="password" name="new_password_one" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Repeat new password</label>
                                        <input type="password" name="new_password_two" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="account-favourite">
                                <style>
                                    /* Custom Styles */
                                    .card {
                                        transition: transform 0.3s ease, box-shadow 0.3s ease;
                        
                                    }

                                    .card:hover {
                                        transform: translateY(-10px);
                                        box-shadow: 0 14px 16px rgba(0, 0, 0, 0.2);
                                    }

                                    .card-icon {
                                        font-size: 40px;
                                        margin-bottom: 15px;
                                    }

                                    .card-title {
                                        font-size: 32px;
                                        color: #333;
                                        margin-bottom: 10px;
                                    }

                                    .card-description {
                                        font-size: 18px;
                                        color: orangered;
                                    }

                                    
                                </style>
                                </head>

                                <body>
                                    <div class="container py-5">
                                        <div class="row row-cols-1 row-cols-md-3 g-4">
                                            <!-- Card 1 -->

                                            <?php if (isset($favs)) {
                                                foreach ($favs as $fav) {; ?>

                                                    <a href="./recipe.php?name=<?= $fav['name']?>" style='text-decoration: none';><div class="col">
                                                        <div class="card h-100 text-center p-4">
                                                            <div class="card-icon">
                                                                <img src="homeimage/<?= $fav['image'] ?>" width="80%" />
                                                            </div>
                                                            <h2 class="card-title"><?= $fav['name'] ?></h2>
                                                            <p class="card-description"><?= $fav['ChefName'] ?></p>
                                                        </div>
                                                     </div>
                                                    </a> 

                                            <?php }} else {?>
                                                <h1>There is nothing yet</h1>
                                            <?php } ?>


                                        </div>
                                    </div>
                            </div>
                        
                        <div class="tab-pane fade" id="account-taken-course">
                            <div class="card-body pb-2">

                                <div class="profile-content">
                                    <!-- <h2>View Courses</h2> -->
                                    <ul class="course-list">
                                        <?php
                                        $courses = [
                                            ["id" => 1 ,"name" => "Beginner"],
                                            ["id" => 2, "name" => "Intermediate"],
                                            ["id" => 3 ,"name" => "Advance"],

                                        ];
                                        ?>

                                    <?php foreach ($courses as $course) { ?>
                                    <?php if($course['id'] <= $row['level'] ){ ?>
                                            <a style='text-decoration: none; color:black;' href="./main_courses.php?level_id=<?=$course['id']?>"><li class='course-item'  >
                                            <h3><?= $course['name'] ?></h3>
                                            <div class='progress-container'>
                                            <!-- <span style="color: black; font-weight:600; padding-left:200px;" >View    Your     Course</span> -->
                                            <div class='progress-bar' style='background-color:white'><div class='progress-bar-inner' style='width: <?= $course['progress']?>%; height:100px '>
                                                <!-- <span style="color: white;" >View    Your     Course</span> -->
                                            </div>
                                            
                                            
                                            
                                            </div>
 
                                            </li>
                                            </a>
                                    <?php }} ?>
                                        
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="account-info">
                            <div class="card-body pb-2">
                                <div class="form-group">
                                    <label class="form-label">Bio</label>
                                    <textarea class="form-control"
                                        rows="5" name="bio">
                                    <?= $row['bio'] ?: "aaaabbbb" ?>
                                </textarea>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="bd">Birthday</label>
                                    <input id="bd" type="text" class="form-control" name="birthday" value=<?= $row['birthday']; ?>>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="country">Country</label>
                                    <input id="country" type="text" name="country" class="form-control" value="<?= $row['country']; ?>">
                                </div>
                            </div>
                            <hr class="border-light m-0">
                            <div class="card-body pb-2">
                                <h6 class="mb-4">Contacts</h6>
                                <div class="form-group">
                                    <label class="form-label">Phone</label>
                                    <input type="text" class="form-control" name="phone" value="<?= $row['phone'] ? $row['phone'] : "+95&nbsp;(123)&nbsp;4567891"; ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" value="<?= $row['email']; ?>">
                                </div>

                            </div>
                        </div>
                    </div> 
                        

                </div>
                <div class="text-right mt-3">
                    <button type="submit" class="btn btn-primary">Save changes</button>&nbsp;
                    <button type="button" class="btn btn-default">Cancel</button>
                </div>
                </form>
            </div>

        </div>
    </div>

    </div>
    <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.0/jquery.min.js" integrity="sha256-xNzN2a4ltkB44Mc/Jz3pT4iU1cmeR0FkXs4pru/JxaQ=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/js/bootstrap.bundle.min.js"></script>


    </script>
</body>

</html>