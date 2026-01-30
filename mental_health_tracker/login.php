<?php
// login.php
session_start();
require_once "db.php";

$email = "";
$password = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $error = "Please enter both email and password.";
    } else {
        $stmt = $conn->prepare("SELECT id, password_hash FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->bind_result($user_id, $password_hash);
        if ($stmt->fetch()) {
            if (password_verify($password, $password_hash)) {
                $_SESSION["user_id"] = $user_id;
                $_SESSION["user_email"] = $email;
                $stmt->close();
                $conn->close();
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Invalid email or password.";
            }
        } else {
            $error = "Invalid email or password.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login - Campus Wellbeing Tracker</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<header>
    <h1>Campus Wellbeing Tracker</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="resources.php">Resources</a>
        <a href="register.php">Register</a>
    </nav>
</header>

<div class="container">
    <h2>Log in</h2>

    <?php if ($error !== ""): ?>
        <div style="color:red; margin-bottom:10px;">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form action="login.php" method="post">
        <div class="field">
            <label for="email">Email</label>
            <input type="text" name="email" id="email"
                   value="<?php echo htmlspecialchars($email); ?>" required>
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>

        <input type="submit" value="Log in">
    </form>

    <p style="margin-top:10px;">
        Don’t have an account? <a href="register.php">Register</a>.
    </p>
</div>
</body>
</html>
