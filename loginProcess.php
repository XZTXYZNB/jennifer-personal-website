<?php
    session_start();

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

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $email = $_POST['email'];
        $user_password = $_POST['password'];

        $sql = "SELECT * FROM users_data WHERE email='$email' LIMIT 1";
        $result = $conn->query($sql);

        if ($result->num_rows == 1) {

            $user = $result->fetch_assoc();

            if ($user_password == $user['password']) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['username'] = $user['username'];

                echo "<script>alert('Login successful!');window.location.href='index.php';</script>";
                exit();

            } 
            else {
                echo "<script>alert('Wrong password!');window.location.href='login.php';</script>";
                exit();
            }

        } 
        else {
            echo "<script>alert('User not found!');window.location.href='login.php';</script>";
            exit();
        }
    }
?>