<?php
// register.php
session_start();
require_once "db.php";

$email = "";
$password = "";
$confirm_password = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if ($email === "") {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if ($password === "") {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if ($confirm_password === "") {
        $errors[] = "Please confirm your password.";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = "An account with this email already exists.";
        }
        $stmt->close();
    }

    if (empty($errors)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (email, password_hash) VALUES (?, ?)");
        $stmt->bind_param("ss", $email, $password_hash);
        if ($stmt->execute()) {
            $_SESSION["user_id"] = $stmt->insert_id;
            $_SESSION["user_email"] = $email;
            $stmt->close();
            $conn->close();
            header("Location: dashboard.php");
            exit;
        } else {
            $errors[] = "Something went wrong while creating your account.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Register - Campus Wellbeing Tracker</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<header>
    <h1>Campus Wellbeing Tracker</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="resources.php">Resources</a>
        <a href="login.php">Login</a>
    </nav>
</header>

<div class="container">
    <h2>Create an account</h2>
    <p>This lets you keep your data private and access your mood history from any device.</p>

    <?php if (!empty($errors)): ?>
        <div style="color:red; margin-bottom:10px;">
            <?php foreach ($errors as $e): ?>
                <div><?php echo htmlspecialchars($e); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="register.php" method="post">
        <div class="field">
            <label for="email">Email</label>
            <input type="text" name="email" id="email"
                   value="<?php echo htmlspecialchars($email); ?>" required>
        </div>

        <div class="field">
            <label for="password">Password (min 6 chars)</label>
            <input type="password" name="password" id="password" required>
        </div>

        <div class="field">
            <label for="confirm_password">Confirm password</label>
            <input type="password" name="confirm_password" id="confirm_password" required>
        </div>

        <input type="submit" value="Sign up">
    </form>

    <p style="margin-top:10px;">
        Already have an account? <a href="login.php">Log in</a>.
    </p>
</div>
</body>
</html>
