<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: adminLogin.php");
    exit();
}

require_once "config.php"; // Make sure this file sets up $pdo

$success = "";
$error = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dailyLimit = $_POST['dailyLimit'];
    $monthlyLimit = $_POST['monthlyLimit'];
    $atmLimit = $_POST['atmLimit'];

    // You can use the admin's user_id or a specific user_id as needed
    $userId = $_SESSION['admin_user_id'] ?? 1; // Replace with actual logic

    try {
        // Upsert logic: update if exists, else insert
        $stmt = $pdo->prepare("INSERT INTO account_limits (user_id, daily_limit, monthly_limit, atm_limit)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE daily_limit = VALUES(daily_limit), monthly_limit = VALUES(monthly_limit), atm_limit = VALUES(atm_limit)");
        $stmt->execute([$userId, $dailyLimit, $monthlyLimit, $atmLimit]);
        $success = "Limits updated successfully!";
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Account Limit</title>
  <link rel="stylesheet" href="accountLimit.css" />
</head>
<body>
  <!-- Background Bubbles -->
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>

  <div class="form-container">
    <h2>Account Limit Settings</h2>
    <?php if ($success): ?>
      <div class="success"><?php echo $success; ?></div>
    <?php elseif ($error): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST" action="">
      <label for="dailyLimit">Daily Transaction Limit (Rs.)</label>
      <select id="dailyLimit" name="dailyLimit" required>
        <option value="" disabled selected>Select Daily Limit</option>
        <option value="50000">50,000 Rs. per day</option>
        <option value="100000">1,00,000 Rs. per day</option>
        <option value="200000">2,00,000 Rs. per day</option>
        <option value="500000">5,00,000 Rs. per day</option>
        <option value="1000000">10,00,000 Rs. per day</option>
      </select>

      <label for="monthlyLimit">Monthly Transaction Limit (Rs.)</label>
      <select id="monthlyLimit" name="monthlyLimit" required>
        <option value="" disabled selected>Select Monthly Limit</option>
        <option value="200000">2,00,000 Rs. per month</option>
        <option value="500000">5,00,000 Rs. per month</option>
        <option value="1000000">10,00,000 Rs. per month</option>
        <option value="2000000">20,00,000 Rs. per month</option>
        <option value="5000000">50,00,000 Rs. per month</option>
      </select>

      <label for="atmLimit">ATM Withdrawal Limit (Rs.)</label>
      <input type="number" id="atmLimit" name="atmLimit" placeholder="Enter ATM Withdrawal Limit" required />

      <div class="button-row">
        <button class="btn teal" type="submit">Update Limits</button>
        <button class="btn red" type="reset">Cancel</button>
      </div>

      <div class="bottom-links">
        <a href="adminOrUser.php" class="logout-link">Logout</a>
        <a href="adminDashboard.php" class="home-link">Go to Home Page</a>
      </div>
    </form>
  </div>
</body>
</html> 