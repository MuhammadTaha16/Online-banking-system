<?php
session_start();

require_once "config.php"; // Make sure this sets up $pdo

$error = "";

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Try to find user by email or username (adjust as needed)
    $stmt = $pdo->prepare("SELECT user_id, email, password_hash FROM users WHERE email = ? OR full_name = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {
        // Set session variables
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['user_email'] = $user['email'];
        // Redirect to dashboard
        header("Location: userDashboard.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Raj Online Bank - User Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="userLogin.css">
</head>
<body>

  <div class="overlay">
    <h1 class="main-heading">Raj Online Bank</h1>
    <div class="login-container">
      <h2>User Login</h2>
      <?php if ($error): ?>
        <div class="error"><?php echo $error; ?></div>
      <?php endif; ?>
      <form action="" method="post">
        <label for="username">Username or Email</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" class="buttonColor">Login</button>

        <!-- Registration prompt -->
        <p class="register-link">
          Not registered? <a href="signUp.php">Create an account</a>
        </p>
      </form>
    </div>
  </div>

</body>
</html>