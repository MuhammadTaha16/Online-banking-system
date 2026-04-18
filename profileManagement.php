<?php
session_start();

// Redirect if not logged in (adjust as needed for your app)
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: UserLogin.php");
    exit();
}

require_once "config.php"; // Make sure this sets up $pdo

$success = "";
$error = "";

// Fetch user profile
try {
    $userId = $_SESSION['user_id'];
    $stmt = $pdo->prepare("SELECT full_name, email, phone_number, address FROM users WHERE user_id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    try {
        $updateStmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, phone_number = ?, address = ? WHERE user_id = ?");
        $updateStmt->execute([$fullName, $email, $phone, $address, $userId]);
        $success = "Profile updated successfully.";

        // Refresh user data
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Profile Management</title>
  <link rel="stylesheet" href="profileManagement.css" />
  <link href="https://fonts.googleapis.com/css2?family=Segoe+UI&display=swap" rel="stylesheet" />
</head>
<body>
  <!-- Background Bubbles -->
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>

  <div class="container">
    <h1>Profile Management</h1>
    <?php if ($success): ?>
      <div class="success"><?php echo $success; ?></div>
    <?php elseif ($error): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    <form class="profile-form" method="POST" action="">
      <label for="fullname">Full Name</label>
      <input type="text" id="fullname" name="fullname" placeholder="Your full name" required value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" />

      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" placeholder="example@mail.com" required value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" />

      <label for="phone">Phone Number</label>
      <input type="tel" id="phone" name="phone" placeholder="+1 234 567 8901" value="<?php echo htmlspecialchars($user['phone_number'] ?? ''); ?>" />

      <label for="address">Address</label>
      <textarea id="address" name="address" placeholder="Your address" rows="3"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>

      <div class="buttons">
        <button type="submit" class="save-btn">Save Changes</button>
        <a href="userDashboard.php" class="home-link"><i class="fas fa-home"></i> Go to Home</a>
        <a href="adminOrUser.php" class="logout-link">Logout</a>
      </div>
    </form>
  </div>

  <!-- FontAwesome CDN for icons -->
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html> 