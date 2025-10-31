<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=grocerydb","root","");

$id = $_GET['id'] ?? null;
if (!$id) header("Location: manage_users.php");

$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) header("Location: manage_users.php");

if (isset($_POST['edit_user'])) {
    $username = $_POST['username'];
    $role = $_POST['role'];

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET username=?, password=?, role=? WHERE id=?");
        $stmt->execute([$username, $password, $role, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET username=?, role=? WHERE id=?");
        $stmt->execute([$username, $role, $id]);
    }

    header("Location: manage_users.php");
    exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Edit User</title>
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
}
h2 {
    color: #1d3557;
    margin-bottom: 20px;
}
input, select, button {
    display: block;
    width: 100%;
    margin: 10px 0;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
}
button {
    background: #1d3557;
    color: white;
    border: none;
    cursor: pointer;
}
button:hover {
    background: #0a2342;
}
a {
    display: inline-block;
    margin-top: 15px;
    color: #1d3557;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>
<div class="container">
    <h2>✏️ Edit User</h2>
    <form method="post">
        <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
        <input type="password" name="password" placeholder="Leave blank to keep current">
        <select name="role" required>
            <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
            <option value="staff" <?= $user['role']=='staff'?'selected':'' ?>>Staff</option>
            <option value="customer" <?= $user['role']=='customer'?'selected':'' ?>>Customer</option>
        </select>
        <button type="submit" name="edit_user">Save Changes</button>
    </form>
    <a href="manage_users.php">⬅ Back to Users List</a>
</div>
</body>
</html>
