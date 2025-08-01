<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<?php
include 'db.php';

// Auto-generate next serial code (C1000, C1001, etc.)
function getNextSerial($conn) {
    $query = "SELECT code FROM codes WHERE code LIKE 'C%' ORDER BY id DESC LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $last = mysqli_fetch_assoc($result)['code'];
        $num = intval(substr($last, 1)); // Remove 'C' and convert to number
        return 'C' . ($num + 1);
    } else {
        return 'C1000'; // First code if table is empty
    }
}

$nextCode = getNextSerial($conn);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Admin Panel | Adil Usman</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />

    <script defer src="auth.js"></script>
    <script>
    protectAdmin();
    </script>

    <style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Inter', sans-serif;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(145deg, #d4c1f0, #c7b8ff);
        overflow: hidden;
        position: relative;
        color: #333;
    }

    .shape {
        position: absolute;
        opacity: 0.15;
        z-index: 0;
        animation: float 12s ease-in-out infinite alternate;
        filter: drop-shadow(0 0 2px rgba(0, 0, 0, 0.1));
    }

    .circle {
        border-radius: 50%;
    }

    .triangle {
        width: 0;
        height: 0;
        background: transparent;
        border-left-style: solid;
        border-right-style: solid;
        border-bottom-style: solid;
    }

    .star {
        user-select: none;
        pointer-events: none;
        text-shadow: 0 0 5px;
        animation-duration: 15s;
        font-weight: 900;
    }

    /* Sizes */
    .size-xs {
        width: 20px;
        height: 20px;
    }

    .size-sm {
        width: 40px;
        height: 40px;
    }

    .size-md {
        width: 80px;
        height: 80px;
    }

    .size-lg {
        width: 120px;
        height: 120px;
    }

    .size-xl {
        width: 160px;
        height: 160px;
    }

    /* Triangle sizes */
    .triangle.size-xs {
        border-left-width: 7px;
        border-right-width: 7px;
        border-bottom-width: 12px;
    }

    .triangle.size-sm {
        border-left-width: 12px;
        border-right-width: 12px;
        border-bottom-width: 20px;
    }

    .triangle.size-md {
        border-left-width: 20px;
        border-right-width: 20px;
        border-bottom-width: 35px;
    }

    .triangle.size-lg {
        border-left-width: 30px;
        border-right-width: 30px;
        border-bottom-width: 50px;
    }

    .triangle.size-xl {
        border-left-width: 45px;
        border-right-width: 45px;
        border-bottom-width: 75px;
    }

    @keyframes float {
        0% {
            transform: translateY(0) rotate(0deg);
            opacity: 0.15;
        }

        50% {
            opacity: 0.25;
        }

        100% {
            transform: translateY(-25px) rotate(360deg);
            opacity: 0.15;
        }
    }

    .container {
        position: relative;
        background-color: #ffffff;
        padding: 32px;
        border-radius: 12px;
        width: 100%;
        max-width: 440px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        z-index: 10;
    }

    h2 {
        text-align: center;
        font-size: 22px;
        font-weight: 600;
        margin-bottom: 24px;
        color: #222;
    }

    form {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    input[type="text"],
    input[type="url"] {
        padding: 10px 12px;
        border: 1px solid #ced4da;
        border-radius: 6px;
        font-size: 15px;
        background-color: #f8f9fa;
        transition: border-color 0.2s ease;
    }

    input:focus {
        border-color: #7b69c6;
        outline: none;
    }

    .code-row {
        display: flex;
        gap: 10px;
    }

    .code-row input {
        flex: 1;
    }

    .generate-btn {
        background-color: #03c4a1;
        color: white;
        border: none;
        padding: 10px 12px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
    }

    .generate-btn:hover {
        background-color: #029982;
    }

    button[type="submit"] {
        padding: 10px 12px;
        background-color: #7b69c6;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 15px;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    button[type="submit"]:hover {
        background-color: #624eb7;
    }

    .btn-group {
        display: flex;
        gap: 12px;
        margin-top: 20px;
        justify-content: space-between;
    }

    .btn-group a {
        flex: 1;
        text-decoration: none;
    }

    .btn-secondary,
    .btn-danger {
        width: 100%;
        padding: 10px;
        font-size: 14px;
        font-weight: 500;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    .btn-secondary {
        background-color: #03e99cff;
        color: #333;
    }

    .btn-secondary:hover {
        background-color: #ced4da;
    }

    .btn-danger {
        background-color: #e03131;
        color: white;
    }

    .btn-danger:hover {
        background-color: #c92a2a;
    }
    </style>
</head>

<body>
    <?php
    // Yellow, Green, Purple color palette with some shades & transparency
    $colorPalette = [
        '#f9d71ccc', // bright yellow
        '#e6d811cc',
        '#c7c017cc',
        '#a8b913cc',
        '#8cae0dcc',

        '#3ea745cc', // bright green
        '#2e8f35cc',
        '#4ca647cc',
        '#60bb59cc',
        '#5eb04bcc',

        '#6d50f6cc', // purple shades
        '#7b69c6cc',
        '#824dc9cc',
        '#9b7ef6cc',
        '#946dffcc',

        '#b49ff9cc',
        '#a87ff5cc',
        '#8e5ce1cc',
        '#7043d7cc',
        '#653cc5cc',
    ];

    $shapes = ['circle', 'square', 'triangle', 'star'];
    $sizes = ['size-xs', 'size-sm', 'size-md', 'size-lg', 'size-xl'];
    $numShapes = 20;

    $usedColors = [];

    function getUniqueColor(&$palette, &$usedColors) {
        $available = array_diff($palette, $usedColors);
        if (count($available) === 0) {
            $usedColors = [];
            $available = $palette;
        }
        $color = $available[array_rand($available)];
        $usedColors[] = $color;
        return $color;
    }

    for ($i = 0; $i < $numShapes; $i++) {
        $shape = $shapes[array_rand($shapes)];
        $size = $sizes[array_rand($sizes)];
        $top = rand(0, 90);
        $leftOrRight = rand(0, 1) ? 'left' : 'right';
        $leftRightValue = rand(0, 90);
        $animationDelay = rand(0, 10000) / 1000;

        $color = getUniqueColor($colorPalette, $usedColors);

        if ($shape === 'star') {
            $fontSizes = [20, 30, 40, 60, 90];
            $fontSize = $fontSizes[array_rand($fontSizes)];
            echo "<div class='shape star' style='top: {$top}%; {$leftOrRight}: {$leftRightValue}%; font-size: {$fontSize}px; animation-delay: {$animationDelay}s; color: {$color}; text-shadow: 0 0 8px {$color};'>★</div>";
        } elseif ($shape === 'triangle') {
            $borderSizes = [
                'size-xs' => [7, 12],
                'size-sm' => [12, 20],
                'size-md' => [20, 35],
                'size-lg' => [30, 50],
                'size-xl' => [45, 75],
            ];
            $borderLeftRight = $borderSizes[$size][0];
            $borderBottom = $borderSizes[$size][1];
            echo "<div class='shape triangle' style='top: {$top}%; {$leftOrRight}: {$leftRightValue}%; animation-delay: {$animationDelay}s; border-left: {$borderLeftRight}px solid transparent; border-right: {$borderLeftRight}px solid transparent; border-bottom: {$borderBottom}px solid {$color};'></div>";
        } else {
            $widthHeight = [
                'size-xs' => 20,
                'size-sm' => 40,
                'size-md' => 80,
                'size-lg' => 120,
                'size-xl' => 160,
            ];
            $wh = $widthHeight[$size];
            echo "<div class='shape {$shape}' style='top: {$top}%; {$leftOrRight}: {$leftRightValue}%; width: {$wh}px; height: {$wh}px; background-color: {$color}; animation-delay: {$animationDelay}s;'></div>";
        }
    }
    ?>

    <div class="container">
        <h2>Admin Panel</h2>

        <form action="save_code.php" method="POST">
            <div class="code-row">
                <input type="text" id="code" name="code" placeholder="Auto or manual code" required />
                <button type="button" class="generate-btn btn-success" onclick="generateCode()">Generate</button>
            </div>
            <input type="url" name="link" placeholder="Enter link" required />
            <button type="submit">Save Code</button>
        </form>

        <div class="btn-group">
            <a href="check.php"><button class="btn-secondary" type="button">User Panel</button></a>
            <button onclick="logout()" class="btn-danger" type="button">Logout</button>
        </div>
    </div>

    <script>
    function generateCode() {
        const nextCode = "<?php echo $nextCode; ?>";
        document.getElementById('code').value = nextCode;
    }
    </script>
</body>

</html>