
<?php
session_start();
include 'db.php';

// Protect dashboard
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Retrieve only this customer's orders
$stmt = $conn->prepare(
    "SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - QuickBite Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- HERO -->
<section class="hero">
    <h1>QuickBite Dashboard</h1>
    <h3>Your food orders, all in one place!</h3>
</section>

<!-- NAVIGATION -->
<nav>
    <a href="index.php">Home</a>
    <a href="menu.php">Menu</a>
    <a href="order.php">Order</a>
    <a href="logout.php">Logout</a>
</nav>

<!-- DASHBOARD CONTENT -->
<main class="dashboard-container">

    <h2>
        Welcome, <?php echo htmlspecialchars($user_name); ?> 👋
    </h2>

    <p>Welcome to your QuickBite customer dashboard.</p>

    <?php if (isset($_GET['order']) && $_GET['order'] === 'success'): ?>
        <p class="success-message">
            Your order has been placed successfully!
        </p>
    <?php endif; ?>

    <h2>Your Order History</h2>

    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Food Item</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($result->num_rows > 0): ?>

                    <?php while ($row = $result->fetch_assoc()): ?>

                        <tr>
                            <td><?php echo (int)$row['id']; ?></td>

                            <td>
                                <?php echo htmlspecialchars($row['item']); ?>
                            </td>

                            <td><?php echo (int)$row['quantity']; ?></td>

                            <td>
                                KSh <?php echo number_format($row['total'], 2); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['status']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['order_date']); ?>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6">You have not placed any orders yet.</td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

    <p>
        <a href="menu.php" class="btn">Order More Food</a>
    </p>

</main>

<footer>
    <p>QuickBite Hub &copy; 2026. All Rights Reserved.</p>
</footer>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
