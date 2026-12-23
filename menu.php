
<?php
include 'db.php';

$sql = "SELECT * FROM items ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Menu - QuickBite Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- HERO -->
<section class="hero">
    <h1>Our Delicious Menu</h1>
    <h3>Fresh meals prepared just for you!</h3>
</section>

<!-- NAVIGATION -->
<nav>
    <a href="index.php">Home</a>
    <a href="menu.php">Menu</a>
    <a href="order.php">Order</a>
    <a href="dashboard.php">Dashboard</a>
    <a href="logout.php">Logout</a>
</nav>

<!-- MENU -->
<main class="menu-container">

    <h2>Explore Our Menu</h2>

    <p>Delicious meals, freshly prepared for you.</p>

    <div class="menu-grid">

        <?php if ($result && mysqli_num_rows($result) > 0): ?>

            <?php while ($item = mysqli_fetch_assoc($result)): ?>

                <div class="menu-card">

                    <div class="food-placeholder">🍽️</div>

                    <h3>
                        <?php echo htmlspecialchars($item['name']); ?>
                    </h3>

                    <p>
                        <?php echo htmlspecialchars($item['description']); ?>
                    </p>

                    <h4>
                        KSh <?php echo number_format($item['price'], 2); ?>
                    </h4>

                    <a class="btn"
                       href="order.php?item_id=<?php echo (int)$item['id']; ?>">
                        Order Now
                    </a>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No food items are currently available.</p>

        <?php endif; ?>

    </div>

</main>

<footer>
    <p>QuickBite Hub &copy; 2026. All Rights Reserved.</p>
</footer>

</body>
</html>
