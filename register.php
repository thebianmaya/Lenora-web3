<?php
session_start();
require_once "includes/db.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName = trim($_POST["fullName"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";

    $nameParts = explode(" ", $fullName, 2);
    $firstName = $nameParts[0];
    $lastName = $nameParts[1] ?? "";

    if (!$fullName || !$email || !$password || !$confirmPassword) {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    } elseif ($password !== $confirmPassword) {
        $error = "Passwords do not match.";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            $error = "This email is already registered.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (first_name, last_name, email, password)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssss",
                $firstName,
                $lastName,
                $email,
                $hashedPassword
            );

            if ($stmt->execute()) {
    $_SESSION["user_id"] = $conn->insert_id;
    $_SESSION["first_name"] = $firstName;
    $_SESSION["last_name"] = $lastName;
    $_SESSION["email"] = $email;
    $_SESSION["role"] = "user";

    header("Location: index.php");
    exit;
} else {
                $error = "Something went wrong. Please try again.";
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account | Lenora</title>

    <link rel="stylesheet" href="assets/css/register.css">
</head>

<body>

    <a href="index.php" class="back-home">
        &larr; Back to Home
    </a>

    <main class="register-wrapper">

        <!-- BRAND SECTION -->
        <section class="brand-panel">

            <div class="brand-content">

                <div class="logo-frame">
                    <img
                        src="assets/images/lenora-logo.jpeg"
                        alt="Lenora Logo"
                        class="brand-logo"
                    >
                </div>

                <p class="brand-subtitle">
                    THE ART OF BEAUTY & ELEGANCE
                </p>

                <h1>
                    Your beauty,<br>
                    your <span>story.</span>
                </h1>

                <p class="brand-description">
                    Join Lenora and discover a world
                    of beauty, elegance, and your
                    favorite essentials.
                </p>

                <div class="decorative-line"></div>

                <p class="brand-footer">
                    ELEGANCE IN EVERY DETAIL
                </p>

            </div>

        </section>

        <!-- REGISTER FORM -->
        <section class="register-panel">

            <div class="register-content">

                <p class="welcome-label">JOIN THE LENORA WORLD</p>

                <h2>Create Account</h2>

                <p class="register-description">
                    Create your account and make
                    every detail special.
                </p>

                <form id="registerForm" method="POST" action="register.php">

                    <div class="form-group">
                        <label for="fullName">Full Name</label>

                        <input
                            type="text"
                            id="fullName"
                            name="fullName"
                            placeholder="Enter your full name"
                            autocomplete="name"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>

                        <div class="password-wrapper">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Create a password"
                                autocomplete="new-password"
                                minlength="8"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                data-target="password"
                            >
                                Show
                            </button>
                        </div>

                        <small>Use at least 8 characters.</small>
                    </div>

                    <div class="form-group">
                        <label for="confirmPassword">
                            Confirm Password
                        </label>

                        <div class="password-wrapper">
                            <input
                                type="password"
                                id="confirmPassword"
                                name="confirmPassword"
                                placeholder="Confirm your password"
                                autocomplete="new-password"
                                minlength="8"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                data-target="confirmPassword"
                            >
                                Show
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="register-button">
                        CREATE ACCOUNT <span>&rarr;</span>
                    </button>

                    <?php if ($success): ?>
    <p class="register-message" style="color: green;">
        <?php echo htmlspecialchars($success); ?>
    </p>
<?php elseif ($error): ?>
    <p class="register-message" style="color: red;">
        <?php echo htmlspecialchars($error); ?>
    </p>
<?php endif; ?>

                </form>

                <div class="form-divider">
                    <span></span>
                    <p>BEAUTY STARTS HERE</p>
                    <span></span>
                </div>

                <p class="login-text">
                    Already have an account?
                    <a href="login.php">Sign In</a>
                </p>

                <a href="index.php" class="continue-shopping">
                    Continue exploring Lenora
                </a>

            </div>

        </section>

    </main>

    <script src="assets/js/register.js"></script>

</body>
</html>
