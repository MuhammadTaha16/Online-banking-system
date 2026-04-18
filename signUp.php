<?php
session_start();

require_once "config.php"; // Make sure this sets up $pdo

$success = "";
$error = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['fullName']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $phone = trim($_POST['phone']);

    // Basic validation
    if ($password !== $confirmPassword) {
        $error = "Passwords do not match.";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Email is already registered.";
        } else {
            // Insert new user
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            try {
                $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, phone_number, user_type, created_at) VALUES (?, ?, ?, ?, 'customer', NOW())");
                $stmt->execute([$fullName, $email, $hashedPassword, $phone]);
                $success = "Account created successfully! You can now log in.";
            } catch (PDOException $e) {
                $error = "Database error: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Create Account</title>
  <link rel="stylesheet" href="signup.css" />
</head>
<body>
  <!-- Background Bubbles -->
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>

  <div class="form-container">
    <h2>Create Account</h2>
    <?php if ($success): ?>
      <div class="success"><?php echo $success; ?></div>
    <?php elseif ($error): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST" action="">
      <label for="fullName">Full Name</label>
      <input type="text" id="fullName" name="fullName" placeholder="Enter Full Name" required />

      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" placeholder="Enter Email Address" required />

      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="Enter Password" required />

      <label for="confirmPassword">Confirm Password</label>
      <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm Password" required />

      <label for="phone">Phone Number</label>
      <input type="tel" id="phone" name="phone" placeholder="Enter Phone Number" required />

      <div class="button-row">
        <button class="btn teal" type="submit">Create Account</button>
        <button class="btn red" type="reset">Cancel</button>
      </div>

      <div class="bottom-links">
        <a href="adminOrUser.php" class="logout-link">Already have an account? Login</a>
      </div>
    </form>
  </div>
</body>
</html> 