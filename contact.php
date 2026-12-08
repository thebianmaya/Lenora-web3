<?php
require_once "includes/db.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if ($name && $email && $subject && $message) {

        $stmt = $conn->prepare(
            "INSERT INTO contact_messages (name, email, subject, message)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssss",
            $name,
            $email,
            $subject,
            $message
        );

        if ($stmt->execute()) {
            $success = "Your message has been sent successfully!";
            
        } else {
            $error = "Something went wrong. Please try again.";
        }

        $stmt->close();

    } else {
        $error = "Please fill in all fields.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Us | Lenora</title>

    <link rel="stylesheet" href="assets/css/contact.css">
</head>

<body>

    <header class="contact-header">
        <a href="index.php" class="back-home">
            ← Back to Home
        </a>

        <p class="section-subtitle">WE WOULD LOVE TO HEAR FROM YOU</p>

        <h1>Contact Lenora</h1>

        <p>
            Have a question? We are here to help you.
        </p>
    </header>

    <main class="contact-container">

        <section class="contact-info">

            <h2>Get in Touch</h2>

            <p>
                We would love to hear from you.
                Contact us for product inquiries,
                beauty services, or any questions.
            </p>

            <div class="info-item">
                <h3>Location</h3>
                <p>Lebanon — choof</p>
            </div>

            <div class="info-item">
                <h3>Phone</h3>
                <p>0000000</p>
            </div>

            <div class="info-item">
                <h3>Instagram</h3>
                <p>lenora</p>
            </div>

            <div class="info-item">
                <h3>Working Hours</h3>
                <p>8h</p>
            </div>

        </section>

        <section class="contact-form-section">

            <h2>Send Us a Message</h2>

            <form id="contactForm" method="POST" action="contact.php">

                <label for="name">Full Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your full name"
                    required
                >

                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                >

                <label for="subject">Subject</label>
                <input
                    type="text"
                    id="subject"
                    name="subject"
                    placeholder="What is your message about?"
                    required
                >

                <label for="message">Message</label>
                <textarea
                    id="message"
                    name="message"
                    rows="5"
                    placeholder="Write your message here..."
                    required
                ></textarea>

                <button type="submit">Send Message</button>
<?php if ($success): ?>
    <p style="color: green; margin-top: 15px;">
        <?php echo htmlspecialchars($success); ?>
    </p>
<?php elseif ($error): ?>
    <p style="color: red; margin-top: 15px;">
        <?php echo htmlspecialchars($error); ?>
    </p>
<?php endif; ?>

            </form>

        </section>

    </main>

    <script src="assets/js/contact.js"></script>

</body>
</html>
