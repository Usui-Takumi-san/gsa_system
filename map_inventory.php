<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=grocerydb", "root", "");

// Get filters
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$filterCategory = isset($_GET['category']) ? trim($_GET['category']) : '';
$filterLocation = isset($_GET['location']) ? trim($_GET['location']) : '';

// Build query
$sql = "SELECT 
            p.name, 
            p.quantity, 
            p.category, 
            l.id AS location_id, 
            l.name AS location_name, 
            l.x, 
            l.y
        FROM products p
        LEFT JOIN locations l ON p.location_id = l.id
        WHERE 1=1";
$params = [];

if ($q) {
    $sql .= " AND p.name LIKE ?";
    $params[] = "%$q%";
}
if ($filterCategory) {
    $sql .= " AND p.category = ?";
    $params[] = $filterCategory;
}
if ($filterLocation) {
    $sql .= " AND l.id = ?";
    $params[] = $filterLocation;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

usort($products, function ($a, $b) {
    $statusA = $a['quantity'] >= 10 ? 0 : ($a['quantity'] > 0 ? 1 : 2);
    $statusB = $b['quantity'] >= 10 ? 0 : ($b['quantity'] > 0 ? 1 : 2);
    return $statusA <=> $statusB;
});

$categories = $pdo->query("SELECT DISTINCT category FROM products WHERE category IS NOT NULL ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
$locations = $pdo->query("SELECT id,name FROM locations ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Map Inventory | Grocery Store Allocation</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
/* 🌌 Page Background */
body {
  font-family: "Poppins", sans-serif;
  margin: 0;
  padding: 0;
  overflow-x: hidden;
  min-height: 100vh;
  background: linear-gradient(135deg, #0d1b2a, #1b263b, #415a77, #778da9, #a9d6e5);
  background-size: 400% 400%;
  animation: gradientFlow 18s ease infinite;
  color: #edf2f4;
  display: flex;
  flex-direction: column;
  align-items: center;
}

/* 🌈 Gradient Animation */
@keyframes gradientFlow {
  0% {background-position: 0% 50%;}
  50% {background-position: 100% 50%;}
  100% {background-position: 0% 50%;}
}

/* 🧊 Navbar */
.navbar {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  background: rgba(13, 27, 42, 0.6);
  backdrop-filter: blur(10px);
  border-bottom: 1px solid rgba(255,255,255,0.1);
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 50px;
  padding: 18px 0;
  box-shadow: 0 2px 10px rgba(0,0,0,0.4);
  z-index: 1000;
}

.navbar a {
  color: #edf6f9;
  text-decoration: none;
  font-weight: 600;
  font-size: 17px;
  letter-spacing: 0.5px;
  position: relative;
  transition: all 0.3s ease;
  padding: 8px 12px;
}

.navbar a::after {
  content: "";
  position: absolute;
  bottom: -4px;
  left: 0;
  width: 0%;
  height: 3px;
  background: linear-gradient(90deg, #00b4d8, #48cae4, #90e0ef);
  border-radius: 2px;
  transition: width 0.3s ease;
}

.navbar a:hover::after {
  width: 100%;
}

.navbar a:hover {
  color: #caf0f8;
  text-shadow: 0 0 8px rgba(144, 224, 239, 0.8);
  transform: translateY(-2px);
}

/* 🗺️ Map Section */
.container {
  display: flex;
  gap: 20px;
  justify-content: center;
  align-items: flex-start;
  margin-top: 150px;
  padding-bottom: 50px;
}

#map {
  position: relative;
  width: 900px;
  height: 650px;
  background: #fff url('store-map-new.png') no-repeat center/contain;
  border-radius: 15px;
  box-shadow: 0 0 20px rgba(0,180,216,0.3);
}

.marker {
  position: absolute;
  width: 16px;
  height: 16px;
  border-radius: 50%;
  transform: translate(-50%, -50%);
  cursor: pointer;
  box-shadow: 0 0 6px rgba(0,0,0,0.3);
}

/* 📋 Table Section */
.table-container {
  width: 480px;
  height: 650px;
  overflow-y: auto;
  background: rgba(255,255,255,0.08);
  backdrop-filter: blur(10px);
  border-radius: 15px;
  box-shadow: 0 0 20px rgba(0,180,216,0.3);
  padding: 15px;
  animation: fadeIn 2s ease-in-out;
}

.table-container h3 {
  text-align: center;
  color: #90e0ef;
  font-size: 22px;
  margin-bottom: 10px;
}

table {
  border-collapse: collapse;
  width: 100%;
  color: #edf2f4;
  text-align: center;
}

th {
  background: rgba(0,180,216,0.4);
  position: sticky;
  top: 0;
  padding: 10px;
  border-radius: 10px;
}

td {
  padding: 8px;
}

.highlight {
  background-color: rgba(255,255,0,0.3);
  transition: background-color 0.5s ease;
}

/* 🔍 Search Form */
form {
  position: fixed;
  top: 85px;
  background: rgba(255,255,255,0.1);
  padding: 10px 20px;
  border-radius: 12px;
  backdrop-filter: blur(8px);
  display: flex;
  gap: 10px;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

input, select, button {
  padding: 8px 12px;
  border-radius: 8px;
  border: none;
  outline: none;
  font-size: 14px;
}

input, select {
  background: rgba(255,255,255,0.2);
  color: #fff;
}

button {
  background: linear-gradient(90deg, #00b4d8, #48cae4);
  color: #fff;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s;
}

button:hover {
  background: #90e0ef;
  color: #023047;
  transform: scale(1.05);
}

/* 🚪 Logout Button */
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

/* Animation */
@keyframes fadeIn {
  from {opacity: 0; transform: translateY(40px);}
  to {opacity: 1; transform: translateY(0);}
}
</style>
</head>
<body>

<!-- 🧊 Navbar -->
<div class="navbar">
  <a href="welcome.php">🏠 Home</a>
  <a href="map_inventory.php">🗺️ Map & Inventory</a>
  <a href="scanner.php">📷 Barcode Scanner</a>
</div>

<form method="get">
  <input name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="🔍 Search by name">
  <select name="category">
    <option value="">All Categories</option>
    <?php foreach ($categories as $cat): ?>
      <option value="<?php echo htmlspecialchars($cat); ?>" <?php if ($cat==$filterCategory) echo "selected"; ?>>
        <?php echo htmlspecialchars($cat); ?>
      </option>
    <?php endforeach; ?>
  </select>
  <select name="location">
    <option value="">All Locations</option>
    <?php foreach ($locations as $loc): ?>
      <option value="<?php echo htmlspecialchars($loc['id']); ?>" <?php if ($loc['id']==$filterLocation) echo "selected"; ?>>
        <?php echo htmlspecialchars($loc['name']); ?>
      </option>
    <?php endforeach; ?>
  </select>
  <button type="submit">Search</button>
  <button type="button" onclick="window.location='map_inventory.php'">Reset</button>
</form>

<div class="container">
  <div id="map">
    <?php foreach ($products as $p): ?>
      <?php if ($p['x'] && $p['y']): ?>
        <?php
        if ($p['quantity'] == 0) $markerColor = 'red';
        elseif ($p['quantity'] < 10) $markerColor = 'orange';
        else $markerColor = 'green';
        ?>
        <div class="marker"
          style="left:<?php echo $p['x']; ?>%; top:<?php echo $p['y']; ?>%; background: <?php echo $markerColor; ?>;"
          title="<?php echo htmlspecialchars($p['name']).' - '.$p['category'].' ('.$p['quantity'].' in stock)'; ?>"
          onclick="highlightRow('<?php echo preg_replace('/[^a-zA-Z0-9_-]/', '', $p['name']); ?>')">
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>

  <div class="table-container">
    <h3>Product Inventory</h3>
    <?php if (empty($products)): ?>
      <p style="text-align:center; color:#ffb3b3;">No products found.</p>
    <?php else: ?>
      <table>
        <tr><th>Location</th><th>Category</th><th>Name</th><th>Status</th></tr>
        <?php foreach ($products as $p): ?>
          <tr id="row-<?php echo preg_replace('/[^a-zA-Z0-9_-]/', '', $p['name']); ?>">
            <td><?php echo $p['location_name'] ? htmlspecialchars($p['location_name']) : "N/A"; ?></td>
            <td><?php echo htmlspecialchars($p['category']); ?></td>
            <td><?php echo htmlspecialchars($p['name']); ?></td>
            <td style="color:<?php echo $p['quantity']==0?'#ff6b6b':($p['quantity']<10?'#ffd166':'#90ee90'); ?>">
              <?php
                if ($p['quantity'] == 0) echo 'Out of Stock';
                elseif ($p['quantity'] < 10) echo 'Low Stock';
                else echo 'Available';
              ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php endif; ?>
  </div>
</div>

<form action="logout.php" method="post">
  <button type="submit" class="logout-btn">🔒 Logout</button>
</form>

<script>
function highlightRow(safeName) {
  let row = document.getElementById("row-" + safeName);
  if (row) {
    row.scrollIntoView({ behavior: 'smooth', block: 'center' });
    row.classList.add("highlight");
    setTimeout(() => row.classList.remove("highlight"), 2000);
  }
}
</script>
</body>
</html>
