<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';
start_secure_session();

require_auth();
$user_id = $_SESSION['user_id']; // for inserting orders

$cart = $_SESSION['cart'] ?? [];

$singleProduct = null;
if (isset($_GET['product_id'])) {
    $product_id = intval($_GET['product_id']);
    $stmt = $conn->prepare("SELECT id, name, price, img AS image FROM tiles WHERE id=? LIMIT 1");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $singleProduct = $result->fetch_assoc();
        // Override cart for single product purchase
        $cart = [
            [
                'id' => $singleProduct['id'],
                'name' => $singleProduct['name'],
                'price' => $singleProduct['price'],
                'image' => $singleProduct['image'],
                'quantity' => 1
            ]
        ];
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - Tile Shop</title>
<style>
  * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  scroll-behavior: smooth;
}

:root {
  --primary: #3E3E3E;
  --accent: #D3A86B;
  --light: #F9F7F4;
  --white: #ffffff;
  --shadow: rgba(0, 0, 0, 0.1);
  --success: #4CAF50;
  --danger: #f44336;
  --gray: #666;
  --light-gray: #f5f5f5;
  --hover-shadow: rgba(0, 0, 0, 0.15);
}

body {
  background-color: var(--light);
  color: var(--primary);
  padding-top: 80px;
  min-height: 100vh;
}

.header {
  background-color: var(--white);
  position: fixed;
  top: 0;
  width: 100%;
  z-index: 1000;
  box-shadow: 0 2px 10px var(--shadow);
  transition: background 0.3s ease;
}

nav {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 5%;
}

.logo {
  height: 35px;
  transition: transform 0.3s ease;
}

.logo:hover {
  transform: scale(1.1);
}

.nav {
  display: flex;
  gap: 10px;
}

.nav button {
  background-color: var(--accent);
  color: var(--white);
  border: none;
  padding: 8px 16px;
  border-radius: 25px;
  font-weight: bold;
  cursor: pointer;
  transition: all 0.3s ease;
}

.nav button:hover {
  background-color: #a06d3d;
  transform: scale(1.05);
}

.checkout-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 2rem 5%;
}

.checkout-container h1 {
  text-align: center;
  font-size: 2.5rem;
  margin-bottom: 0.5rem;
  color: var(--primary);
  animation: fadeInDown 0.6s ease;
}

.checkout-container p {
  text-align: center;
  color: var(--gray);
  margin-bottom: 2rem;
}

.checkout-content {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 2rem;
}

.order-items, .checkout-summary {
  background-color: var(--white);
  border-radius: 15px;
  padding: 2rem;
  box-shadow: 0 8px 30px var(--shadow);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.order-items:hover, .checkout-summary:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 40px var(--hover-shadow);
}

.order-item {
  display: flex;
  gap: 1.5rem;
  margin-bottom: 1.5rem;
  align-items: center;
  border-bottom: 1px solid #eee;
  padding-bottom: 1rem;
  transition: all 0.3s ease;
}

.order-item img {
  width: 100px;
  height: 100px;
  object-fit: cover;
  border-radius: 10px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  transition: transform 0.3s ease;
}

.order-item img:hover {
  transform: scale(1.05);
}

.order-item h4 {
  font-size: 1.2rem;
  margin-bottom: 0.3rem;
}

.order-item p {
  font-size: 1rem;
  color: var(--gray);
  margin-bottom: 0.2rem;
}

.checkout-summary h2 {
  margin-bottom: 1.5rem;
  font-size: 1.5rem;
  color: var(--primary);
  border-bottom: 2px solid var(--accent);
  padding-bottom: 0.5rem;
}

.checkout-summary p, .checkout-summary h3 {
  margin-bottom: 0.8rem;
}

.checkout-summary h3 {
  margin-top: 1.5rem;
  color: var(--primary);
  font-size: 1.2rem;
}

form input, form button {
  width: 100%;
  padding: 12px;
  margin: 5px 0 15px 0;
  border-radius: 10px;
  border: 1px solid #ccc;
  font-size: 1rem;
}

form input:focus {
  outline: none;
  border-color: var(--accent);
  box-shadow: 0 0 8px rgba(211, 168, 107, 0.3);
}

form button {
  background-color: var(--success);
  color: var(--white);
  border: none;
  font-weight: bold;
  cursor: pointer;
  transition: all 0.3s ease;
}

form button:hover {
  background-color: #45a049;
  transform: scale(1.03);
}

