
<?php
include 'db.php';

// Get four featured dishes from the database
$sql = "SELECT * FROM items LIMIT 4";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickBite Hub - Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- HERO SECTION -->
<section class="hero">
    <h1>Welcome to QuickBite Hub!</h1>
    <h3>Delicious food delivered fast to your door.</h3>

    <a href="menu.php" class="btn">See Menu</a>
    <a href="order.php" class="btn">Order Now</a>
</section>

<!-- NAVIGATION -->
<nav>
    <a href="index.php">Home</a>
    <a href="menu.php">Menu</a>
    <a href="register.php">Register</a>
    <a href="order.php">Place Order</a>
    <a href="track.php">Track Order</a>
    <a href="contact.php">Contact</a>
</nav>

<!-- FEATURED DISHES -->
<section class="featured">
    <h2>Featured Dishes</h2>

    <div class="featured-container">

        <?php if ($result && mysqli_num_rows($result) > 0): ?>

            <?php while ($row = mysqli_fetch_assoc($result)): ?>

                <div class="card">
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>

                    <p>
                        <?php echo htmlspecialchars($row['description']); ?>
                    </p>

                    <h4>
                        KSh <?php echo number_format($row['price'], 2); ?>
                    </h4>

                    <a href="menu.php" class="btn">Order Now</a>
                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No featured dishes available yet.</p>

        <?php endif; ?>

    </div>
</section>

<!-- FOOTER -->
<footer>
    <p>QuickBite Hub &copy; 2026. All Rights Reserved.</p>
</footer>

</body>
</html>
