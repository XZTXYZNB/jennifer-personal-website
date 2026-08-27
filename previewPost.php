<?php
    session_start();

    $title = $_SESSION['preview_title'];
    $body = $_SESSION['preview_body'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yuwen Zeng - Preview Blog</title>
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/viewBlog.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="blog">
        <h2><?php echo $title; ?></h2>
        <h5>by <?php echo $_SESSION['username']; ?></h5>
        <p><?php echo $body; ?></p>
    </div>

    <div class="back">
        <a href="addEntry.php" >← return to edit</a>
    </div>
</body>

</html>