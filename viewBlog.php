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

    $sql = "SELECT * FROM blogs_data";
    $result = $conn->query($sql);

    $blogs = [];

    while ($row = $result->fetch_assoc()) {
        $blogs[] = $row;
    }

    usort($blogs, function($a, $b) {
        return strtotime($b['date_and_time']) - strtotime($a['date_and_time']);
    });
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yuwen Zeng - view blogs</title>
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/viewBlog.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="top"> 
        <div class="back">
            <a href="index.php" >← return to the homepage</a>
        </div>

        <h1>Blogs</h1>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="addEntry.php">
                <button class="addBlogBut">Add Blog</button>
            </a>
        <?php else: ?>
            <p class="notation"><a href="login.php">Please login to write blogs</a></p>
        <?php endif; ?>

        <hr>
    </div>

    <?php foreach ($blogs as $row): ?>
        <div class="blog">

            <?php
                if (isset($_SESSION['username']) && $_SESSION['username'] == 'YOUL') {
            ?>
                <a href="deleteBlog.php?id=<?php echo $row['record_number']; ?>">
                    <button class="deleteBut">Delete</button>
                </a>
            <?php
                }
            ?>

            <h2><?php echo $row['blog_title']; ?></h2>
            <h5>by <?php echo $row['username']; ?></h5>
            <p><?php echo $row['blog_body']; ?></p>
            <h5><?php echo $row['date_and_time']; ?></h5>
            <?php if (isset($_SESSION['user_id'])): ?>

                <form action="addComment.php" method="POST">
                    <input type="hidden" name="blog_id" value="<?php echo $row['record_number']; ?>">

                    <input type="text" name="comment_body" class="comment"
                        placeholder="Write a friendly comment..." required>

                    <button type="submit" class="commentBut">Comment</button>
                </form>

            <?php else: ?>

                <p class="notation">
                    <a href="login.php">Login to comment</a>
                </p>

            <?php endif; ?>
        
            <div class="comment_section">
                <?php
                    $blog_id = $row['record_number'];

                    $c_sql = "SELECT * FROM comments_data WHERE blog_id='$blog_id'";
                    $c_result = $conn->query($c_sql);
                ?>

                <h3>Comments:</h3>
                <hr>
                <?php while ($c = $c_result->fetch_assoc()): ?>
                    <div class="comments">
                        <p><?php echo $c['username']; ?>:  <?php echo $c['comment_body']; ?></p>
                        <h5><?php echo $c['date_and_time']; ?></h5>

                        <?php
                            if (isset($_SESSION['username']) && $_SESSION['username'] == 'YOUL') {
                        ?>
                            <a href="deleteComment.php?id=<?php echo $c['record_number']; ?>">
                                <button class="deleteBut2">Delete</button>
                            </a>
                        <?php
                            }
                        ?>
                    </div>

                    <hr>

                <?php endwhile; ?>
            </div>
        </div>
    <?php endforeach; ?>
</body>

</html>