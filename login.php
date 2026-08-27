<?php
session_start();

if (isset($_SESSION['user_id'])) {
    echo "
    <script>
        if (confirm('You are already logged in. Do you want to log out?')) {
            window.location.href = 'logout.php';
        }
        else {
            window.location.href = 'index.php';
        }
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yuwen Zeng - Login</title>
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/login.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="back">
        <a href="index.php" >← return to the homepage</a>
    </div>

    <div class="container">
        <h1>Login</h1>

        <form method="POST" action="loginProcess.php">
            <div class="input">
                <label>Email</label>
                <input type="email" name="email" required placeholder="Email">
            </div>

            <div class="input">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Password">
            </div>

            <button type="submit">Submit</button>
        </form>

        <a href="register.php" id="register">Don't have an account? Register here</a>

    </div>

    <footer>
        Copyright © Yuwen Zeng
    </footer>
    
</body>

</html>