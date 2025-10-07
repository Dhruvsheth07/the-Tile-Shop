<?php
session_start();
if (!isset($_SESSION['admin_id'])) { 
    header("Location: login.php"); 
    exit(); 
}
include "../db.php";

$message = "";
$messageType = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $stmt = $conn->prepare("INSERT INTO tiles (name, description, price, stock) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssdi", $name, $desc, $price, $stock);

    if ($stmt->execute()) {
        $message = "✅ Tile added successfully!";
        $messageType = "success";
    } else {
        $message = "❌ Error: " . $stmt->error;
        $messageType = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Tile | Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
      body {
          background-color: #f5f6fa;
          font-family: "Poppins", sans-serif;
      }
      .container {
          max-width: 600px;
          margin-top: 80px;
      }
      .card {
          border-radius: 15px;
          box-shadow: 0px 4px 20px rgba(0,0,0,0.1);
          border: none;
      }
      .card-title {
          color: #0d6efd;
          font-weight: bold;
      }
      .btn-primary {
          background-color: #0d6efd;
          border: none;
          transition: 0.3s;
      }
      .btn-primary:hover {
          background-color: #0b5ed7;
      }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top shadow-sm">
  <div class="container-fluid px-4">
    <a class="navbar-brand fw-bold" href="dashboard.php">TileTrade Admin</a>
    <div class="d-flex">
      <a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<!-- Page Content -->
<div class="container">
  <div class="card p-4">
    <h3 class="card-title mb-3 text-center">🧱 Add New Tile</h3>

    <?php if ($message): ?>
      <div class="alert alert-<?= $messageType ?> text-center">
        <?= htmlspecialchars($message) ?>
      </div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label for="name" class="form-label">Tile Name</label>
        <input type="text" class="form-control" id="name" name="name" placeholder="Enter tile name" required>
      </div>

      <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Enter tile description" required></textarea>
      </div>

      <div class="mb-3">
        <label for="price" class="form-label">Price (₹)</label>
        <input type="number" step="0.01" class="form-control" id="price" name="price" placeholder="Enter price" required>
      </div>

      <div class="mb-3">
        <label for="stock" class="form-label">Stock Quantity</label>
        <input type="number" class="form-control" id="stock" name="stock" placeholder="Enter stock quantity" required>
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-primary btn-lg">➕ Add Tile</button>
      </div>
    </form>
  </div>
</div>

</body>
</html>
