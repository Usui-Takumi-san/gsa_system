<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=grocerydb","root","");

$error = ""; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && $password === $user['password']) {
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['username']  = $user['username'];
        $_SESSION['role']      = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: admin.php");
        } elseif ($user['role'] === 'staff') {
            header("Location: staff.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $error = "❌ Invalid username or password";
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Login | Grocery Store Allocation</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
/* 🌌 Animated Gradient Background */
body {
  margin: 0;
  padding: 0;
  height: 100vh;
  font-family: "Poppins", sans-serif;
  display: flex;
  justify-content: center;
  align-items: center;
  background: linear-gradient(135deg, #0d1b2a, #1b263b, #415a77, #778da9, #a9d6e5);
  background-size: 400% 400%;
  animation: gradientFlow 18s ease infinite;
}

@keyframes gradientFlow {
  0% {background-position: 0% 50%;}
  50% {background-position: 100% 50%;}
  100% {background-position: 0% 50%;}
}

/* 🧊 White Card */
.container {
  background: #ffffff;
  border-radius: 20px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
  width: 420px;
  padding: 60px 45px;
  text-align: center;
  color: #1b263b;
  animation: fadeIn 1.5s ease;
}

@keyframes fadeIn {
  from {opacity: 0; transform: translateY(40px);}
  to {opacity: 1; transform: translateY(0);}
}

/* 🪞 Logo */
.logo {
  width: 100px;
  height: 100px;
  object-fit: contain;
  margin-bottom: 25px;
}

/* ✨ Heading */
h2 {
  margin-bottom: 25px;
  font-size: 32px;
  font-weight: 700;
  background: linear-gradient(90deg, #0077b6, #00b4d8, #48cae4);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  letter-spacing: 1px;
}

/* 💡 Inputs */
input {
  width: calc(100% - 24px);
  padding: 14px;
  margin: 10px 0;
  border: 1.5px solid #ccc;
  border-radius: 12px;
  font-size: 16px;
  text-align: center;
  outline: none;
  transition: all 0.3s;
}

input:focus {
  border-color: #00b4d8;
  box-shadow: 0 0 10px rgba(0,180,216,0.4);
}

/* 🔹 Button */
button {
  width: 100%;
  padding: 14px;
  background: linear-gradient(90deg, #00b4d8, #48cae4);
  border: none;
  border-radius: 12px;
  color: white;
  font-size: 18px;
  font-weight: 600;
  cursor: pointer;
  margin-top: 18px;
  transition: all 0.3s;
  box-shadow: 0 0 15px rgba(72, 202, 228, 0.4);
}

button:hover {
  background: #90e0ef;
  color: #023047;
  box-shadow: 0 0 25px rgba(144, 224, 239, 0.8);
  transform: scale(1.05);
}

/* ⚠️ Error Message */
.error {
  color: #d90429;
  font-weight: bold;
  margin-bottom: 15px;
}

/* 📎 Sign up link */
p {
  margin-top: 20px;
  font-size: 15px;
  color: #555;
}

a {
  color: #00b4d8;
  text-decoration: none;
  font-weight: 600;
}

a:hover {
  text-decoration: underline;
  text-shadow: 0 0 6px rgba(0, 180, 216, 0.4);
}
</style>
</head>

<body>
<div class="container">
  <img src="logo.png" alt="Logo" class="logo">
  <h2>Welcome Back</h2>

  <?php if(!empty($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
  <?php endif; ?>

  <form method="post">
    <input name="username" placeholder="Username" required>
    <input name="password" type="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>

  <p>No account? <a href="signup.php">Sign up</a></p>
</div>
</body>
</html>
