<?php
session_start();

// Error message initialization
$error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Fetching username and password from the form
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    try {
        // Connect to the database
        $pdo = new PDO("mysql:host=127.0.0.1;port=3307;dbname=rehabconnect", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Prepare the SQL query to fetch user data by username
        $stmt = $pdo->prepare("SELECT * FROM staff WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Check if the user exists and verify the password
        if ($user && password_verify($password, $user['password'])) {
            // Login success, set session variables
            $_SESSION['staff_logged_in'] = true;
            $_SESSION['staff_username'] = $username;

            // Redirect to the staff dashboard
            header("Location: staff-dashboard.php");
            exit();
        } else {
            // Invalid username or password
            $error = "❌ Invalid username or password";
        }

    } catch (PDOException $e) {
        $error = "❌ Database error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Staff Login - RehabConnect</title>
  <style>
    body {font-family: Arial; background:#f4f6f9; display:flex; justify-content:center; align-items:center; height:100vh;}
    .box {background:#fff; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); width:300px;}
    h2 {text-align:center; color:#027cbe;}
    input, button {width:100%; padding:10px; margin:8px 0;}
    button {background:#027cbe; color:#fff; border:none; cursor:pointer;}
    button:hover {background:#029ce9;}
    .error {color:red; text-align:center;}
  </style>
</head>
<body>
  <div class="box">
    <h2>Staff Login</h2>
    <?php if (!empty($error)): ?>
      <p class="error"><?= $error ?></p>
    <?php endif; ?>
    <form method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  </div>
</body>
</html>
