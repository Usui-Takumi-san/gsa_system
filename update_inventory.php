<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=grocerydb", "root", "");

// 🛠️ Handle quantity update with success message
$updateSuccess = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['quantity'])) {
    $stmt = $pdo->prepare("UPDATE products SET quantity = :quantity WHERE id = :id");
    $stmt->execute([
        'quantity' => $_POST['quantity'],
        'id' => $_POST['product_id']
    ]);
    $updateSuccess = true;
}

// 🎛️ Fetch categories
$categories = $pdo->query("SELECT DISTINCT category FROM products")->fetchAll(PDO::FETCH_COLUMN);

// 🧮 Filters
$selectedCategory = $_GET['category'] ?? 'All';
$searchName = $_GET['name'] ?? '';
$status = $_GET['status'] ?? 'All';

// 🧠 Build query
$query = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($selectedCategory !== 'All') {
    $query .= " AND category = :category";
    $params['category'] = $selectedCategory;
}
if (!empty($searchName)) {
    $query .= " AND name LIKE :name";
    $params['name'] = "%$searchName%";
}
if ($status !== 'All') {
    if ($status === 'Available') {
        $query .= " AND quantity >= 10";
    } elseif ($status === 'Low on Stock') {
        $query .= " AND quantity BETWEEN 1 AND 9";
    } elseif ($status === 'Out of Stock') {
        $query .= " AND quantity = 0";
    }
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Inventory | Grocery Store Allocation</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body {
  font-family: "Poppins", sans-serif;
  margin: 0;
  padding: 0;
  background: linear-gradient(135deg, #0d1b2a, #1b263b, #415a77, #778da9, #a9d6e5);
  background-size: 400% 400%;
  animation: gradientFlow 18s ease infinite;
  color: #edf2f4;
  overflow-x: hidden;
}
@keyframes gradientFlow {
  0% {background-position: 0% 50%;}
  50% {background-position: 100% 50%;}
  100% {background-position: 0% 50%;}
}

/* 🏷️ Banner */
.banner {
  margin-top: 0;
  width: 100%;
  text-align: center;
  padding: 30px 0;
  background: rgba(13, 27, 42, 0.7);
  backdrop-filter: blur(10px);
  box-shadow: 0 4px 15px rgba(0,0,0,0.4);
  border-top: 1px solid rgba(255,255,255,0.1);
  border-bottom: 1px solid rgba(255,255,255,0.1);
}
.banner h1 {
  font-size: 40px;
  font-weight: 700;
  color: #fff;
  margin: 0;
  letter-spacing: 2px;
}

/* 📦 Layout */
.container {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin: 40px auto;
  width: 90%;
  gap: 40px;
}

/* 🎛️ Filter Panel */
.filter-panel {
  flex: 1;
  background: rgba(13, 27, 42, 0.6);
  backdrop-filter: blur(10px);
  padding: 30px;
  border-radius: 15px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.3);
}
.filter-panel h2 {
  color: #ade8f4;
  font-size: 22px;
  margin-bottom: 20px;
}
label {
  display: block;
  margin-top: 10px;
  color: #fff;
  font-weight: 600;
}

input[type="text"],
select {
  width: 100%;
  padding: 12px;
  border-radius: 10px;
  border: none;
  background: rgba(255,255,255,0.1);
  color: #fff;
  font-size: 16px;
  margin-top: 5px;
  transition: 0.3s;
}
select option {
  background: #f8f9fa;
  color: #000;
}
input[type="text"]:focus,
select:hover {
  background: rgba(255,255,255,0.2);
  outline: none;
}

.filter-buttons {
  display: flex;
  justify-content: space-between;
  gap: 10px;
  margin-top: 20px;
}

/* 🧾 Inventory */
.inventory {
  flex: 3;
  background: rgba(13, 27, 42, 0.6);
  backdrop-filter: blur(10px);
  border-radius: 15px;
  padding: 30px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.3);
  max-height: 70vh;
  overflow-y: auto;
}
table {
  width: 100%;
  border-collapse: collapse;
  color: #edf2f4;
}
th, td {
  padding: 12px 15px;
  text-align: left;
}
th {
  background: rgba(0, 180, 216, 0.4);
  color: #fff;
}
tr:nth-child(even) {
  background: rgba(255,255,255,0.05);
}
tr:hover {
  background: rgba(255,255,255,0.1);
  transition: 0.3s;
}
input[type="number"] {
  width: 80px;
  padding: 6px;
  border: none;
  border-radius: 6px;
  background: rgba(255,255,255,0.15);
  color: #fff;
  text-align: center;
}

