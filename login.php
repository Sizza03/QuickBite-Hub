
<?php
// ==========================================
// QUICKBITE HUB - SECURE LOGIN SYSTEM
// ==========================================

// Session security settings
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => false, // Set true when using HTTPS
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();
require_once 'db.php';


// Initialize variables
$message = "";
$is_locked = false;
$lock_seconds = 0;

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

// Remember the email involved in the previous login attempt
$email = $_SESSION['login_email'] ?? '';

// ==========================================
// RESTORE LOCKOUT AFTER PAGE REFRESH
// ==========================================

if (
    $_SERVER["REQUEST_METHOD"] === "GET" &&
    filter_var($email, FILTER_VALIDATE_EMAIL)
) {

    $restore = $conn->prepare(
        "SELECT
            GREATEST(
                0,
                CEIL(
                    TIMESTAMPDIFF(
                        MICROSECOND,
                        NOW(),
                        locked_until
                    ) / 1000000
                )
            ) AS seconds_left
         FROM login_limits
         WHERE email = ?
         AND ip_address = ?
         AND locked_until > NOW()
         LIMIT 1"
    );

    $restore->bind_param("ss", $email, $ip_address);
    $restore->execute();

    $restore_data = $restore->get_result()->fetch_assoc();
    $restore->close();

    if ($restore_data) {
        $is_locked = true;
        $lock_seconds = (int)$restore_data['seconds_left'];
        $message = "Too many failed login attempts.";
    }
}

