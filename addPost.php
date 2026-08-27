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

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $title = $_POST['title'];
        $body = $_POST['body'];

        if ($_POST['action'] == "preview") {

            $_SESSION['preview_title'] = $title;
            $_SESSION['preview_body'] = $body;

            header("Location: previewPost.php");
            exit();
        }

        if ($_POST['action'] == "publish") {

            $username = $_SESSION['username'];

            $sql = "INSERT INTO blogs_data (date_and_time, blog_title, blog_body, username)
                    VALUES (NOW(), '$title', '$body', '$username')";

            $conn->query($sql);

            header("Location: viewBlog.php");
            exit();
        }
    }
?>