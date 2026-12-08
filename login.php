<?php
session_start();
require_once "includes/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare(
        "SELECT id, first_name, last_name, email, password, role
         FROM users
         WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["first_name"] = $user["first_name"];
        $_SESSION["last_name"] = $user["last_name"];
        $_SESSION["email"] = $user["email"];
        $_SESSION["role"] = $user["role"];

        if ($user["role"] === "admin") {
            header("Location: admin.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $error = "Invalid email or password.";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Lenora</title>

    <link rel="stylesheet" href="assets/css/login.css">
</head>

<body>

    <a href="index.php" class="back-home">
        &larr; Back to Home
    </a>

    <main class="login-wrapper">

        
        <section class="brand-panel">

            <div class="brand-content">

                <div class="logo-frame">
                    <img src="assets/images/lenora-logo.jpeg" alt="Lenora Logo" class="brand-logo" >
                </div>

                <p class="brand-subtitle">
                    THE ART OF BEAUTY & ELEGANCE
                </p>

                <h1>
                    Beauty begins<br>
                    with <span>you.</span>
                </h1>

                <p class="brand-description">
                    Discover your favorite pieces, explore
                    beautiful fragrances, and enjoy a world
                    created just for you.
                </p>

                <div class="decorative-line"></div>

                <p class="brand-footer">
                    ELEGANCE IN EVERY DETAIL
                </p>

            </div>

        </section>

        <section class="login-panel">

            <div class="login-content">

                <p class="welcome-label">WELCOME BACK</p>

                <h2>Sign In</h2>

                <p class="login-description">
                    We're happy to have you back.
                    Please enter your details.
                </p>

                <form id="loginForm" method="POST" action="login.php">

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
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                id="togglePassword"
                                class="toggle-password"
                            >
                                Show
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="login-button">
                        SIGN IN <span>&rarr;</span>
                    </button>

                    <?php if ($error): ?>
                    <p class="login-message" style="color: red;">
                   <?php echo htmlspecialchars($error); ?>
                    </p>
<?php endif; ?>

                </form>

                <div class="form-divider">
                    <span></span>
                    <p>YOUR BEAUTY JOURNEY STARTS HERE</p>
                    <span></span>
                </div>

                <p class="register-text">
                    New to Lenora?
                    <a href="register.php">Create an account</a>
                </p>

                <a href="index.php" class="continue-shopping">
                    Continue exploring Lenora
                </a>

            </div>

        </section>

    </main>

    <script src="assets/js/login.js"></script>

</body>
</html>
