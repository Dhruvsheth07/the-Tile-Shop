<?php
// --- DB CONNECTION ---
$conn = new mysqli("localhost", "root", "", "tile_trade");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- GET TILE ID ---
$tileId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$tile = null;
$relatedTiles = [];

// --- FETCH TILE DATA ---
if ($tileId > 0) {
    $stmt = $conn->prepare("SELECT * FROM tiles WHERE id = ?");
    $stmt->bind_param("i", $tileId);
    $stmt->execute();
    $result = $stmt->get_result();
    $tile = $result->fetch_assoc();
    $stmt->close();
}

// --- FETCH RELATED TILES ---
if ($tileId > 0) {
    $stmt = $conn->prepare("SELECT * FROM tiles WHERE id != ? ORDER BY RAND() LIMIT 3");
    $stmt->bind_param("i", $tileId);
    $stmt->execute();
    $relatedTiles = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $tile ? htmlspecialchars($tile['name']) : 'Tile Details'; ?></title>
<style>
body{font-family:'Segoe UI',Tahoma,sans-serif;background:#f5f5f5;margin:0;padding:0;}
.header{background:#fff;position:fixed;top:0;width:100%;z-index:1000;box-shadow:0 2px 8px rgba(0,0,0,0.1);padding:10px 5%;}
.container{max-width:1300px;margin:120px auto 50px;background:#fff;padding:30px;border-radius:12px;box-shadow:0 8px 30px rgba(0,0,0,0.12);display:flex;flex-wrap:wrap;gap:30px;}
.tile-images{flex:1;min-width:300px;}
.tile-main-image{width:100%;border-radius:12px;object-fit:cover;box-shadow:0 8px 20px rgba(0,0,0,0.15);margin-bottom:15px;}
.tile-details{flex:1;min-width:300px;}
.tile-title{font-size:2rem;font-weight:bold;margin-bottom:10px;color:#3d3d3d;}
.tile-price{font-size:1.5rem;color:#D3A86B;margin-bottom:20px;}
.tile-description{margin-bottom:20px;line-height:1.6;color:#555;}
.tile-buttons{display:flex;gap:15px;margin-top:20px;}
#shop-btn,.tile-buttons button{padding:12px 25px;border-radius:25px;border:none;font-weight:bold;cursor:pointer;transition:transform 0.2s ease,background-color 0.3s ease;}
#shop-btn,.add-cart{background:#D3A86B;color:#fff;}
#shop-btn:hover,.add-cart:hover{background:#b78c55;transform:scale(1.05);}
.buy-now{background:#3d3d3d;color:#fff;}
.buy-now:hover{background:#1c1c1c;transform:scale(1.05);}
.related-section{max-width:1300px;margin:10px auto;padding:20px;}
.related-grid{display:flex;flex-wrap:wrap;gap:20px;}
.related-card{background:#fff;border-radius:12px;padding:20px;text-align:center;box-shadow:0 8px 20px rgba(0,0,0,0.1);transition:transform 0.2s ease,box-shadow 0.2s ease;
 width: 350px; height: auto;}
.related-card img {
  width: 100%;
  height: 180px;   /* ✅ uniform height */
  object-fit: cover;  /* ✅ keeps proportions while cropping */
  border-radius: 8px;
  margin-bottom: 10px;
}

.related-card:hover{transform:scale(1.05);box-shadow:0 12px 25px rgba(0,0,0,0.15);}
@media(max-width:768px){.container{flex-direction:column;}.tile-images,.tile-details{min-width:100%;}.related-card{flex:1 1 45%;}}
.error-msg{max-width:600px;margin:150px auto;padding:30px;text-align:center;background:#fff3f3;border:1px solid #ffcccc;color:#cc0000;border-radius:10px;}
</style>
</head>
<body>

<header class="header">
  <nav>
    <img class="logo" src="https://edge.sitecorecloud.io/thetileshop1d3a-thetileshop0508-prod580d-9d68/media/Feature/TTS/Header/TTS_logo-colorblack.svg?h=35&iar=0&w=288" alt="Logo" height="35">
  </nav>
</header>

<?php if ($tile): ?>
<div class="container">
  <div class="tile-images">
    <img class="tile-main-image" src="<?php echo htmlspecialchars($tile['img']); ?>" alt="<?php echo htmlspecialchars($tile['name']); ?>">
  </div>
  <div class="tile-details">
    <div class="tile-title"><?php echo htmlspecialchars($tile['name']); ?></div>
    <div class="tile-price">₹<?php echo htmlspecialchars($tile['price']); ?>/sq. ft.</div>
    <div class="tile-description"><?php echo htmlspecialchars($tile['description']); ?></div>
    <p><b>Size:</b> <?php echo htmlspecialchars($tile['size']); ?></p>
    <div class="tile-buttons">
      <button class="add-cart" onclick="addToCart(<?php echo $tile['id']; ?>)">Add to Cart</button>
      <button class="buy-now" onclick="buyNow(<?php echo $tile['id']; ?>)">Buy Now</button>
    </div>
  </div>
</div>
<?php else: ?>
  <div class="error-msg">
    <h2>Tile Not Found</h2>
    <p>Sorry, the tile you’re looking for doesn’t exist or has been removed.</p>
    <a href="dashboard.php">← Back to Dashboard</a>
  </div>
<?php endif; ?>

<?php if ($relatedTiles): ?>
<div class="related-section">
  <h2>You Might Also Like</h2>
  <div class="related-grid">
    <?php foreach ($relatedTiles as $r): ?>
      <div class="related-card">
        <img src="<?php echo htmlspecialchars($r['img']); ?>" alt="<?php echo htmlspecialchars($r['name']); ?>">
        <p><b><?php echo htmlspecialchars($r['name']); ?></b></p>
        <p>Size: <?php echo htmlspecialchars($r['size']); ?></p>
        <p>₹<?php echo htmlspecialchars($r['price']); ?>/sq. ft.</p>
        <button id="shop-btn" onclick="window.location.href='product.php?id=<?php echo $r['id']; ?>'">Shop Now</button>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<script>
function addToCart(id) {
    const tileData = {
        id: <?php echo $tile['id']; ?>,
        name: "<?php echo addslashes($tile['name']); ?>",
        price: <?php echo $tile['price']; ?>,
        image: "<?php echo addslashes($tile['img']); ?>",
        quantity: 1,
        action: "add"
    };

    fetch('cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: new URLSearchParams(tileData)
    })
    .then(response => {
        if (response.ok) return response.text();
    })
    .then(() => {
        alert("Added to cart!");
    })
    .catch(err => console.error(err));
}

function buyNow(id) {
    addToCart(id);
    window.location.href = "cart.php"; // redirect to cart for checkout
}
</script>



</body>
</html>
