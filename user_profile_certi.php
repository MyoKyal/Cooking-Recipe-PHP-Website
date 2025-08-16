<?php
session_start();


if (!isset($_SESSION['user_id'])) {
    echo "You need to be logged in to download your certificate.";
    exit;
}

include 'db.php'; 

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT certificate, mime_type, file_name FROM certificates WHERE user_id = :user_id");
$stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$certificate = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$certificate) {
    $message = "No certificate found for your profile. <br> Wait For Admin Approval.";
}


if (isset($_GET['download']) && $certificate) {
    header('Content-Description: File Transfer');
    header('Content-Type: ' . $certificate['mime_type']);
    header('Content-Disposition: attachment; filename="' . $certificate['file_name'] . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . strlen($certificate['certificate']));
    echo $certificate['certificate'];
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Download Certificate</title>
    <style>
        /* Background */
        body {
            background: white;
            color: white;
            font-family: "Poppins", sans-serif;
            margin: 0;
            padding: 0;
        }

        /* Container */
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 75vh;
        }

        /* Certificate Box */
        .certificate-box {
            background: #f64900;
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            max-width: 450px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        /* Heading */
        .certificate-box h2 {
            font-size: 26px;
            margin-bottom: 12px;
        }

        /* Message */
        .certificate-box p {
            font-size: 17px;
            margin-bottom: 20px;
        }

        /* Error Message */
        .error {
            color:#ffb700;
            font-weight: bold;
        }

        /* Button */
        .btn {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            background: yellow;
            color: white;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s ease-in-out;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        /* Button Hover */
        .btn:hover {
            background: #ffb700;
            transform: scale(1.07);
        }

        /* Responsive */
        @media (max-width: 600px) {
            .certificate-box {
                width: 90%;
                padding: 20px;
            }
        }
    </style>

<link rel="stylesheet" href="css/headerHome.css">
<link rel="stylesheet" href="css/recipe.css">
</head>
<body>

<?php include 'header.php'; ?>

<div class="container">
    <div class="certificate-box">
        <h2>Your Certificate</h2>
        <?php
            

        if (isset($message)) {
            echo '<p class="error">' . $message . '</p>';
        } else {
            echo '<p>Click the button below to download your certificate.</p>';
            echo '<a href="?download=1" class="btn">Download Certificate</a>';
        }
   
        ?>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
