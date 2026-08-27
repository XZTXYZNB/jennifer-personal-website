<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "website of yuwen zeng";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if($conn->connect_error)
    {
        die("Connection failed: " . $conn->connect_error);
    }

    $error = "";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        if ($password !== $confirm_password) {
            echo "<script>alert('Passwords do not match!'); window.location.href='login.php';</script>";
            exit();
        }

        $sql = "INSERT INTO users_data (username, email, password)
                VALUES ('$username', '$email', '$password')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('User registered successfully!'); window.location.href='login.php';</script>";
            exit();
        } 
        else {
            echo "<script>alert('Error occurred while registering!'); window.location.href='register.php';</script>";
            exit();
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yuwen Zeng - Register</title>
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/register.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="back">
        <a href="index.php">← return to the homepage</a>
    </div>

    <div class="container">
        <h1>Register</h1>

        <form method="POST" action="">
            <div class="input">
                <label>Username</label>
                <input type="text" name="username" placeholder="Username">
            </div>

            <div class="input">
                <label>Email</label>
                <input type="email" name="email" placeholder="Email">
            </div>

            <div class="input">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Password">
            </div>

            <div class="input">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required placeholder="Confirm Password">
            </div>

            <button type="submit">Submit</button>

            <a href="login.php" id="login">Already have an account? Login here</a>

        </form>

    </div>

    <footer>
        Copyright © Yuwen Zeng
    </footer>

</body>

</html>