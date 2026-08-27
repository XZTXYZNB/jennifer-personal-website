<?php
    session_start();

    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yuwen Zeng - Add Entry</title>
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/addEntry.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="back">
        <a href="viewBlog.php" >← return to the blog page</a>
    </div>

    <div class="container">
        <h1>Post Blog</h1>

        <form action="addPost.php" method="POST" id="blogForm">
            <div class="input">
                <input type="text" id="title" name="title" class="title" placeholder="Title" value="<?php echo $_SESSION['preview_title'] ?? ''; ?>">
            </div>

            <div class="input">
                <textarea name="body" id="body" placeholder="Enter your text here" class="text"><?php echo $_SESSION['preview_body'] ?? ''; ?></textarea>
            </div>

            
            <button type="button" onclick="clearForm()">Clear</button>
            <button type="submit" name="action" value="preview">Preview</button>
            <button type="submit" name="action" value="publish">Publish</button>
        </form>
    </div>

    <footer>
        Copyright © Yuwen Zeng
    </footer>

    <script src="js/addEntry.js"></script>
</body>

</html>