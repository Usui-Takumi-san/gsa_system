<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=grocerydb", "root", "");

// 🗑️ Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_users.php");
    exit;
}

// ➕ Handle Add
if (isset($_POST['add_user'])) {
    $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt->execute([
        $_POST['username'],
        $_POST['password'], // plain text
        $_POST['role']
    ]);
    header("Location: manage_users.php");
    exit;
}

// ✏️ Handle Edit Save
if (isset($_POST['edit_user'])) {
    $id = $_POST['id'];
    if (!empty($_POST['password'])) {
        $stmt = $pdo->prepare("UPDATE users SET username=?, password=?, role=? WHERE id=?");
        $stmt->execute([
            $_POST['username'],
            $_POST['password'], // plain text
            $_POST['role'],
            $id
        ]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET username=?, role=? WHERE id=?");
        $stmt->execute([$_POST['username'], $_POST['role'], $id]);
    }
    header("Location: manage_users.php");
    exit;
}

// ✏️ Load User for Editing
$editUser = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $editUser = $stmt->fetch(PDO::FETCH_ASSOC);
}

// 🔍 Filters
$search = $_GET['search'] ?? '';
$roleFilter = $_GET['role'] ?? '';

$query = "SELECT * FROM users WHERE 1";
$params = [];
if (!empty($search)) { $query .= " AND username LIKE ?"; $params[] = "%$search%"; }
if (!empty($roleFilter)) { $query .= " AND role=?"; $params[] = $roleFilter; }

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Manage Users | Grocery Store Allocation</title>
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

/* 🎛️ Filter + Add/Edit Panel */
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
input[type="password"],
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
input[type="password"]:focus,
select:hover {
  background: rgba(255,255,255,0.2);
  outline: none;
}

/* Buttons */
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
  margin-top: 10px;
}
.btn:hover {
  background: #00b4d8;
  transform: scale(1.08);
}
.filter-buttons {
  display: flex;
  justify-content: space-between;
  gap: 10px;
  margin-top: 20px;
}

/* 🧾 User Table */
.user-list {
  flex: 3;
  background: rgba(13, 27, 42, 0.6);
  backdrop-filter: blur(10px);
  border-radius: 15px;
  padding: 30px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.3);
  max-height: 70vh;
  overflow-y: auto;
}
.user-list h2 {
  color: #ade8f4;
  font-size: 22px;
  margin-bottom: 20px;
}
table {
  width: 100%;
  border-collapse: collapse;
  color: #edf2f4;
}
th, td {
  padding: 12px 15px;
  text-align: center;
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
.action-btn {
  background: #00b4d8;
  color: #fff;
  padding: 6px 14px;
  border-radius: 20px;
  text-decoration: none;
  font-weight: 600;
  transition: 0.3s;
}
.action-btn:hover {
  background: #0077b6;
}
.delete-btn {
  background: #d90429;
}
.delete-btn:hover {
  background: #a0001d;
}

/* 🚪 Bottom Buttons */
.buttons {
  position: fixed;
  bottom: 30px;
  left: 30px;
  display: flex;
  flex-direction: row;
  gap: 15px;
}
</style>
</head>
<body>

<!-- 🏷️ Banner -->
<div class="banner">
  <h1>👥 Manage Users</h1>
</div>

<div class="container">

  <!-- 🎛️ Filter + Add/Edit -->
  <div class="filter-panel">
    <h2>Filter Users</h2>
    <form method="get" action="">
      <label>Search Username:</label>
      <input type="text" name="search" placeholder="Search..." value="<?= htmlspecialchars($search) ?>">

      <label>Role:</label>
      <select name="role">
        <option value="">All Roles</option>
        <option value="admin" <?= $roleFilter=='admin'?'selected':'' ?>>Admin</option>
        <option value="staff" <?= $roleFilter=='staff'?'selected':'' ?>>Staff</option>
        <option value="customer" <?= $roleFilter=='customer'?'selected':'' ?>>Customer</option>
      </select>

      <div class="filter-buttons">
        <button type="submit" class="btn">Apply</button>
        <a href="manage_users.php" class="btn">Reset</a>
      </div>
    </form>

    <hr style="border:1px solid #00b4d8; margin:25px 0;">

    <h2><?= $editUser ? 'Edit User' : 'Add User' ?></h2>
    <form method="post">
      <?php if ($editUser): ?>
        <input type="hidden" name="id" value="<?= $editUser['id'] ?>">
      <?php endif; ?>

      <label>Username:</label>
      <input type="text" name="username" value="<?= htmlspecialchars($editUser['username'] ?? '') ?>" required>

      <label>Password: (leave blank to keep same)</label>
      <input type="password" name="password">

      <label>Role:</label>
      <select name="role" required>
        <option value="admin" <?= ($editUser['role'] ?? '')=='admin'?'selected':'' ?>>Admin</option>
        <option value="staff" <?= ($editUser['role'] ?? '')=='staff'?'selected':'' ?>>Staff</option>
        <option value="customer" <?= ($editUser['role'] ?? '')=='customer'?'selected':'' ?>>Customer</option>
      </select>

      <div style="margin-top:20px;">
        <?php if ($editUser): ?>
          <button type="submit" name="edit_user" class="btn">💾 Save Changes</button>
          <a href="manage_users.php" class="btn">Cancel</a>
        <?php else: ?>
          <button type="submit" name="add_user" class="btn">Add User</button>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <!-- 🧾 User List -->
  <div class="user-list">
    <h2>User List</h2>
    <table>
      <tr><th>ID</th><th>Username</th><th>Password</th><th>Role</th><th>Actions</th></tr>
      <?php if (empty($users)): ?>
        <tr><td colspan="5">No users found.</td></tr>
      <?php else: ?>
        <?php foreach ($users as $user): ?>
        <tr>
          <td><?= $user['id'] ?></td>
          <td><?= htmlspecialchars($user['username']) ?></td>
          <td><?= htmlspecialchars($user['password']) ?></td>
          <td><?= htmlspecialchars($user['role']) ?></td>
          <td>
            <a href="manage_users.php?edit=<?= $user['id'] ?>" class="action-btn">Edit</a>
            <a href="manage_users.php?delete=<?= $user['id'] ?>" onclick="return confirm('Delete this user?')" class="action-btn delete-btn">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </table>
  </div>
</div>

<!-- 🚪 Bottom Buttons -->
<div class="buttons">
  <button class="btn" onclick="window.history.back()">⬅ Previous</button>
  <form action="logout.php" method="post">
    <button type="submit" class="btn">🔒 Logout</button>
  </form>
</div>

</body>
</html>
