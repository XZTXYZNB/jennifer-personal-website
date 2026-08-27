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

    if (!isset($_SESSION['username']) || $_SESSION['username'] != 'YOUL') {
        echo "<script>alert('Access denied'); window.location.href='viewBlog.php';</script>";
        exit();
    }

    $id = $_GET['id'];

    $sql = "DELETE FROM comments_data WHERE record_number = '$id'";

    $conn->query($sql);

    header("Location: viewBlog.php");
    exit();
?>