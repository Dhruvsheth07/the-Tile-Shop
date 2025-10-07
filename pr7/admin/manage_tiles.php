<?php
session_start();
if (!isset($_SESSION['admin_id'])) { 
    header("Location: login.php"); 
    exit(); 
}
include "../db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Tiles | Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: "Poppins", sans-serif;
    }
    .navbar {
      background-color: #0d6efd;
    }
    .navbar-brand {
      color: white !important;
    }
    .tile-card {
      border: none;
      border-radius: 15px;
      box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
      transition: transform 0.2s ease;
    }
    .tile-card:hover {
      transform: translateY(-4px);
    }
    .btn-danger {
      background-color: #dc3545;
      border: none;
    }
    .btn-danger:hover {
      background-color: #bb2d3b;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg shadow-sm">
  <div class="container-fluid px-4">
    <a class="navbar-brand fw-bold" href="dashboard.php">TileTrade Admin</a>
  </div>
</nav>

<div class="container mt-5 pt-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">🧱 Manage Tiles</h2>
    <a href="add_tile.php" class="btn btn-primary">➕ Add New Tile</a>
  </div>

  <div class="row g-4">
    <?php
    $result = $conn->query("SELECT * FROM tiles ORDER BY created_at DESC");
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '
            <div class="col-md-4">
              <div class="card tile-card p-3 h-100">
                <div class="card-body">
                  <h5 class="card-title fw-bold">'.$row['name'].'</h5>
                  <p class="card-text text-muted" style="min-height: 80px;">'.substr($row['description'], 0, 100).'...</p>
                  <p class="mb-1"><strong>Price:</strong> ₹'.$row['price'].'</p>
                  <p><strong>Stock:</strong> <span id="stock_'.$row['id'].'">'.$row['stock'].'</span></p>
                  <div class="d-flex justify-content-between mt-3">
                    <button class="btn btn-warning btn-sm" onclick="openEditModal('.$row['id'].', '.$row['stock'].')">✏️ Edit Stock</button>
                    <a href="delete_tile.php?id='.$row['id'].'" class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure you want to delete this tile?\')">🗑️ Delete</a>
                  </div>
                </div>
              </div>
            </div>';
        }
    } else {
        echo "<p class='text-center text-muted'>No tiles found.</p>";
    }
    ?>
  </div>
</div>

<!-- Edit Stock Modal -->
<div class="modal fade" id="editStockModal" tabindex="-1" aria-labelledby="editStockLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="update_stock.php" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="editStockLabel">Edit Tile Stock</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="tile_id" id="tile_id">
        <div class="mb-3">
          <label for="stock" class="form-label">New Stock Quantity</label>
          <input type="number" class="form-control" id="new_stock" name="new_stock" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function openEditModal(id, stock) {
    document.getElementById('tile_id').value = id;
    document.getElementById('new_stock').value = stock;
    var modal = new bootstrap.Modal(document.getElementById('editStockModal'));
    modal.show();
  }
</script>

</body>
</html>