// ==========================================
// PROCESS LOGIN FORM
// ==========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verify CSRF token
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $message = "Invalid request. Please refresh the page.";

    } else {

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Remember email so lockout survives page refresh
        $_SESSION['login_email'] = $email;

        // Validate input
        if (
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($email) > 100 ||
            $password === ''
        ) {
            $message = "Incorrect email or password.";

        } else {

            // ----------------------------------
            // CREATE OR FIND LOGIN LIMIT RECORD
            // ----------------------------------

            $create = $conn->prepare(
                "INSERT IGNORE INTO login_limits
                 (email, ip_address, failed_attempts)
                 VALUES (?, ?, 0)"
            );

            $create->bind_param("ss", $email, $ip_address);
            $create->execute();
            $create->close();

            // ----------------------------------
            // CHECK ACTIVE LOCKOUT
            // ----------------------------------

            $check = $conn->prepare(
                "SELECT
                    failed_attempts,
                    GREATEST(
                        0,
                        CEIL(
                            TIMESTAMPDIFF(
                                MICROSECOND,
                                NOW(),
                                locked_until
                            ) / 1000000
                        )
                    ) AS seconds_left
                 FROM login_limits
                 WHERE email = ?
                 AND ip_address = ?
                 LIMIT 1"
            );

            $check->bind_param("ss", $email, $ip_address);
            $check->execute();

            $limit_data = $check->get_result()->fetch_assoc();
            $check->close();

            $lock_seconds = (int)($limit_data['seconds_left'] ?? 0);

            if (
                !empty($limit_data['failed_attempts']) &&
                $lock_seconds > 0
            ) {

                $is_locked = true;
                $message = "Too many failed login attempts.";

            } else {

                // ----------------------------------
                // RESET EXPIRED LOCKOUT
                // ----------------------------------

                if (
                    $limit_data &&
                    (int)$limit_data['failed_attempts'] >= 5
                ) {

                    $reset = $conn->prepare(
                        "UPDATE login_limits
                         SET failed_attempts = 0,
                             locked_until = NULL
                         WHERE email = ?
                         AND ip_address = ?"
                    );

                    $reset->bind_param("ss", $email, $ip_address);
                    $reset->execute();
                    $reset->close();
                }

                // ----------------------------------
                // FIND ACCOUNT
                // ----------------------------------

                $stmt = $conn->prepare(
                    "SELECT id, name, password
                     FROM users
                     WHERE email = ?
                     LIMIT 1"
                );

                $stmt->bind_param("s", $email);
                $stmt->execute();

                $result = $stmt->get_result();

                $user = ($result->num_rows === 1)
                    ? $result->fetch_assoc()
                    : null;

                // ----------------------------------
                // VERIFY PASSWORD
                // ----------------------------------

                if (
                    $user &&
                    password_verify($password, $user['password'])
                ) {

                    // Clear failed login records
                    $clear = $conn->prepare(
                        "DELETE FROM login_limits
                         WHERE email = ? AND ip_address = ?"
                    );

                    $clear->bind_param("ss", $email, $ip_address);
                    $clear->execute();
                    $clear->close();

                    $clear_old = $conn->prepare(
                        "DELETE FROM login_attempts
                         WHERE email = ? AND ip_address = ?"
                    );

                    $clear_old->bind_param("ss", $email, $ip_address);
                    $clear_old->execute();
                    $clear_old->close();

                    // Regenerate session ID
                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];

                    unset($_SESSION['login_email']);

                    // Refresh CSRF token
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                    // Upgrade password hash if necessary
                    if (
                        password_needs_rehash(
                            $user['password'],
                            PASSWORD_DEFAULT
                        )
                    ) {

                        $new_hash = password_hash(
                            $password,
                            PASSWORD_DEFAULT
                        );

                        $update = $conn->prepare(
                            "UPDATE users
                             SET password = ?
                             WHERE id = ?"
                        );

                        $update->bind_param(
                            "si",
                            $new_hash,
                            $user['id']
                        );

                        $update->execute();
                        $update->close();
                    }

                    $stmt->close();
                    $conn->close();

                    header("Location: dashboard.php");
                    exit();

                } else {

                    // ----------------------------------
                    // RECORD FAILED LOGIN
                    // ----------------------------------

                    $record = $conn->prepare(
                        "INSERT INTO login_attempts
                         (email, ip_address)
                         VALUES (?, ?)"
                    );

                    $record->bind_param("ss", $email, $ip_address);
                    $record->execute();
                    $record->close();

                    // Increase failed attempts.
                    // Lock for 15 seconds on the fifth failure.
                    $increase = $conn->prepare(
                        "UPDATE login_limits
                         SET locked_until = CASE
                             WHEN failed_attempts >= 4
                             THEN DATE_ADD(NOW(), INTERVAL 15 SECOND)
                             ELSE NULL
                         END,
                         failed_attempts = failed_attempts + 1
                         WHERE email = ?
                         AND ip_address = ?"
                    );

                    $increase->bind_param("ss", $email, $ip_address);
                    $increase->execute();
                    $increase->close();

                    // Retrieve updated lockout information
                    $status = $conn->prepare(
                        "SELECT
                            failed_attempts,
                            GREATEST(
                                0,
                                CEIL(
                                    TIMESTAMPDIFF(
                                        MICROSECOND,
                                        NOW(),
                                        locked_until
                                    ) / 1000000
                                )
                            ) AS seconds_left
                         FROM login_limits
                         WHERE email = ?
                         AND ip_address = ?
                         LIMIT 1"
                    );

                    $status->bind_param("ss", $email, $ip_address);
                    $status->execute();

                    $status_data = $status->get_result()->fetch_assoc();
                    $status->close();

                    if ((int)$status_data['failed_attempts'] >= 5) {

                        $is_locked = true;
                        $lock_seconds = (int)$status_data['seconds_left'];

                        $message = "Too many failed login attempts.";

                    } else {

                        $message = "Incorrect email or password.";
                    }
                }

                $stmt->close();
            }
        }
    }
}

// ==========================================
// END PHP LOGIN PROCESSING
// ==========================================

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - QuickBite Hub</title>

    <link rel="stylesheet" href="style.css">
</head>

<body class="register-page">

