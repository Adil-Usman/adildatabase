<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Code Submission</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, #f3e8ff, #e4d4ff);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
        position: relative;
    }

    .shape {
        position: absolute;
        opacity: 0.18;
        z-index: 0;
        animation: float 12s infinite ease-in-out alternate;
    }

    .circle {
        background-color: #ff5c8d;
        border-radius: 50%;
    }

    .square {
        background-color: #4fd1c5;
    }

    .triangle {
        width: 0;
        height: 0;
        border-left: 60px solid transparent;
        border-right: 60px solid transparent;
        border-bottom: 105px solid #ffd700;
    }

    .star {
        color: #7b69c6;
        font-size: 180px;
    }

    @keyframes float {
        0% {
            transform: translateY(0px) rotate(0deg);
        }

        100% {
            transform: translateY(-30px) rotate(360deg);
        }
    }

    .message-box {
        background: #ffffff;
        border: 2px solid #a678f3;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        text-align: center;
        z-index: 1;
        position: relative;
        animation: fadeIn 0.8s ease;
    }

    .message-box p {
        font-size: 18px;
        color: #4b2b7f;
        margin-bottom: 15px;
    }

    .message-box a {
        display: inline-block;
        text-decoration: none;
        background-color: #a678f3;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        transition: background 0.3s ease;
    }

    .message-box a:hover {
        background-color: #8c5bd9;
    }

    .emoji {
        font-size: 28px;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: scale(0.9);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }
    </style>
</head>

<body>

    <!-- Background Shapes (3x larger) -->
    <div class="shape circle" style="width: 240px; height: 240px; top: 10%; left: 15%; animation-delay: 0s;"></div>
    <div class="shape circle" style="width: 120px; height: 120px; top: 80%; left: 60%; animation-delay: 2s;"></div>
    <div class="shape square" style="width: 180px; height: 180px; top: 25%; right: 10%; animation-delay: 1s;"></div>
    <div class="shape square" style="width: 90px; height: 90px; top: 70%; left: 25%; animation-delay: 3s;"></div>
    <div class="shape triangle" style="top: 60%; left: 75%; animation-delay: 4s;"></div>
    <div class="shape triangle" style="top: 15%; right: 15%; animation-delay: 5s;"></div>
    <div class="shape star" style="top: 10%; left: 50%; animation-delay: 1.5s;">★</div>
    <div class="shape star" style="top: 50%; right: 30%; font-size: 300px; animation-delay: 2.5s;">★</div>

    <div class="message-box">
        <?php
        if (isset($_POST['code']) && isset($_POST['link'])) {
            $code = mysqli_real_escape_string($conn, $_POST['code']);
            $link = mysqli_real_escape_string($conn, $_POST['link']);

            $check = mysqli_query($conn, "SELECT * FROM codes WHERE code = '$code'");
            if (mysqli_num_rows($check) > 0) {
                echo "<p class='emoji'>❗</p><p><strong>Code already exists.</strong></p><a href='admin.php'>Go Back</a>";
            } else {
                $sql = "INSERT INTO codes (code, link) VALUES ('$code', '$link')";
                if (mysqli_query($conn, $sql)) {
                    echo "<p class='emoji'>✅</p><p><strong>Code saved successfully!</strong></p><a href='admin.php'>Add Another</a>";
                } else {
                    echo "<p class='emoji'>❌</p><p>Error: " . mysqli_error($conn) . "</p>";
                }
            }
        } else {
            echo "<p class='emoji'>⚠️</p><p><strong>Missing data.</strong></p>";
        }
        ?>
    </div>

</body>

</html>