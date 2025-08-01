<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<?php
session_start();
include 'db.php';

// OPTIONAL: Force login check
// if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
//     header("Location: login.html");
//     exit;
// }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        height: 100vh;
        background: linear-gradient(to right, #d9f6ff, #d5e9ff);
        font-family: 'Inter', sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
    }

    .container {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(10px);
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        text-align: center;
        width: 90%;
        max-width: 400px;
        animation: fadeIn 0.8s ease;
    }

    h2 {
        font-size: 26px;
        margin-bottom: 20px;
        color: #2c3e50;
    }

    input {
        padding: 12px 16px;
        width: 100%;
        border-radius: 10px;
        border: 1px solid #ccc;
        margin-bottom: 20px;
        font-size: 16px;
    }

    button {
        padding: 12px 20px;
        width: 100%;
        background-color: #2d4aeb;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    button:hover {
        background-color: #1c3dd7;
    }

    .result {
        margin-top: 30px;
        font-size: 16px;
        animation: fadeIn 0.5s ease;
    }

    .result a {
        color: #2d4aeb;
        font-weight: bold;
        text-decoration: none;
    }

    .result a:hover {
        text-decoration: underline;
    }

    .admin-button {
        background-color: #444;
        margin-top: 15px;
    }

    .admin-button:hover {
        background-color: #222;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    </style>
</head>

<body>
    <div class="container">
        <h2>🔑 Enter Your Code</h2>
        <form method="GET">
            <input type="text" name="code" placeholder="Enter your code" required />
            <button type="submit">Get Link</button>
        </form>

        <?php
        if (isset($_GET['code'])) {
            $code = mysqli_real_escape_string($conn, $_GET['code']);
            $query = "SELECT link FROM codes WHERE code = '$code'";
            $result = mysqli_query($conn, $query);

            echo "<div class='result'>";
            if (mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                echo "✅ Your link: <a href='" . $row['link'] . "' target='_blank'>" . $row['link'] . "</a>";
            } else {
                echo "<span style='color:red;'>❌ Invalid code.</span>";
            }
            echo "</div>";
        }
        ?>

        <!-- Admin Panel Button -->
        <form action="index.php" method="post">
            <button type="submit" class="admin-button">Go to Admin Panel</button>
        </form>
    </div>
</body>

</html>