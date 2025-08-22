<?php
session_start();

// إعدادات الاتصال بقاعدة البيانات
$host = 'localhost';
$db   = 'isetkef';
$user = 'root';     // عدلها حسب إعدادات السيرفر
$pass = '';         // عدلها حسب إعدادات السيرفر

// إنشاء اتصال
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  die('Erreur de connexion : ' . $conn->connect_error);
}

// استلام بيانات الفورم
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// منع حقن SQL (SQL Injection)
$username = $conn->real_escape_string($username);
$password = $conn->real_escape_string($password);

// بحث في قاعدة البيانات عن المستخدم
$sql = "SELECT * FROM users WHERE username='$username' LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows === 1) {
  $user = $result->fetch_assoc();
  
  // هنا لازم تقارن كلمة المرور
  // إذا استعملت كلمة مرور مشفرة، تستعمل password_verify()
  // هنا نعمل مقارنة نصية فقط:
  if ($password === $user['password']) {
    $_SESSION['username'] = $username;
    echo "Connexion réussie ! Bienvenue $username.";
    // مثلا تعيد توجيه إلى صفحة داخلية
    // header('Location: dashboard.php');
    // exit();
  } else {
    echo "Mot de passe incorrect.";
  }
} else {
  echo "Nom d'utilisateur introuvable.";
}

$conn->close();
?>
