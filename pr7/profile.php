<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';
start_secure_session();
require_auth();

$email = $_SESSION['userEmail'];

// Fetch username and phone from DB
$stmt = $conn->prepare("SELECT username, phone FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($username, $phone);
$stmt->fetch();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile - Tile Trading</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* Theme */
body {
  margin:0;
  font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background:#f9f7f4;
  color:#3E3E3E;
}

/* Header */
.header {
  position: fixed;
  top:0;
  width:100%;
  background:white;
  box-shadow:0 2px 8px rgba(0,0,0,0.1);
  z-index:1000;
}
nav {
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:1rem 5%;
}
nav .logo {
  height:35px;
}
nav .nav button {
  background:#D3A86B;
  color:white;
  border:none;
  padding:8px 16px;
  margin-left:10px;
  border-radius:20px;
  font-weight:bold;
  cursor:pointer;
  transition: all 0.3s ease;
}
nav .nav button:hover {
  background:#77593d;
  transform:scale(1.05);
}

/* Main content */
main {
  width:90%;
  margin:120px auto 50px;
}
h2, h3 {
  text-align:center;
  margin-bottom:1rem;
}

/* Profile Card */
.profile-card {
  background:white;
  border-radius:16px;
  padding:25px 30px;
  box-shadow:0 6px 20px rgba(0,0,0,0.08);
  display:flex;
  align-items:center;
  gap:25px;
  max-width:700px;
  margin:0 auto 40px auto;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.profile-card:hover {
  transform:translateY(-3px);
  box-shadow:0 12px 25px rgba(0,0,0,0.15);
}
.profile-card img {
  width:110px;
  height:110px;
  border-radius:50%;
  border:4px solid #D3A86B;
  object-fit:cover;
}
.profile-info h2 {
  margin:0;
  color:#77593d;
  font-size:22px;
}
.profile-info p {
  margin:5px 0;
  color:#555;
}

/* Dashboard Grid */
.grid {
  display:grid;
  grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));
  gap:1.5rem;
  width:90%;
  margin:0 auto;
}
.card {
  background:white;
  border-radius:12px;
  padding:25px;
  box-shadow:0 6px 20px rgba(0,0,0,0.08);
  text-align:center;
  cursor:pointer;
  transition: all 0.3s ease;
}
.card:hover {
  transform:translateY(-5px);
  box-shadow:0 12px 25px rgba(0,0,0,0.15);
}
.card i {
  font-size:32px;
  color:#D3A86B;
  margin-bottom:15px;
}
.card h3 {
  margin:0;
  font-size:18px;
  color:#77593d;
}
.card p {
  margin-top:8px;
  font-size:14px;
  color:#666;
}
</style>
</head>
<body>

<header class="header">
  <nav>
    <a href="dashboard.php">
      <img class="logo" src="https://edge.sitecorecloud.io/thetileshop1d3a-thetileshop0508-prod580d-9d68/media/Feature/TTS/Header/TTS_logo-colorblack.svg?h=35&iar=0&w=288" alt="Website Logo">
    </a>
    <div class="nav">
      <a href="about us.html"><button>About Us</button></a>
    </div>
  </nav>
</header>

<main>
  <!-- Profile Info -->
  <div class="profile-card">
    <img id="profilePic" src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="User">
    <div class="profile-info">
      <h2><?php echo htmlspecialchars($username); ?></h2>
      <p><?php echo htmlspecialchars($email); ?></p>
      <p><?php echo htmlspecialchars($phone); ?></p>
    </div>
  </div>

  <!-- Dashboard Cards -->
  <div class="grid">
    <div class="card" onclick="window.location.href='orders.php'">
      <i class="fas fa-box"></i>
      <h3>Your Orders</h3>
      <p>Track, return, or reorder tiles.</p>
    </div>

    <div class="card" onclick="window.location.href='address.php'">
      <i class="fas fa-map-marker-alt"></i>
      <h3>Your Addresses</h3>
      <p>Manage your saved delivery addresses.</p>
    </div>

    <div class="card" onclick="window.location.href='security.php'">
      <i class="fas fa-user-shield"></i>
      <h3>Login & Security</h3>
      <p>Update your password and login details.</p>
    </div>

    <div class="card" onclick="window.location.href='logout.php'">
      <i class="fas fa-sign-out-alt"></i>
      <h3>Logout</h3>
      <p>Sign out from your account.</p>
    </div>
  </div>
</main>

</body>
</html>
