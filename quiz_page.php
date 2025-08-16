<?php
session_start();
// Database connection
require "connection.php";

// Fetch questions from the database
$stmt = $conn->query("SELECT * FROM quiz_questions");
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz</title>
    <link rel="stylesheet" href="css/style_for_quizz.css">
    <link rel="stylesheet" href="css/leave_page.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <!-- <link rel="stylesheet" href="css/headerHome.css"> -->

</head>

<body>

    <a href="coursemain.php" id="leavePageIcon" title="Leave the page">
        <i class="fas fa-sign-out-alt"></i>
    </a>
    <h1>Quiz</h1>


    <div class="slider-container">
        <form id="quizForm" action="check_answers.php" method="POST">
            <?php foreach ($questions as $index => $question): ?>
                <div class="form-slide <?php echo $index === 0 ? 'active' : ''; ?>"
                    id="question-<?php echo $question['id']; ?>">

                    <p><strong>
                            <?php echo htmlspecialchars($index + 1); ?>
                            .
                            <?php echo htmlspecialchars($question['question']); ?></strong></p>
                    <label>
                        <input type="radio" name="answers[<?php echo $question['id']; ?>]" value="1" required>
                        <?php echo htmlspecialchars($question['option_1']); ?>
                    </label><br>
                    <label>
                        <input type="radio" name="answers[<?php echo $question['id']; ?>]" value="2" required>
                        <?php echo htmlspecialchars($question['option_2']); ?>
                    </label><br>
                    <label>
                        <input type="radio" name="answers[<?php echo $question['id']; ?>]" value="3" required>
                        <?php echo htmlspecialchars($question['option_3']); ?>
                    </label><br>
                    <label>
                        <input type="radio" name="answers[<?php echo $question['id']; ?>]" value="4" required>
                        <?php echo htmlspecialchars($question['option_4']); ?>
                    </label><br>

                    <div class="button-container">
                        <?php if ($index > 0): ?>
                            <button type="button" class="back-btn" onclick="previousSlide(<?php echo $index; ?>)">Back</button>
                        <?php endif; ?>
                        <?php if ($index < count($questions) - 1): ?>
                            <button type="button" class="next-btn" onclick="nextSlide(<?php echo $index; ?>)">Next</button>
                        <?php else: ?>
                            <button type="submit" class="bt">Submit</button>
                        <?php endif; ?>


                    </div>

                </div>

            <?php endforeach; ?>
        </form>
    </div>

    <script src="js/script_for_quizz.js"></script>
    <script>document.getElementById('leavePageIcon').addEventListener('click', function (event) {
            const confirmLeave = confirm('Are you sure you want to leave the quiz? Your progress may be lost.');
            if (!confirmLeave) {
                event.preventDefault(); // Prevent navigation if the user cancels
            }
        });
    </script>
</body>

</html>