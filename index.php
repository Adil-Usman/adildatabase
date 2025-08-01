<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Login | Adil Usman Database</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
    /* (Your entire original CSS here, including forgot-password styles) */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body,
    html {
        height: 100%;
        font-family: 'Poppins', sans-serif;
        overflow: hidden;
    }

    body {
        background: linear-gradient(-45deg, #fbff00ff, #7104ffff, #7e64c5ff, #23a6d5);
        background-size: 400% 400%;
        animation: gradientBG 5s ease infinite;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
    }

    @keyframes gradientBG {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    .login-container {
        background: rgba(255, 255, 255, 0.35);
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        border-radius: 16px;
        border: 2px solid rgba(255, 255, 255, 0.6);
        padding: 40px 30px;
        width: 100%;
        max-width: 400px;
        box-shadow: 0 12px 40px rgba(255, 255, 255, 0.3);
        text-align: center;
    }

    h1 {
        font-size: 28px;
        margin-bottom: 8px;
        font-weight: 600;
        letter-spacing: 1px;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
    }

    h2 {
        font-size: 16px;
        font-weight: 400;
        margin-bottom: 30px;
        color: #f0f0f0cc;
    }

    label {
        display: block;
        font-weight: 500;
        margin-bottom: 6px;
        margin-top: 12px;
        text-align: left;
    }

    input[type="text"],
    input[type="password"],
    input[type="email"] {
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        border: none;
        margin-bottom: 10px;
        background: rgba(0, 0, 0, 0.7);
        color: orange;
        font-size: 15px;
        transition: background 0.3s ease;
        box-shadow: inset 1px 1px 4px rgba(255, 165, 0, 0.6);
    }

    input[type="text"]::placeholder,
    input[type="password"]::placeholder,
    input[type="email"]::placeholder {
        color: #ffb347;
        opacity: 0.8;
    }

    input[type="text"]:focus,
    input[type="password"]:focus,
    input[type="email"]:focus {
        background: rgba(0, 0, 0, 0.9);
        outline: none;
        box-shadow: 0 0 10px 3px rgba(255, 165, 0, 0.8);
        color: #fff;
    }

    .password-wrapper {
        position: relative;
    }

    .toggle-password {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        width: 24px;
        height: 24px;
        fill: orange;
        opacity: 0.7;
        transition: opacity 0.3s ease;
    }

    .toggle-password:hover {
        opacity: 1;
    }

    input[type="submit"] {
        width: 100%;
        padding: 12px;
        background-color: #ffffffcc;
        color: #222;
        border: none;
        border-radius: 8px;
        font-weight: 700;
        font-size: 16px;
        cursor: pointer;
        margin-top: 20px;
        transition: background-color 0.3s ease;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    input[type="submit"]:hover {
        background-color: #fff;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
    }

    .error-message {
        background-color: rgba(255, 70, 70, 0.15);
        color: #ff4444;
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 20px;
        font-size: 14px;
        box-shadow: 0 0 8px rgba(255, 68, 68, 0.6);
    }

    .success-message {
        background-color: rgba(70, 255, 70, 0.15);
        color: #228b22;
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 20px;
        font-size: 14px;
        box-shadow: 0 0 8px rgba(34, 139, 34, 0.6);
    }

    .forgot-password {
        margin-top: 10px;
        text-align: right;
    }

    .forgot-password a {
        color: #ffb347;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .forgot-password a:hover {
        text-decoration: underline;
    }
    </style>
</head>

<body>

    <div class="login-container">
        <h1>Adil Usman</h1>
        <h2>Database Login</h2>

        <?php if (isset($_SESSION['error'])): ?>
        <div class="error-message"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
        <div class="success-message"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <form action="check_login.php" method="post" autocomplete="off">
            <label for="username">Username:</label>
            <input type="text" name="username" placeholder="Enter username" required>

            <label for="password">Password:</label>
            <div class="password-wrapper">
                <input type="password" name="password" placeholder="Enter password" required id="passwordInput">
                <svg class="toggle-password" id="togglePassword" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path
                        d="M12 5c-7.633 0-11 6.55-11 7s3.367 7 11 7 11-6.55 11-7-3.367-7-11-7zm0 12c-3.794 0-6.5-2.628-6.5-5 0-2.373 2.706-5 6.5-5s6.5 2.627 6.5 5c0 2.372-2.706 5-6.5 5zm0-8c-1.61 0-2.916 1.294-2.916 2.916S10.39 14.83 12 14.83s2.916-1.294 2.916-2.916S13.61 9 12 9z" />
                </svg>
            </div>

            <input type="submit" value="Login">
            <p>C1002</p>
        </form>


        <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('passwordInput');

        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            if (type === 'text') {
                togglePassword.style.fill = '#ffb347';
            } else {
                togglePassword.style.fill = 'orange';
            }
        });
        </script>
</body>

</html>