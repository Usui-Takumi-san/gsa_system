<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(135deg, #0a2342, #1d3557);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: #fff;
            padding: 40px 35px;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
            width: 420px;
            text-align: center;
            color: #333;
        }
        h2 {
            margin-bottom: 20px;
            color: #1d3557;
        }
        ul {
            list-style: none;
            padding: 0;
            margin: 25px 0 0;
        }
        li {
            margin: 15px 0;
        }
        a {
            display: block;
            padding: 12px;
            background: #1d3557;
            color: #fff;
            border-radius: 10px;
            text-decoration: none;
            font-size: 15px;
            transition: background 0.3s;
        }
        a:hover {
            background: #0a2342;
        }
        .logout {
            background: #d90429;
        }
        .logout:hover {
            background: #a0001d;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>👑 Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (Admin)</h2>
    <p>Admin Dashboard</p>

    <ul>
      <li><a href="index.php">🛒 View Products / Store Map</a></li>
      <li><a href="manage_users.php">👥 Manage Users</a></li>
      <li><a href="update_inventory.php">📦 Update Inventory</a></li>
      <li><a href="logout.php" class="logout">🚪 Logout</a></li>
    </ul>
</div>
</body>
</html>
