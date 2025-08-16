<?php
include 'config.php';
session_start();
if(isset($_SESSION['user_id'])){
    header('location: /cook/cookingPhp/userprofiled.php');
}
if (isset($_GET['redirect'])){
    $_SESSION['redirect_to'] = $_GET['redirect'];
}
if(isset($_POST['submit'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']); 

    $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE name='$name' AND email = '$email' AND password = '$pass'") or die('Query Failed');

    if(mysqli_num_rows($select_users) > 0){
       $row = mysqli_fetch_assoc($select_users);
       if($row['user_type'] == 'admin'){
        $_SESSION['admin_name'] = $row['name'];
        $_SESSION['admin_email'] = $row['email'];
        $_SESSION['admin_id'] = $row['id'];
        header('location:Admin/adminmain.php');
        exit();
       } elseif($row['user_type'] == 'user'){
        $_SESSION['user_name'] = $row['name'];
        $_SESSION['user_email'] = $row['email'];
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['password'] = $row['password'];
        $_SESSION['user_placement'] = $row['placement'];
        $_SESSION['user_level'] = $row['level'];
        $redirect_to = isset($_SESSION['redirect_to']) ? $_SESSION['redirect_to']: 'home.php';
        
        unset($_SESSION['redirect_to']);
        header('location:'.$redirect_to);
        exit();
       }
    }
    else{
        $message[] = 'Incorrect email or password!';
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

<!--font awesome-->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<!--CSS-->
<link rel="stylesheet" href="css/style.css">

</head>
<body>
    <?php
        if(isset($message)){
            foreach($message as $message)
            echo ' 
        <div class="message">
        <span>'.$message.'</span>
        <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
         </div>';
        }
    ?>


    <div class="form-container">
        <form action="" method="post">
            <!--login form-->
            <h3>Login Now</h3>
            <input type="text" name="name" placeholder="Enter your name" class="box" required>
            <input type="email" name="email" placeholder="Enter your email" class="box" required>
            <input type="password" name="password" placeholder="Enter your password" class="box" required>
            
            <input type="submit" name="submit" value="login now" class="btn">
            <p>Don't have an account? <a href="register.php">Register</a></p>
        </form>
    </div>


</body>
</html>