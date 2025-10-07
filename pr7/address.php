<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

start_secure_session();
require_auth();

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header('Location: login.php?error=Please+log+in');
    exit;
}

// Handle add/edit/delete actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $name = $_POST['name'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $line1 = $_POST['line1'] ?? '';
        $line2 = $_POST['line2'] ?? '';
        $city = $_POST['city'] ?? '';
        $state = $_POST['state'] ?? '';
        $zip = $_POST['zip'] ?? '';

        if ($name && $phone && $line1 && $city && $state && $zip) {
            $stmt = $conn->prepare("INSERT INTO addresses (user_id, name, phone, line1, line2, city, state, zip, is_default) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0)");
            $stmt->bind_param("isssssss", $user_id, $name, $phone, $line1, $line2, $city, $state, $zip);
            $stmt->execute();
            $stmt->close();
        }
    } elseif ($action === 'delete') {
        $addr_id = $_POST['address_id'] ?? 0;
        $stmt = $conn->prepare("DELETE FROM addresses WHERE id=? AND user_id=?");
        $stmt->bind_param("ii", $addr_id, $user_id);
        $stmt->execute();
        $stmt->close();
    } elseif ($action === 'set_default') {
        $addr_id = $_POST['address_id'] ?? 0;
        // unset previous default
        $conn->query("UPDATE addresses SET is_default=0 WHERE user_id=$user_id");
        // set new default
        $stmt = $conn->prepare("UPDATE addresses SET is_default=1 WHERE id=? AND user_id=?");
        $stmt->bind_param("ii", $addr_id, $user_id);
        $stmt->execute();
        $stmt->close();
    }

   // After inserting the address
header('Location: dashboard.php?success=Address+added');
exit;

}

// Fetch all addresses
$stmt = $conn->prepare("SELECT id, name, phone, line1, line2, city, state, zip, is_default FROM addresses WHERE user_id=? ORDER BY is_default DESC, id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$addresses = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your Addresses - Tile Trading</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
  --primary: #3E3E3E;
  --accent: #D3A86B;
  --white: #ffffff;
  --shadow: rgba(0,0,0,0.1);
  --gray: #666;
  --light: #F9F7F4;
}

body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: var(--light);
  color: var(--primary);
  padding-top: 80px;
  margin: 0;
}

.header {
  background: var(--white);
  position: fixed;
  top: 0;
  width: 100%;
  z-index: 1000;
  box-shadow: 0 2px 8px var(--shadow);
}

nav {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 5%;
  flex-wrap: wrap;
}

.logo { height: 40px; }

.search {
  display: flex;
  align-items: center;
  background: #f5f5f5;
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
  width: 100%;
}

.nav { display: flex; gap: 10px; flex-wrap: wrap; }

.nav-btn {
  background-color: var(--accent);
  color: var(--white);
  border: none;
  padding: 8px 16px;
  border-radius: 20px;
  font-weight: bold;
  cursor: pointer;
  text-decoration: none;
  transition: 0.3s;
}

.nav-btn:hover { background-color: #a06d3d; }

.container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }

h1 { color: var(--primary); margin-bottom: 20px; }

.address-card {
  background: var(--white);
  border-radius: 15px;
  padding: 20px;
  margin-bottom: 15px;
  box-shadow: 0 4px 15px var(--shadow);
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
}

.address-info { max-width: 75%; }
.address-info p { margin: 4px 0; }

.address-actions form { display: inline-block; margin-left: 5px; }
.address-actions button {
  background: var(--accent);
  color: var(--white);
  border: none;
  padding: 6px 12px;
  border-radius: 10px;
  cursor: pointer;
  font-size: 0.9rem;
  margin-top: 5px;
}
.address-actions button.delete { background: #f44336; }

.address-actions button:hover { opacity: 0.9; }

.add-address {
  background: var(--white);
  padding: 20px;
  border-radius: 15px;
  box-shadow: 0 4px 15px var(--shadow);
  margin-bottom: 20px;
}

.add-address input {
  width: 100%;
  padding: 10px;
  margin-bottom: 10px;
  border-radius: 10px;
  border: 1px solid #ccc;
}

.add-address button {
  background: var(--accent);
  color: var(--white);
  border: none;
  padding: 10px 20px;
  border-radius: 20px;
  cursor: pointer;
  font-weight: bold;
}

.add-address button:hover { background: #a06d3d; }
</style>
</head>
<body>

<header class="header">
  <nav>
    <a href="dashboard.php"><img class="logo" src="https://edge.sitecorecloud.io/thetileshop1d3a-thetileshop0508-prod580d-9d68/media/Feature/TTS/Header/TTS_logo-colorblack.svg?h=35&iar=0&w=288" alt="Logo"></a>
    <div class="search">
      <img src="https://edge.sitecorecloud.io/thetileshop1d3a-thetileshop0508-prod580d-9d68/media/Feature/TTS/Header/Search-Bar/search.svg" alt="">
      <input type="text" placeholder="Search">
    </div>
    <div class="nav">
      <a href="dashboard.php" class="nav-btn">Dashboard</a>
      <a href="orders.php" class="nav-btn">Orders</a>
      <a href="logout.php" class="nav-btn">Logout</a>
    </div>
  </nav>
</header>

<div class="container">
  <h1>Your Addresses</h1>

  <!-- Add New Address -->
  <div class="add-address">
    <form method="POST">
      <input type="hidden" name="action" value="add">
      <input type="text" name="name" placeholder="Name" required>
      <input type="text" name="phone" placeholder="Phone" required>
      <input type="text" name="line1" placeholder="Address Line 1" required>
      <input type="text" name="line2" placeholder="Address Line 2">
      <input type="text" name="city" placeholder="City" required>
      <input type="text" name="state" placeholder="State" required>
      <input type="text" name="zip" placeholder="ZIP Code" required>
      <button type="submit">Add Address</button>
    </form>
  </div>

  <!-- Existing Addresses -->
  <?php if(empty($addresses)): ?>
    <p>No addresses saved yet.</p>
  <?php else: ?>
    <?php foreach($addresses as $addr): ?>
      <div class="address-card">
        <div class="address-info">
          <p><strong><?= htmlspecialchars($addr['name']) ?></strong> <?= $addr['is_default'] ? '(Default)' : '' ?></p>
          <p><?= htmlspecialchars($addr['line1']) ?>, <?= htmlspecialchars($addr['line2']) ?></p>
          <p><?= htmlspecialchars($addr['city']) ?>, <?= htmlspecialchars($addr['state']) ?> - <?= htmlspecialchars($addr['zip']) ?></p>
          <p>Phone: <?= htmlspecialchars($addr['phone']) ?></p>
        </div>
        <div class="address-actions">
          <?php if(!$addr['is_default']): ?>
            <form method="POST">
              <input type="hidden" name="action" value="set_default">
              <input type="hidden" name="address_id" value="<?= $addr['id'] ?>">
              <button type="submit">Set Default</button>
            </form>
          <?php endif; ?>
          <form method="POST">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="address_id" value="<?= $addr['id'] ?>">
            <button type="submit" class="delete">Delete</button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

</body>
</html>