/* 🚪 Buttons */
.btn {
  display: inline-block;
  background: linear-gradient(90deg, #1b263b, #415a77);
  color: #edf6f9;
  padding: 10px 20px;
  border: none;
  border-radius: 30px;
  font-size: 14px;
  cursor: pointer;
  font-weight: 600;
  box-shadow: 0 0 10px rgba(0, 180, 216, 0.4);
  transition: all 0.3s ease;
  text-decoration: none;
  text-align: center;
}
.btn:hover {
  background: #00b4d8;
  transform: scale(1.08);
}

/* Bottom Buttons */
.buttons {
  position: fixed;
  bottom: 30px;
  left: 30px;
  display: flex;
  flex-direction: row;
  gap: 15px;
}

/* Message */
.no-result {
  text-align: center;
  padding: 20px;
  color: #fff;
  font-size: 18px;
  font-weight: 600;
}
</style>
</head>
<body>

<!-- ✅ Success Popup -->
<?php if ($updateSuccess): ?>
<script>
window.onload = function() {
  alert("✅ Update successful!");
};
</script>
<?php endif; ?>

<!-- 🏷️ Banner -->
<div class="banner">
  <h1>📦 Grocery Store Inventory Overview</h1>
</div>

<!-- 📦 Main Layout -->
<div class="container">

  <!-- 🎛️ Filter -->
  <div class="filter-panel">
    <h2>Filter Products</h2>
    <form method="get" action="">
      <label>Product Name:</label>
      <input type="text" name="name" placeholder="Search product..." value="<?= htmlspecialchars($searchName) ?>">

      <label>Category:</label>
      <select name="category">
        <option <?= $selectedCategory === 'All' ? 'selected' : '' ?>>All</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= htmlspecialchars($cat) ?>" <?= $selectedCategory === $cat ? 'selected' : '' ?>>
            <?= htmlspecialchars($cat) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label>Status:</label>
      <select name="status">
        <option <?= $status === 'All' ? 'selected' : '' ?>>All</option>
        <option <?= $status === 'Available' ? 'selected' : '' ?>>Available</option>
        <option <?= $status === 'Low on Stock' ? 'selected' : '' ?>>Low on Stock</option>
        <option <?= $status === 'Out of Stock' ? 'selected' : '' ?>>Out of Stock</option>
      </select>

      <div class="filter-buttons">
        <button type="submit" class="btn">Apply</button>
        <a href="update_inventory.php" class="btn">Reset</a>
      </div>
    </form>
  </div>

  <!-- 🧾 Inventory -->
  <div class="inventory">
    <h2>Inventory List</h2>

    <?php if (empty($products)): ?>
      <div class="no-result">❌ No products found matching your search.</div>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Category</th>
            <th>Quantity</th>
            <th>Location ID</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products as $row): ?>
          <tr>
            <form method="post" action="">
              <td><?= htmlspecialchars($row['id']) ?></td>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td><?= htmlspecialchars($row['category']) ?></td>
              <td><input type="number" name="quantity" value="<?= htmlspecialchars($row['quantity']) ?>" min="0"></td>
              <td><?= htmlspecialchars($row['location_id']) ?></td>
              <td>
                <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                <button type="submit" class="btn">Update</button>
              </td>
            </form>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>

<!-- 🚪 Buttons -->
<div class="buttons">
  <button class="btn" onclick="window.history.back()">Previous</button>
  <form action="logout.php" method="post">
    <button type="submit" class="btn">🔒 Logout</button>
  </form>
</div>

</body>
</html>
