<?php
declare(strict_types=1);
session_start();
include("config.php");

if (isset($_SESSION["user"])) {
    header("Location: index.php");
    exit;
}

$message = "";

if (isset($_POST["login"])) {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = mysqli_prepare($conn, "SELECT id, username, password FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user"] = $user["username"];
        $_SESSION["user_id"] = $user["id"];
        header("Location: index.php");
        exit;
    }

    $message = "Wrong username or password.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Blog App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="auth-page">
        <section class="panel auth-panel">
            <h1>Login</h1>

            <?php if ($message !== ""): ?>
                <p class="message error"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>

            <form method="POST">
                <label>
                    Username
                    <input type="text" name="username" placeholder="Username" required>
                </label>

                <label>
                    Password
                    <input type="password" name="password" placeholder="Password" required>
                </label>

                <button name="login">Login</button>
            </form>

            <p class="small-link">Need an account? <a href="register.php">Register</a></p>
        </section>
    </main>
</body>
</html>
