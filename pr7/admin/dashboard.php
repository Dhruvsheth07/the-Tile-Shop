<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$adminName = $_SESSION['admin_name'] ?? "Admin";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | TileTrade</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f9f7f4;
      color: #3E3E3E;
    }

    /* Header */
    .header {
      position: fixed;
      top: 0;
      width: 100%;
      background: white;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      z-index: 1000;
    }

    nav {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 5%;
    }

    nav .logo {
      font-size: 1.5rem;
      font-weight: bold;
      color: #3E3E3E;
    }

    nav .nav {
      display: flex;
      align-items: center;
    }

    nav .nav span {
      margin-right: 15px;
      font-weight: 500;
    }

    nav .nav button {
      background: #D3A86B;
      color: white;
      border: none;
      padding: 8px 16px;
      margin-left: 10px;
      border-radius: 20px;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    nav .nav button:hover {
      background: #77593d;
      transform: scale(1.05);
    }

    main {
      width: 90%;
      margin: 120px auto 50px;
    }

    h2 {
      text-align: center;
      margin-bottom: 2rem;
      font-weight: bold;
    }

    /* Cards Grid */
    .dashboard-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 2rem;
    }

    .dashboard-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
      padding: 2rem 1.5rem;
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .dashboard-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
    }

    .dashboard-card h5 {
      font-weight: bold;
      margin-bottom: 0.8rem;
    }

    .dashboard-card p {
      color: #6c757d;
      font-size: 0.9rem;
      margin-bottom: 1.5rem;
    }

    .dashboard-card a {
      background-color: #D3A86B;
      color: white;
      border: none;
      padding: 8px 16px;
      border-radius: 25px;
      font-weight: bold;
      text-decoration: none;
      transition: background 0.3s ease;
    }

    .dashboard-card a:hover {
      background-color: #a06d3d;
    }
  </style>
</head>
<body>

<!-- Header -->
<header class="header">
  <nav>
    <div class="logo">🧱 TheTileShop Admin</div>
    <div class="nav">
      <span>👋 Welcome, <?= htmlspecialchars($adminName) ?>!</span>
      <button onclick="window.location.href='logout.php'">Logout</button>
    </div>
  </nav>
</header>

<!-- Main Dashboard -->
<main>
  <h2>Admin Dashboard</h2>
  <div class="dashboard-grid">

    <!-- Add Tiles -->
    <div class="dashboard-card">
      <h5>➕ Add Tiles</h5>
      <p>Upload new tiles to your inventory.</p>
      <a href="add_tile.php">Add Tiles</a>
    </div>

    <!-- Manage Tiles -->
    <div class="dashboard-card">
      <h5>🧱 Manage Tiles</h5>
      <p>Edit, update, or remove existing tiles.</p>
      <a href="manage_tiles.php">Manage Tiles</a>
    </div>

    <!-- Manage Users -->
    <div class="dashboard-card">
      <h5>👥 Manage Users</h5>
      <p>View, edit, or delete registered users.</p>
      <a href="manage_users.php">Manage Users</a>
    </div>

    <!-- View Website -->
    <div class="dashboard-card">
      <h5>🌐 View Website</h5>
      <p>Preview how your tiles appear on the live site.</p>
      <a href="../dashboard.php" target="_blank">Open Shop</a>
    </div>

  </div>
</main>

</body>
</html>
