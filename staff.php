<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: login.php");
    exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Staff Dashboard | Grocery Store Allocation</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
/* 🌌 Page Background */
body {
  font-family: "Poppins", sans-serif;
  margin: 0;
  padding: 0;
  overflow-x: hidden;
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  flex-direction: column;
  background: linear-gradient(135deg, #0d1b2a, #1b263b, #415a77, #778da9, #a9d6e5);
  background-size: 400% 400%;
  animation: gradientFlow 18s ease infinite;
  color: #edf2f4;
}

/* 🌈 Animated Gradient */
@keyframes gradientFlow {
  0% {background-position: 0% 50%;}
  50% {background-position: 100% 50%;}
  100% {background-position: 0% 50%;}
}

/* 🧊 White Dashboard Box */
.container {
  background: #ffffff;
  border-radius: 18px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
  width: 420px;
  padding: 50px 40px;
  text-align: center;
  color: #1b263b;
  animation: fadeIn 1.5s ease;
}

/* ✨ Welcome Text */
h2 {
  margin-bottom: 10px;
  font-size: 28px;
  font-weight: 700;
  background: linear-gradient(90deg, #00b4d8, #48cae4, #90e0ef);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

p {
  color: #555;
  font-size: 15px;
  margin-bottom: 25px;
}

/* 📋 Menu Links */
ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

li {
  margin: 15px 0;
}

a {
  display: block;
  padding: 14px;
  background: linear-gradient(90deg, #00b4d8, #48cae4);
  color: #fff;
  border-radius: 12px;
  text-decoration: none;
  font-size: 16px;
  font-weight: 600;
  transition: all 0.3s ease;
  box-shadow: 0 0 10px rgba(72, 202, 228, 0.3);
}

a:hover {
  background: #90e0ef;
  color: #023047;
  transform: scale(1.05);
  box-shadow: 0 0 25px rgba(144, 224, 239, 0.7);
}

/* 🚪 Logout Button (same as welcome.php) */
.logout-btn {
  position: fixed;
  bottom: 30px;
  left: 30px;
  background: linear-gradient(90deg, #1b263b, #415a77);
  color: #edf6f9;
  padding: 12px 26px;
  border: none;
  border-radius: 30px;
  font-size: 16px;
  cursor: pointer;
  font-weight: 600;
  box-shadow: 0 0 10px rgba(0, 180, 216, 0.4);
  transition: all 0.3s ease;
}

.logout-btn:hover {
  background: #00b4d8;
  color: #fff;
  box-shadow: 0 0 25px rgba(0, 180, 216, 0.9);
  transform: scale(1.08);
}

/* 🌠 Animations */
@keyframes fadeIn {
  from {opacity: 0; transform: translateY(40px);}
  to {opacity: 1; transform: translateY(0);}
}
</style>
</head>

<body>
<div class="container">
  <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
  <p>Staff Dashboard</p>

  <ul>
    <li><a href="index.php">🛒 View Products / Store Map</a></li>
    <li><a href="update_inventory.php">📦 Update Inventory</a></li>
  </ul>
</div>

<!-- 🚪 Logout Button (exact same as welcome.php) -->
<form action="logout.php" method="post">
  <button type="submit" class="logout-btn">🔒 Logout</button>
</form>

</body>
</html>
