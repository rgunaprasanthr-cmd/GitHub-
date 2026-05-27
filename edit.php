<?php
declare(strict_types=1);
session_start();
include("config.php");

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

$id = (int) ($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM posts WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$post = mysqli_fetch_assoc($result);

if (!$post) {
    header("Location: index.php");
    exit;
}

$message = "";

if (isset($_POST["update"])) {
    $title = trim($_POST["title"] ?? "");
    $content = trim($_POST["content"] ?? "");

    if ($title === "" || $content === "") {
        $message = "Please enter a title and content.";
    } else {
        $update = mysqli_prepare($conn, "UPDATE posts SET title = ?, content = ? WHERE id = ?");
        mysqli_stmt_bind_param($update, "ssi", $title, $content, $id);

        if (mysqli_stmt_execute($update)) {
            header("Location: index.php");
            exit;
        }

        $message = "Post could not be updated.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post | Blog App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <h1>Edit Post</h1>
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
                    <input name="title" value="<?php echo htmlspecialchars($post["title"]); ?>" required>
                </label>

                <label>
                    Content
                    <textarea name="content" required><?php echo htmlspecialchars($post["content"]); ?></textarea>
                </label>

                <button name="update">Update</button>
            </form>
        </section>
    </main>
</body>
</html>
