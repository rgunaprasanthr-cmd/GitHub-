<?php
require_once 'config.php';
require_once 'functions.php';

requireLogin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($title === '' || $content === '') {
        $error = 'Title and content are required.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO posts (title, content) VALUES (?, ?)');
        $stmt->execute([$title, $content]);
        header('Location: index.php');
        exit;
    }
}

require_once 'header.php';
?>

<h1>Add Post</h1>

<?php if ($error): ?>
    <p class="error"><?= e($error) ?></p>
<?php endif; ?>

<form method="post" class="form">
    <?= csrfField() ?>
    <label>
        Title
        <input type="text" name="title" maxlength="255" required>
    </label>
    <label>
        Content
        <textarea name="content" required></textarea>
    </label>
    <button type="submit">Save Post</button>
</form>

<?php require_once 'footer.php'; ?>
