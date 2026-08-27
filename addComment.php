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

        $comment_body = $_POST['comment_body'];
        $blog_id = $_POST['blog_id'];
        $comment_username = $_SESSION['username'];

        $sql = "INSERT INTO comments_data (date_and_time, comment_body, blog_id, username)
                VALUES (NOW(), '$comment_body', '$blog_id', '$comment_username')";

        $conn->query($sql);

        header("Location: viewBlog.php");
        exit();
    }
?>