@keyframes fadeInDown {
  from {
    opacity: 0;
    transform: translateY(-20px);
  } to {
    opacity: 1;
    transform: translateY(0);
  }
}

@media (max-width: 768px) {
  .checkout-content {
    grid-template-columns: 1fr;
  }
  .order-item {
    flex-direction: column;
    align-items: center;
    text-align: center;
  }
  .order-item img {
    margin-bottom: 10px;
  }
  .checkout-summary {
    margin-top: 2rem;
  }
}

@media (max-width: 480px) {
  .checkout-container {
    padding: 1rem;
  }
  .checkout-container h1 {
    font-size: 2rem;
  }
  form input, form button {
    font-size: 0.95rem;
  }
}


</style>
</head>
<body>
<header class="header">
    <nav>
        <a href="dashboard.php"><img class="logo" src="https://edge.sitecorecloud.io/thetileshop1d3a-thetileshop0508-prod580d-9d68/media/Feature/TTS/Header/TTS_logo-colorblack.svg?h=35&iar=0&w=288" alt="Logo"></a>
        <div class="nav">
            <a href="dashboard.php"><button>Dashboard</button></a>
            <a href="profile.php"><button>Profile</button></a>
        </div>
    </nav>
</header>

<main class="checkout-container">
    <h1>Checkout 🛒</h1>
    <p>Review your order and enter payment details</p>

    <div class="checkout-content">
        <div class="order-items">
            <?php if(empty($cart)): ?>
                <p>Your cart is empty. <a href="dashboard.php">Continue shopping</a></p>
            <?php else: 
                $subtotal = 0;
                foreach($cart as $item):
                    $totalPrice = $item['price'] * $item['quantity'];
                    $subtotal += $totalPrice;
            ?>
            <div class="order-item">
                <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" width="80">
                <div>
                    <h4><?= htmlspecialchars($item['name']) ?></h4>
                    <p>Price: ₹<?= number_format($item['price']) ?>/sq.ft</p>
                    <p>Quantity: <?= $item['quantity'] ?></p>
                    <p>Total: ₹<?= number_format($totalPrice) ?></p>
                </div>
            </div>
            <?php endforeach; 
                $shipping = 200;
                $tax = $subtotal * 0.1;
                $total = $subtotal + $shipping + $tax;
            ?>
        </div>

        <div class="checkout-summary">
            <h2>Order Summary</h2>
            <p>Subtotal: ₹<?= number_format($subtotal) ?></p>
            <p>Shipping: ₹<?= number_format($shipping) ?></p>
            <p>Tax: ₹<?= number_format($tax) ?></p>
            <h3>Total: ₹<?= number_format($total) ?></h3>

            <h3>Payment Information</h3>
<form id="checkout-form">
    <label for="card-name">Cardholder Name:</label>
    <input type="text" id="card-name" name="card_name" placeholder="John Doe" required>

    <label for="card-number">Card Number:</label>
    <input type="text" id="card-number" name="card_number" placeholder="1234 5678 9012 3456" required>

    <label for="expiry">Expiry Date:</label>
    <input type="month" id="expiry" name="expiry" required>

    <label for="cvv">CVV:</label>
    <input type="text" id="cvv" name="cvv" placeholder="123" required>

    <input type="hidden" name="order_data" value='<?= json_encode($cart) ?>'>
    <button type="submit">Place Order</button>
</form>

<div id="order-message" style="margin-top:15px;"></div>

        </div>
        <?php endif; ?>
    </div>
</main>

<script>
document.getElementById('checkout-form').addEventListener('submit', function(e){
    e.preventDefault(); // prevent normal form submit

    const form = e.target;
    const formData = new FormData(form);

    fetch('place_order.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        const messageDiv = document.getElementById('order-message');
        if(data.success) {
            messageDiv.innerHTML = `<p style="color:green;">Order placed successfully! Order ID: ${data.order_id}</p>`;
            // Clear cart visually
            document.querySelector('.order-items').innerHTML = '<p>Your cart is empty.</p>';
            document.querySelector('.checkout-summary').style.display = 'none';
        } else {
            messageDiv.innerHTML = `<p style="color:red;">Error: ${data.error}</p>`;
        }
    })
    .catch(err => {
        document.getElementById('order-message').innerHTML = `<p style="color:red;">Unexpected error occurred.</p>`;
        console.error(err);
    });
});
</script>


</body>
</html>
