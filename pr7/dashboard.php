<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';
start_secure_session();
require_auth();

$userEmail = $_SESSION['userEmail'];
$userName = $_SESSION['userName'];

// Fetch latest tiles
$sql = "SELECT * FROM tiles ORDER BY created_at DESC";
$result = $conn->query($sql);
$tiles = [];
while ($row = $result->fetch_assoc()) {
    $tiles[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Tile Trading</title>
<link rel="stylesheet" href="layout.css">
<style>
body { margin:0; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#f9f7f4; color:#3E3E3E; }
.header { position: fixed; top:0; width:100%; background:white; box-shadow:0 2px 8px rgba(0,0,0,0.1); z-index:1000; }
nav { display:flex; justify-content:space-between; align-items:center; padding:1rem 5%; }
nav .logo { height:35px; }
nav .nav button { background:#D3A86B; color:white; border:none; padding:8px 16px; margin-left:10px; border-radius:20px; font-weight:bold; cursor:pointer; transition: all 0.3s ease; }
nav .nav button:hover { background:#77593d; transform:scale(1.05); }

main { width:90%; margin:120px auto 50px; } /* 120px to account for filter bar */
h2,h3 { text-align:center; margin-bottom:1rem; }

/* Filter Bar */
.filter-bar {
  display:flex;
  flex-wrap:wrap;
  gap:10px;
  justify-content:center;
  margin-bottom:20px;
}
.filter-bar input,
.filter-bar select,
.filter-bar button {
  padding:8px 12px;
  border-radius:6px;
  border:1px solid #ccc;
  font-size:14px;
}
.filter-bar button {
  background-color:#D3A86B;
  color:#fff;
  border:none;
  cursor:pointer;
  font-weight:bold;
}
.filter-bar button:hover {
  background-color:#a06d3d;
}

/* Tiles Grid */
.tiles-grid {
  display:grid;
  grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));
  gap:2rem;
}
.tile-card {
  background:white;
  border-radius:12px;
  box-shadow:0 6px 20px rgba(0,0,0,0.08);
  overflow:hidden;
  text-align:center;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.tile-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}
.tile-card img { width:100%; height:250px; object-fit:cover; }
.tile-info { padding:1rem; }
.tile-info p { margin:0.5rem 0; }
.shop-btn {
  margin:1rem;
  padding:8px 16px;
  border:none;
  border-radius:25px;
  background-color:#4caf50;
  color:#fff;
  font-weight:bold;
  cursor:pointer;
  transition: background 0.3s ease;
}
.shop-btn:hover { background-color:#388e3c; }

</style>
</head>
<body>

<header class="header">
  <nav>
    <a href="dashboard.php"><img class="logo" src="https://edge.sitecorecloud.io/thetileshop1d3a-thetileshop0508-prod580d-9d68/media/Feature/TTS/Header/TTS_logo-colorblack.svg?h=35&iar=0&w=288" alt="Logo"></a>
    <div class="nav">
      <a href="profile.php"><button>Profile</button></a>
      <a href="cart.php"><button>Cart</button></a>
      <a href="about us.html"><button>About Us</button></a>
      <a href="logout.php"><button>Logout</button></a>
    </div>
  </nav>
</header>

<main>
  <h2>Welcome, <?php echo htmlspecialchars($userName); ?>!</h2>
  <h3>Our Premium Collection</h3>

  <!-- Filter Bar -->
  <div class="filter-bar">
    <input type="text" id="search" placeholder="Search by name...">
    <select id="sizeFilter">
      <option value="">All Sizes</option>
      <?php
      // Extract unique sizes from tiles
      $sizes = array_unique(array_column($tiles, 'size'));
      foreach($sizes as $size) {
          echo '<option value="'.htmlspecialchars($size).'">'.htmlspecialchars($size).'</option>';
      }
      ?>
    </select>
    <input type="number" id="minPrice" placeholder="Min Price">
    <input type="number" id="maxPrice" placeholder="Max Price">
    <button onclick="applyFilters()">Filter</button>
  </div>

  <div class="tiles-grid" id="tilesGrid">
    <?php foreach($tiles as $tile): ?>
      <div class="tile-card" data-name="<?php echo strtolower($tile['name']); ?>" data-size="<?php echo $tile['size']; ?>" data-price="<?php echo $tile['price']; ?>">
        <img src="<?php echo htmlspecialchars($tile['img']); ?>" alt="<?php echo htmlspecialchars($tile['name']); ?>">
        <div class="tile-info">
          <p><b><?php echo htmlspecialchars($tile['name']); ?></b></p>
          <p>Size: <?php echo htmlspecialchars($tile['size']); ?></p>
          <p><b>Price: ₹<?php echo htmlspecialchars($tile['price']); ?>/sq.ft.</b></p>
          <p>Stock: <?php echo htmlspecialchars($tile['stock']); ?></p>
        </div>
        <button class="shop-btn" onclick="window.location.href='product.php?id=<?php echo $tile['id']; ?>'">Shop Now</button>
      </div>
    <?php endforeach; ?>
  </div>
</main>

<script>
function applyFilters() {
  const search = document.getElementById('search').value.toLowerCase();
  const size = document.getElementById('sizeFilter').value;
  const minPrice = parseFloat(document.getElementById('minPrice').value) || 0;
  const maxPrice = parseFloat(document.getElementById('maxPrice').value) || Infinity;

  const tiles = document.querySelectorAll('.tile-card');
  tiles.forEach(tile => {
    const name = tile.getAttribute('data-name');
    const tileSize = tile.getAttribute('data-size');
    const price = parseFloat(tile.getAttribute('data-price'));

    if (name.includes(search) && (size === "" || tileSize === size) && price >= minPrice && price <= maxPrice) {
      tile.style.display = '';
    } else {
      tile.style.display = 'none';
    }
  });
}
</script>

</body>
</html>
