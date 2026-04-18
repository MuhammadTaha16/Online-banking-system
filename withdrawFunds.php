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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = $_POST['fullName'];
    $accountNumber = $_POST['accountNumber'];
    $amount = $_POST['amount'];
    $withdrawMethod = $_POST['withdrawMethod'];

    // You may want to get the current user's ID from session
    $userId = $_SESSION['user_id'] ?? 1; // Replace with your logic

    // You may want to add more validation here (e.g., check balance, valid account, etc.)

    try {
        $stmt = $pdo->prepare("INSERT INTO withdrawals (user_id, full_name, account_number, amount, method, status, requested_at) VALUES (?, ?, ?, ?, ?, 'pending', NOW())");
        $stmt->execute([$userId, $fullName, $accountNumber, $amount, $withdrawMethod]);
        $success = "Withdrawal request submitted successfully!";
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
  <title>Withdraw Funds</title>
  <link rel="stylesheet" href="withdrawFunds.css" />
</head>
<body>
  <!-- Background Bubbles -->
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>

  <div class="form-container">
    <h2>Withdraw Funds</h2>
    <?php if ($success): ?>
      <div class="success"><?php echo $success; ?></div>
    <?php elseif ($error): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST" action="">
      <label for="fullName">Full Name</label>
      <input type="text" id="fullName" name="fullName" placeholder="Enter Full Name" required />

      <label for="accountNumber">Account Number</label>
      <input type="text" id="accountNumber" name="accountNumber" placeholder="Enter Account Number" required />

      <label for="amount">Amount</label>
      <input type="text" id="amount" name="amount" placeholder="Enter Amount to Withdraw" required />

      <label for="withdrawMethod">Withdrawal Method</label>
      <select id="withdrawMethod" name="withdrawMethod" required>
        <option value="">-- Select Method --</option>
        <option value="atm">ATM</option>
        <option value="branch">Branch Withdrawal</option>
        <option value="online">Online Transfer</option>
      </select>

      <div class="button-row">
        <button class="btn teal" type="submit">Withdraw</button>
        <button class="btn red" type="reset">Cancel</button>
      </div>

      <div class="bottom-links">
        <a href="adminOrUser.php" class="logout-link">Logout</a>
        <a href="userDashboard.php" class="home-link">Go to Home Page</a>
      </div>
    </form>
  </div>
</body>
</html> 