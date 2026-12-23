
<?php
// Secure session configuration
ini_set('session.use_strict_mode', '1');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'secure' => false, // Change to true after enabling HTTPS
    'samesite' => 'Lax'
]);

session_start();

include 'db.php';

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Verify CSRF token
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $message = "Invalid request. Please refresh the page.";
    } else {

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        // Validate customer details
        if ($name === '' || $email === '' || $password === '') {
            $message = "Please complete all required fields.";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Please enter a valid email address.";

        } elseif (strlen($name) > 100 || strlen($email) > 100 || strlen($phone) > 20) {
            $message = "One or more fields exceed the allowed length.";

        } elseif (strlen($password) < 12) {
            $message = "Password must contain at least 12 characters.";

        } elseif (
            !preg_match('/[A-Z]/', $password) ||
            !preg_match('/[a-z]/', $password) ||
            !preg_match('/[0-9]/', $password) ||
            !preg_match('/[^a-zA-Z0-9]/', $password)
        ) {
            $message = "Password must include uppercase, lowercase, a number and a special character.";

        } elseif ($password !== $confirm_password) {
            $message = "Your passwords do not match.";

        } else {

            // Hash password before storing it
            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, phone, password)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssss",
                $name,
                $email,
                $phone,
                $hashed_password
            );

            if ($stmt->execute()) {

                $message = "Account created successfully! You can now login.";

                // Refresh CSRF token after successful registration
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            } else {

                if ($stmt->errno == 1062) {
                    $message = "This email address is already registered.";
                } else {
                    $message = "Registration failed. Please try again.";
                }
            }

            $stmt->close();
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join QuickBite Hub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="register-page">

<header class="register-header">
    <h1>QuickBite Hub</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="login.php">Login</a>
    </nav>
</header>

<main class="register-layout">

    <section class="register-welcome">
        <div class="welcome-icon">🍔</div>
        <h2>Good Food.<br>Great Moments.</h2>
        <p>
            Your favourite meals are just a few clicks away.
            Create your account and let QuickBite take care
            of your cravings.
        </p>
        <span>Freshly prepared. Quickly delivered.</span>
    </section>

    <section class="register-form-panel">

        <div class="register-heading">
            <h2>Create Account</h2>
            <p>Fill in your details to get started.</p>
        </div>

        <?php if ($message !== ""): ?>
            <p class="<?php echo strpos($message, 'successfully') !== false ? 'success-message' : 'error-message'; ?>" role="alert">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="register.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
            >

            <div class="register-fields">

                <div class="register-field">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name"
                        placeholder="Your full name"
                        maxlength="100" autocomplete="name" required>
                </div>

                <div class="register-field">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone"
                        placeholder="Your phone number"
                        maxlength="20" autocomplete="tel">
                </div>

                <div class="register-field full-width">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email"
                        placeholder="example@email.com"
                        maxlength="100" autocomplete="email" required>
                </div>

                <div class="register-field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                        placeholder="Create password"
                        minlength="12" autocomplete="new-password" required>
                </div>

                <div class="register-field">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password"
                        name="confirm_password"
                        placeholder="Repeat password"
                        autocomplete="new-password" required>
                </div>

            </div>

            <div class="password-rules">
                <strong>Password requirements</strong>
                <span>12+ characters, uppercase, lowercase, number and special character.</span>
            </div>

            <button type="submit">Create My Account →</button>

        </form>

        <p class="register-login">
            Already have an account?
            <a href="login.php">Login here</a>
        </p>

    </section>

</main>

<footer>
    <p>QuickBite Hub &copy; 2026. All Rights Reserved.</p>
</footer>

</body>
</html>