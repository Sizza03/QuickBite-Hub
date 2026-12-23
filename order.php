
<?php
session_start();
include 'db.php';

// Require customer login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// Get available food items
$items = mysqli_query($conn, "SELECT * FROM items ORDER BY name ASC");

// Process order submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $item_id = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
    $payment_method = $_POST['payment_method'] ?? '';

    $allowed_methods = [
        'Cash on Delivery',
        'M-Pesa',
        'Card'
    ];

    if (
        !$item_id ||
        !$quantity ||
        $quantity < 1 ||
        $quantity > 50 ||
        !in_array($payment_method, $allowed_methods, true)
    ) {
        $message = "Please provide valid order and payment details.";
    } else {

        $stmt = $conn->prepare(
            "SELECT name, price FROM items WHERE id = ?"
        );

        $stmt->bind_param("i", $item_id);
        $stmt->execute();

        $result = $stmt->get_result();
        $item = $result->fetch_assoc();
        $stmt->close();

        if (!$item) {
            $message = "The selected food item is unavailable.";
        } else {

            $item_name = $item['name'];
            $total = $item['price'] * $quantity;

            // Set initial payment status
            $payment_status = ($payment_method === 'Cash on Delivery')
                ? 'Awaiting collection'
                : 'Pending';

            // Save order and payment together
            $conn->begin_transaction();

            try {

                // Insert order
                $stmt = $conn->prepare(
                    "INSERT INTO orders (user_id, item, quantity, total)
                     VALUES (?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "isid",
                    $user_id,
                    $item_name,
                    $quantity,
                    $total
                );

                if (!$stmt->execute()) {
                    throw new Exception("Order insertion failed.");
                }

                $order_id = $conn->insert_id;
                $stmt->close();

                // Insert payment record
                $stmt = $conn->prepare(
                    "INSERT INTO payments
                    (user_id, order_id, amount, payment_method, status)
                    VALUES (?, ?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "iidss",
                    $user_id,
                    $order_id,
                    $total,
                    $payment_method,
                    $payment_status
                );

                if (!$stmt->execute()) {
                    throw new Exception("Payment insertion failed.");
                }

                $stmt->close();

                $conn->commit();

                header("Location: dashboard.php?order=success");
                exit();

            } catch (Exception $e) {

                $conn->rollback();
                $message = "Unable to process your order. Please try again.";
            }
        }
    }
}git remote -v

$selected_item = isset($_GET['item']) ? (int)$_GET['item'] : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Order - QuickBite Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>QuickBite Hub</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="form-container">

    <h2>Place Your Order</h2>

    <?php if (!empty($message)): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">

        <label for="item_id">Select Food Item</label>

        <select name="item_id" id="item_id" required>
            <option value="">-- Choose Food --</option>

            <?php
            mysqli_data_seek($items, 0);

            while ($row = mysqli_fetch_assoc($items)):
            ?>
                <option
                    value="<?php echo $row['id']; ?>"
                    data-price="<?php echo $row['price']; ?>"
                    <?php echo ($selected_item == $row['id']) ? 'selected' : ''; ?>
                >
                    <?php echo htmlspecialchars($row['name']); ?>
                    - KSh <?php echo number_format($row['price'], 2); ?>
                </option>
            <?php endwhile; ?>

        </select>

        <label for="quantity">Quantity</label>

        <input
            type="number"
            name="quantity"
            id="quantity"
            min="1"
            max="50"
            value="1"
            required
        >

      <h3 id="total">Total: KSh 0.00</h3>

<label for="payment_method">Select Payment Method</label>

<select name="payment_method" id="payment_method" required>
    <option value="">-- Choose Payment Method --</option>
    <option value="Cash on Delivery">Cash on Delivery</option>
    <option value="M-Pesa">M-Pesa</option>
    <option value="Card">Credit/Debit Card</option>
</select>

<button type="submit">Continue to Payment</button>
    </form>

    <p><a href="menu.php">Back to Menu</a></p>

</main>

<footer>
    <p>QuickBite Hub &copy; 2026</p>
</footer>

<script>
const itemSelect = document.getElementById("item_id");
const quantityInput = document.getElementById("quantity");
const totalDisplay = document.getElementById("total");

function calculateTotal() {
    const selectedOption = itemSelect.options[itemSelect.selectedIndex];
    const price = parseFloat(selectedOption.dataset.price) || 0;
    const quantity = parseInt(quantityInput.value) || 0;

    const total = price * quantity;

    totalDisplay.textContent =
        "Total: KSh " + total.toFixed(2);
}

itemSelect.addEventListener("change", calculateTotal);
quantityInput.addEventListener("input", calculateTotal);

calculateTotal();
</script>

</body>
</html>
