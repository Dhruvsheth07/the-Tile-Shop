<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';
start_secure_session();
require_auth();

// Get logged-in user ID
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header('Location: login.php?error=Please+log+in');
    exit;
}

// Fetch all orders for this user
$stmt = $conn->prepare("SELECT id, order_data, total, created_at FROM orders WHERE user_id=? ORDER BY created_at DESC");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$orders = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Orders</title>
<style>
.header {
  background-color: var(--white);
  position: fixed;
  box-shadow: 0 2px 8px var(--shadow);
  padding: 1rem 5%;
}

nav {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
}

.logo {
  height: 40px;
  transition: transform 0.3s ease;
}

.logo:hover {
  transform: scale(1.05);
}

.search {
  display: flex;
  align-items: center;
  background: var(--light-gray);
  padding: 0.4rem 0.8rem;
  border-radius: 10px;
  gap: 0.5rem;
  flex: 1;
  max-width: 300px;
  margin: 0 1rem;
}

.search input {
  border: none;
  background: transparent;
  outline: none;
  font-size: 0.95rem;
  width: 100%;
}

.nav {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}

.nav-btn {
  background-color: var(--accent);
  color: var(--white);
  border: none;
  padding: 8px 16px;
  border-radius: 20px;
  font-weight: bold;
  cursor: pointer;
  text-decoration: none;
  transition: background-color 0.3s ease;
}

.nav-btn:hover {
  background-color: #a06d3d;
}

/* Push content below fixed header */
body {
  padding-top: 80px;
}
* { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; scroll-behavior: smooth; }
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
}
body { background-color: var(--light); color: var(--primary); padding: 20px 5%; min-height: 100vh; }

/* Header */
.header { background-color: var(--white); position: fixed; top: 0; width: 100%; z-index: 1000; box-shadow: 0 2px 8px var(--shadow); padding: 1rem 5%; }
.header h1 { color: var(--primary); }

/* Orders Container */
.orders-container { margin-top: 80px; display: grid; gap: 1.5rem; }

/* Order Card */
.order-card { background: var(--white); border-radius: 15px; padding: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.08); animation: slideIn 0.5s ease; }
.order-card h3 { font-size: 1.4rem; color: var(--primary); margin-bottom: 0.5rem; }
.order-card p { color: var(--gray); margin-bottom: 1rem; font-size: 0.95rem; }

/* Order Items */
.order-item { display: grid; grid-template-columns: 1fr auto; padding: 0.75rem 0; border-bottom: 1px solid #eee; }
.order-item:last-child { border-bottom: none; }
.order-item span:first-child { color: var(--primary); }
.order-item span:last-child { color: var(--accent); font-weight: bold; text-align: right; }

/* Animations */
@keyframes slideIn { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }

/* Responsive */
@media (max-width: 768px) {
  .order-item { grid-template-columns: 1fr 1fr; gap: 0.5rem; }
}
@media (max-width: 480px) {
  .order-card { padding: 1.5rem; }
  .order-card h3 { font-size: 1.2rem; }
  .order-card p { font-size: 0.9rem; }
}
</style>
</head>
<body>

<header class="header">
  <nav>
    <a href="dashboard.php"><img class="logo" src="https://edge.sitecorecloud.io/thetileshop1d3a-thetileshop0508-prod580d-9d68/media/Feature/TTS/Header/TTS_logo-colorblack.svg?h=35&iar=0&w=288" alt="Website Logo"></a>
    
    <div class="search">
      <img src="https://edge.sitecorecloud.io/thetileshop1d3a-thetileshop0508-prod580d-9d68/media/Feature/TTS/Header/Search-Bar/search.svg?iar=0" alt="Search">
      <input type="text" placeholder="Search">
    </div>

    <div class="nav">
      <a href="profile.php" class="nav-btn">Profile</a>
      <a href="logout.php" class="nav-btn">Logout</a>
    </div>
  </nav>
</header>

<div class="orders-container">

<?php if (empty($orders)): ?>
  <p style="text-align:center; color:var(--gray); font-size:1.1rem;">You have not placed any orders yet.</p>
<?php else: ?>
  <?php foreach ($orders as $order):
      $items = json_decode($order['order_data'], true);
  ?>
    <div class="order-card">
      <h3>Order #<?= htmlspecialchars($order['id']) ?> | Total: ₹<?= number_format($order['total']) ?></h3>
      <p>Placed on: <?= htmlspecialchars($order['created_at']) ?></p>
      <?php foreach ($items as $item): ?>
        <div class="order-item">
          <span><?= htmlspecialchars($item['name']) ?> (<?= $item['quantity'] ?>)</span>
          <span>₹<?= number_format($item['price'] * $item['quantity']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

</div>

</body>
</html>
