<?php
session_start();

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Load cart from cookie if available and session is empty
if (empty($_SESSION['cart']) && isset($_COOKIE['cart'])) {
    $_SESSION['cart'] = json_decode($_COOKIE['cart'], true);
}

// Handle add/update/remove actions via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? '';
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? 0;
    $image = $_POST['image'] ?? '';
    $quantity = intval($_POST['quantity'] ?? 1);

    if ($action === 'add') {
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] === $id) {
                $item['quantity'] += $quantity;
                $found = true;
                break;
            }
        }
        if (!$found) {
            $_SESSION['cart'][] = [
                'id' => $id,
                'name' => $name,
                'price' => $price,
                'image' => $image,
                'quantity' => $quantity
            ];
        }
    } elseif ($action === 'update') {
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] === $id) {
                $item['quantity'] = $quantity;
            }
        }
    } elseif ($action === 'remove') {
        $_SESSION['cart'] = array_filter($_SESSION['cart'], fn($item) => $item['id'] !== $id);
    }

    // Save cart to cookie for persistence (expires in 7 days)
    setcookie('cart', json_encode($_SESSION['cart']), time() + 7*24*60*60, "/");

    // Redirect to avoid form resubmission
    header("Location: cart.php");
    exit;
}

$cart = $_SESSION['cart'];
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shopping Cart - Tile Shop</title>
  <link rel="stylesheet" href="cart.css">
</head>
<body>
  <header class="header">
    <nav>
      <img class="logo" src="https://edge.sitecorecloud.io/thetileshop1d3a-thetileshop0508-prod580d-9d68/media/Feature/TTS/Header/TTS_logo-colorblack.svg?h=35&iar=0&w=288" alt="Website Logo">
      <div class="nav">
        <a href="dashboard.php"><button class="nav-btn">Dashboard</button></a>
        <a href="profile.html"><button class="nav-btn">Profile</button></a>
        <a href="about us.html"><button class="nav-btn">About Us</button></a>
      </div>
    </nav>
  </header>

  <main class="cart-container">
    <div class="cart-header">
      <h1>🛒 Shopping Cart</h1>
      <p class="cart-subtitle">Review your selected tiles</p>
    </div>

    <div class="cart-content">
      <div class="cart-items">
        <?php if(empty($cart)): ?>
          <p>Your cart is empty.</p>
        <?php else: ?>
          <?php foreach($cart as $item): ?>
            <div class="cart-item">
              <div class="item-image">
                <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
              </div>
              <div class="item-details">
                <h3><?= htmlspecialchars($item['name']) ?></h3>
                <p class="item-price">₹<?= number_format($item['price']) ?>/sq. ft.</p>
                <form method="post" class="quantity-form">
                  <input type="hidden" name="action" value="update">
                  <input type="hidden" name="id" value="<?= htmlspecialchars($item['id']) ?>">
                  <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1">
                  <button type="submit">Update</button>
                </form>
              </div>
              <div class="item-total">
                <p class="total-price">₹<?= number_format($item['price'] * $item['quantity']) ?></p>
                <form method="post">
                  <input type="hidden" name="action" value="remove">
                  <input type="hidden" name="id" value="<?= htmlspecialchars($item['id']) ?>">
                  <button type="submit" class="remove-btn">Remove</button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <?php if(!empty($cart)): ?>
      <div class="cart-summary">
        <?php 
          $subtotal = array_sum(array_map(fn($i)=>$i['price']*$i['quantity'], $cart));
          $shipping = 200;
          $tax = $subtotal * 0.10;
          $total = $subtotal + $shipping + $tax;
        ?>
        <h2>Order Summary</h2>
        <div class="summary-item">
          <span>Subtotal (<?= array_sum(array_column($cart,'quantity')) ?> sq. ft.)</span>
          <span>₹<?= number_format($subtotal) ?></span>
        </div>
        <div class="summary-item">
          <span>Shipping</span>
          <span>₹<?= number_format($shipping) ?></span>
        </div>
        <div class="summary-item">
          <span>Tax</span>
          <span>₹<?= number_format($tax) ?></span>
        </div>
        <div class="summary-total">
          <span>Total</span>
          <span>₹<?= number_format($total) ?></span>
        </div>
        <a href="checkout.php"><button class="checkout-btn">Proceed to Checkout</button></a>
        <a href="dashboard.php"><button class="continue-shopping">Continue Shopping</button></a>
      </div>
      <?php endif; ?>
    </div>

    <?php if(empty($cart)): ?>
      <div class="empty-cart">
        <div class="empty-cart-content">
          <h2>Your cart is empty</h2>
          <p>Looks like you haven't added any tiles to your cart yet.</p>
          <a href="dashboard.php"><button class="continue-shopping">Start Shopping</button></a>
        </div>
      </div>
    <?php endif; ?>
  </main>

  <footer>
    <table width="90%">
      <tr>
        <td align="left">
          <a href="https://www.instagram.com/?hl=en">Instagram</a><br>
          <a href="https://www.facebook.com/">Facebook</a><br>
          <a href="https://x.com/?lang=en">X</a><br>
        </td>
        <td align="right">
          <p>Contact Us</p>
          <p>Phone: &#128222; +91 99924 77552</p>
          <a href="review.html">Reviews of our products</a><br>
          <a href="faq.html">FAQ ques</a><br>
        </td>
      </tr>
    </table>
  </footer>
</body>
</html>