<header class="register-header">

    <h1>QuickBite Hub</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="register.php">Register</a>
    </nav>

</header>

<main class="login-layout">

    <!-- WELCOME PANEL -->
    <section class="login-welcome">

        <div class="welcome-icon">🍕</div>

        <h2>Welcome<br>Back!</h2>

        <p>
            Great food is waiting for you.
            Sign in to explore our menu and
            continue enjoying your favourite meals.
        </p>

        <span>Good food brings people together.</span>

    </section>

    <!-- LOGIN FORM PANEL -->
    <section class="login-form-panel">

        <div class="register-heading">

            <h2>Customer Login</h2>

            <p>Enter your details to access your account.</p>

        </div>

        <!-- ERROR MESSAGE -->
        <?php if (!empty($message) && !$is_locked): ?>

            <p class="error-message" role="alert">
                <?php echo htmlspecialchars($message); ?>
            </p>

        <?php endif; ?>

        <!-- LOCKOUT COUNTDOWN -->
        <div
            id="lock-message"
            class="error-message"
            role="status"
            aria-live="polite"
            <?php echo $is_locked ? '' : 'hidden'; ?>
        >

            Too many failed login attempts.

            <p>
                Please wait
                <strong id="countdown">
                    <?php echo gmdate("i:s", $lock_seconds); ?>
                </strong>
                before trying again.
            </p>

        </div>

        <!-- LOGIN FORM -->
        <form method="POST" action="login.php" id="login-form">

            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
            >

            <div class="login-field">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?php echo htmlspecialchars($_SESSION['login_email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                    placeholder="example@email.com"
                    maxlength="100"
                    autocomplete="email"
                    required
                    <?php echo $is_locked ? 'disabled' : ''; ?>
                >

            </div>

            <div class="login-field">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                    <?php echo $is_locked ? 'disabled' : ''; ?>
                >

            </div>

            <button
                type="submit"
                id="login-button"
                <?php echo $is_locked ? 'disabled' : ''; ?>
            >
                <?php
                echo $is_locked
                    ? 'Account Temporarily Locked'
                    : 'Login to My Account →';
                ?>
            </button>

        </form>

        <p class="register-login">

            Don't have an account?

            <a href="register.php">Create one here</a>

        </p>

    </section>

</main>

<footer>

    <p>QuickBite Hub &copy; 2026. All Rights Reserved.</p>

</footer>

<!-- ======================================
     AUTOMATIC 15-SECOND COUNTDOWN
====================================== -->

<script>
document.addEventListener("DOMContentLoaded", function () {

    let remainingSeconds = <?php echo (int)$lock_seconds; ?>;

    const emailInput = document.getElementById("email");
    const passwordInput = document.getElementById("password");
    const loginButton = document.getElementById("login-button");
    const countdown = document.getElementById("countdown");
    const lockMessage = document.getElementById("lock-message");

    if (remainingSeconds <= 0) {
        return;
    }

    // Disable form controls
    emailInput.disabled = true;
    passwordInput.disabled = true;
    loginButton.disabled = true;

    lockMessage.hidden = false;

    function updateCountdown() {

        const minutes = Math.floor(remainingSeconds / 60);
        const seconds = remainingSeconds % 60;

        countdown.textContent =
            String(minutes).padStart(2, '0') + ":" +
            String(seconds).padStart(2, '0');

        if (remainingSeconds <= 0) {

            clearInterval(timer);

            // Unlock form
            emailInput.disabled = false;
            passwordInput.disabled = false;
            loginButton.disabled = false;

            loginButton.textContent = "Login to My Account →";

            // Hide lockout message
            lockMessage.hidden = true;

            // Clear password field
            passwordInput.value = "";

            emailInput.focus();

            return;
        }

        remainingSeconds--;
    }

    // Display countdown immediately
    updateCountdown();

    // Update every second
    const timer = setInterval(updateCountdown, 1000);

});
</script>

</body>
</html>
