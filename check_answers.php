<?php
// Database connection
session_start();
require "connection.php";
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];
$user_password = $_SESSION['password'];
$user_level = $_SESSION['user_level'];
// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $userAnswers = $_POST['answers'];
    $score = 0;
    $user_level = 0;
    $level;
    $totalQuestions = count($userAnswers);

    foreach ($userAnswers as $questionId => $userOption) {
        // Fetch the correct answer from the database
        $stmt = $conn->prepare("SELECT correct_option FROM quiz_questions WHERE id = :id");
        $stmt->execute([':id' => $questionId]);
        $correctOption = $stmt->fetchColumn();

        if ($correctOption == $userOption) {
            $score++;
        }
    }

    // Calculate the percentage score
    $percentage = ($score / $totalQuestions) * 100;
    $incorrectAnswers = $totalQuestions - $score;

    // Determine the candidate's user_level
    if ($percentage >= 80) {
        $user_level =3;
        $level = "Advance";
        // $user_level = "Advanced";
        $message = "🎉 Congratulations! You have demonstrated an excellent understanding of the subject.";
        $color = "#28a745"; // Green
    } elseif ($percentage >= 50) {
        $user_level = 2;
        $level = "Intermediate";
        // $user_level = "Intermediate";
        $message = "👏 Good job! You have a solid understanding but there's room for improvement.";
        $color = "#ffc107"; // Yellow
    } else {
        $user_level = 1;
        $level = "Basic";
        // $user_level = "Basic";
        $message = "💡 Keep learning! It's a great start, but you'll need to work more on this subject.";
        $color = "#dc3545"; // Red
    }
    if (!empty($user_id)) {
        $updateStmt = $conn->prepare("UPDATE users SET placement = :done WHERE id = :user_id");
        $updateStmt->execute([':user_id' => $user_id, ':done' => 1]);
        $updateStmt = $conn->prepare("UPDATE users SET level = :user_level WHERE id = :user_id");
        $updateStmt->execute([':user_id' => $user_id, ':user_level'=> $user_level]);
        session_destroy();
        session_start();
        $_SESSION['user_id'] =   $user_id;
        $_SESSION['user_name'] = $user_name;
        $_SESSION['user_email'] = $user_email;
        $_SESSION['password'] = $user_password;
        $_SESSION['user_placement'] = 1;
        $_SESSION['user_level'] = $user_level;

    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Results</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }
        .container {
            text-align: center;
            margin: 50px auto;
            max-width: 700px;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            color: #333;
        }
        h2 {
            font-size: 1.8em;
            margin: 10px 0;
            color: <?php echo $color; ?>;
        }
        p {
            font-size: 1em;
            color: #555;
        }
        .chart-container {
            margin: 30px auto;
            max-width: 400px;
        }
        .result-summary {
            margin-top: 20px;
            text-align: left;
            padding: 15px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .result-summary ul {
            list-style-type: none;
            padding: 0;
        }
        .result-summary li {
            font-size: 1.1em;
            margin: 5px 0;
        }
    </style>
    <link rel="stylesheet" href="css/headerHome.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>
<body>
    <?php include "header.php"; ?>
    <div class="container">
        <h1>Your Quiz Results</h1>
        <h1><?php echo $user_name;?></h1>
        <h2><?php echo $level; ?> level</h2>

        <div class="chart-container">
            <canvas id="resultChart"></canvas>
        </div>
        <div class="result-summary">
            <h3>Summary:</h3>
            <ul>
                <li><strong>Total Questions:</strong> <?php echo $totalQuestions; ?></li>
                <li><strong>Correct Answers:</strong> <?php echo $score; ?></li>
                <li><strong>Incorrect Answers:</strong> <?php echo $incorrectAnswers; ?></li>
                <li><strong>Percentage:</strong> <?php echo number_format($percentage, 2); ?>%</li>
            </ul>
        </div>
        <div style="text-align: center; margin-bottom: 20px;">
            <a href="select_level.php" class="btn">See Your Courses</a>
        </div>

    </div>

        



    <script>
        const ctx = document.getElementById('resultChart').getContext('2d');
        const resultChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Correct Answers', 'Incorrect Answers'],
                datasets: [{
                    data: [<?php echo $score; ?>, <?php echo $incorrectAnswers; ?>],
                    backgroundColor: ['#28a745', '#dc3545'],
                    hoverOffset: 4
                }]
            },
            options: {
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        let navbar = document.querySelector('.header .navbar');
let accountBox = document.querySelector('.header .account-box');
let videoBtn=document.querySelectorAll('.vid-btn');// 5 .vid-btn

document.querySelector('#menu-btn').onclick = () => {
    navbar.classList.toggle('active');
    accountBox.classList.remove('active');
}
document.querySelector('#user-btn').onclick = () => {
    accountBox.classList.toggle('active');
    navbar.classList.remove('active');
}

window.onscroll = () =>{
    navbar.classList.remove('active');
    accountBox.classList.remove('active');
}
videoBtn.forEach(btn => {
    btn.addEventListener('click', ()=>{
        document.querySelector('.controls .active').classList.remove('active');//the first one is not active anymore
        btn.classList.add('active'); //the one that was click,now is active
        let src= btn.getAttribute('data-src'); //getting the new one active src
        document.querySelector('#video-slider').src=src; // giving the new src to video-slider
    });
}); 
    </script>
    <?php include "footer.php";?>
</body>
</html>
