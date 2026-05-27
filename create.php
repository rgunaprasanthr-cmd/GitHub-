<?php
declare(strict_types=1);
session_start();
include("config.php");

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

$message = "";

if (isset($_POST["save"])) {
    $title = trim($_POST["title"] ?? "");
    $content = trim($_POST["content"] ?? "");

    if ($title === "" || $content === "") {
        $message = "Please enter a title and content.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO posts (title, content) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $title, $content);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php");
            exit;
        }

        $message = "Post could not be saved.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Post | Blog App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <h1>Create Post</h1>
        <nav>
            <a class="button secondary" href="index.php">Back</a>
        </nav>
    </header>

    <main class="content narrow">
        <section class="panel">
            <?php if ($message !== ""): ?>
                <p class="message error"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>

            <form method="POST">
                <label>
                    Title
                    <input name="title" placeholder="Post title" required>
                </label>

                <label>
                    Content
                    <textarea name="content" placeholder="Write your post" required></textarea>
                </label>

                <button name="save">Save</button>
            </form>
        </section>
    </main>
</body>
</html>
