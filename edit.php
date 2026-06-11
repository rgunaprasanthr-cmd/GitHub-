<?php
require_once 'config.php';
require_once 'functions.php';

requireLogin();

$id = getPositiveInt($_GET['id'] ?? null, 0);

if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM posts WHERE id = ?');
$stmt->execute([$id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($title === '' || $content === '') {
        $error = 'Title and content are required.';
    } else {
        $stmt = $pdo->prepare('UPDATE posts SET title = ?, content = ? WHERE id = ?');
        $stmt->execute([$title, $content, $id]);
        header('Location: index.php');
        exit;
    }
}

require_once 'header.php';
?>

<h1>Edit Post</h1>

<?php if ($error): ?>
    <p class="error"><?= e($error) ?></p>
<?php endif; ?>

<form method="post" class="form">
    <?= csrfField() ?>
    <label>
        Title
        <input type="text" name="title" value="<?= e($post['title']) ?>" maxlength="255" required>
    </label>
    <label>
        Content
        <textarea name="content" required><?= e($post['content']) ?></textarea>
    </label>
    <button type="submit">Update Post</button>
</form>

<?php require_once 'footer.php'; ?>
