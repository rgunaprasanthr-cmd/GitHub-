<?php
declare(strict_types=1);
session_start();
include("config.php");

$message = "";

if (isset($_POST["submit"])) {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {
        $message = "Please enter a username and password.";
    } else {
        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($check, "s", $username);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $message = "Username already exists.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "INSERT INTO users (username, password) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, "ss", $username, $hashedPassword);

            if (mysqli_stmt_execute($stmt)) {
                $message = "Registered successfully. You can now login.";
            } else {
                $message = "Registration failed.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Blog App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="auth-page">
        <section class="panel auth-panel">
            <h1>Create Account</h1>

            <?php if ($message !== ""): ?>
                <p class="message"><?php echo htmlspecialchars($message); ?></p>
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

                <button name="submit">Register</button>
            </form>

            <p class="small-link">Already registered? <a href="login.php">Login</a></p>
        </section>
    </main>
</body>
</html>
