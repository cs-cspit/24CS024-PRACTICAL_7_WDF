<?php
session_start();

// Simple demo credentials
$valid_username = "user";
$valid_password = "password";

$login_error = "";

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === "logout") {
    session_unset();
    session_destroy();
    setcookie("username", "", time() - 3600, "/");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Handle login
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["login"])) {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION["loggedin"] = true;
        $_SESSION["username"] = $username;

        // Set "remember me" cookie if checked
        if (!empty($_POST["remember_me"])) {
            setcookie("username", $username, time() + (86400 * 30), "/"); // 30 days
        }

        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        $login_error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Session & Cookie Login</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .container { background-color: #fff; padding: 2em; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h1, h2 { text-align: center; color: #333; }
        form { display: flex; flex-direction: column; }
        label { margin-bottom: 0.5em; color: #555; }
        input[type="text"], input[type="password"] { padding: 0.8em; border: 1px solid #ddd; border-radius: 4px; margin-bottom: 1em; }
        .remember-me { display: flex; align-items: center; margin-bottom: 1em; }
        .remember-me input { margin-right: 0.5em; }
        .error { color: #d9534f; text-align: center; margin-bottom: 1em; }
        button { background-color: #007bff; color: white; padding: 0.8em; border: none; border-radius: 4px; cursor: pointer; font-size: 1em; }
        button:hover { background-color: #0056b3; }
        a { color: #007bff; text-decoration: none; display: block; text-align: center; margin-top: 1em; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <div class="container">
        <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
            <h1>Welcome!</h1>
            <p>Hello, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>. You are successfully logged in.</p>
            <p>This demonstrates secure session handling. The session will be destroyed upon logout.</p>
            <a href="?action=logout">Logout</a>
        <?php else: ?>
            <h2>Login</h2>
            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                <?php if (!empty($login_error)): ?>
                    <p class="error"><?php echo $login_error; ?></p>
                <?php endif; ?>
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required value="user">
                
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required value="password">
                
                <div class="remember-me">
                    <input type="checkbox" id="remember_me" name="remember_me">
                    <label for="remember_me">Remember Me</label>
                </div>
                
                <button type="submit" name="login">Login</button>
            </form>
        <?php endif; ?>
    </div>

</body>
</html>
