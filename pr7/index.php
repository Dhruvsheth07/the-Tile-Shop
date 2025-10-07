<?php
include "db.php"; // include your database connection file

// Fetch all tiles
$result = $conn->query("SELECT * FROM tiles ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LuxeTile | Home</title>
  <style>
    /* ✅ Same styling you had earlier — shortened for clarity */
    *{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
    body{background:#f5f5f5;}
    nav{display:flex;justify-content:space-between;align-items:center;padding:1rem 5%;background:white;position:sticky;top:0;width:100%;box-shadow:0 2px 8px rgba(0,0,0,0.1);}
    .logo{height:35px;}
    .nav button{background:#D3A86B;color:white;border:none;padding:8px 16px;margin-left:10px;border-radius:20px;font-weight:bold;cursor:pointer;}
     .imag img {
    width: 90%;
    height: auto;
  }

.hero {
    margin-top: 30px;
  position: relative;
  background: url("background_index.webp") no-repeat center center/cover;
  height: 500px;
  width:80%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.hero-overlay {
  padding: 2rem 3rem;
  text-align: center;
  color: white;
  border-radius: 10px;
  animation: fadeIn 1.2s ease;
}

.hero-overlay h1 {
  font-size: 3rem;
  margin-bottom: 1rem;
  font-weight: bold;
}
.hero-overlay p {
  font-size: 1.2rem;
  margin-bottom: 2rem;
  line-height: 1.5;
  max-width: 600px;
  margin-left: auto;
  margin-right: auto;
}
.hero-overlay button {
  background-color: white;
  color: #333;
  border: none;
  padding: 12px 28px;
  font-size: 1rem;
  font-weight: bold;
  border-radius: 8px;
  cursor: pointer;
  transition: background-color 0.3s ease, transform 0.2s ease;
}
.hero-overlay button:hover {
  background-color: #d3a86b;
  color: white;
  transform: scale(1.05);
}    
table{border-spacing:50px;}
    .product1{background:white;padding:1rem;border-radius:12px;box-shadow:0 5px 15px rgba(0,0,0,0.1);width:270px;text-align:center;transition:transform 0.3s;}
    .product1:hover{transform:scale(1.05);}
    .product1 img{border-radius:8px;width:250px;height:250px;object-fit:cover;}
    .product1 button{background:#D3A86B;color:white;border:none;padding:8px 16px;border-radius:20px;font-weight:bold;cursor:pointer;}
    footer{background:white;margin-top:50px;box-shadow:0 -2px 8px rgba(0,0,0,0.1);}
  </style>
</head>
<body>
  <header>
    <nav>
      <img class="logo" src="https://edge.sitecorecloud.io/thetileshop1d3a-thetileshop0508-prod580d-9d68/media/Feature/TTS/Header/TTS_logo-colorblack.svg?h=35&iar=0&w=288" alt="Website Logo">
      <div class="nav">
        <a href="login.php"><button>Sign In</button></a>
        <a href="about us.html"><button>About Us</button></a>
        <a href="contactus.html"><button>Contact Us</button></a>
      </div>
    </nav>
  </header>
  <center>
  <section class="hero">
  <div class="hero-overlay">
    <h1>Large Format Favorites</h1>
    <p>
      Only at LuxeTile, explore our exclusive large-format marble collection with
      high-performance porcelain. Stylish. Durable. Timeless.
    </p>
    <a href="login.php"><button>SHOP NOW</button></a>
  </div>
</section>
</center>
  <center>
  <table>
    <tr>
    <?php
    if ($result->num_rows > 0) {
        $count = 0;
        while ($row = $result->fetch_assoc()) {
            if ($count > 0 && $count % 3 == 0) echo "</tr><tr>"; 
            echo "
            <td class='product1'>
                <img src='" . htmlspecialchars($row['img']) . "' alt='" . htmlspecialchars($row['name']) . "'>
                <p><b>" . htmlspecialchars($row['name']) . "</b></p>
                <p><b>₹" . htmlspecialchars($row['price']) . " /sq. ft.</b></p>
                <a href='product.php?id=" . $row['id'] . "'><button>SHOP NOW</button></a>
            </td>";
            $count++;
        }
    } else {
        echo "<td colspan='3'><h3>No tiles found.</h3></td>";
    }
    ?>
    </tr>
  </table>
  </center>
  <footer>
    <table width="90%">
      <tr>
        <td align="left">
          <a href="https://www.instagram.com">Instagram</a><br>
          <a href="https://www.facebook.com">Facebook</a><br>
          <a href="https://x.com">X</a><br>
        </td>
        <td align="right">
          <p>📞 +91 99924 77552</p>
          <a href="review.html">Reviews</a><br>
          <a href="faq.html">FAQ</a><br>
        </td>
      </tr>
    </table>
  </footer>

</body>
</html>
