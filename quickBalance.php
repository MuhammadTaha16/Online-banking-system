<?php
session_start();

// Redirect if not logged in (adjust as needed for your app)
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: UserLogin.php");
    exit();
}

require_once "config.php"; // Make sure this sets up $pdo

// Fetch user's account number and balance
$accountNumber = "N/A";
$balance = "N/A";
try {
    $userId = $_SESSION['user_id'];
    $stmt = $pdo->prepare("SELECT account_number, balance FROM accounts WHERE user_id = ?");
    $stmt->execute([$userId]);
    $account = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($account) {
        $accountNumber = $account['account_number'];
        $balance = "Rs. " . number_format($account['balance'], 2);
    }
} catch (PDOException $e) {
    $balance = "Error fetching balance";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Quick Balance</title>
  <link rel="stylesheet" href="quickBalance.css" />
</head>
<body>
  <!-- Background Bubbles -->
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>

  <div class="form-container">
    <h2>Quick Balance</h2>
    <div class="balance-box">
      <p><strong>Account Number:</strong> <span id="accountNumber"><?php echo htmlspecialchars($accountNumber); ?></span></p>
      <p><strong>Current Balance:</strong> 
        <span id="balance" class="blurred"><?php echo htmlspecialchars($balance); ?></span>
      </p>
      <button class="btn teal" onclick="toggleBalance()">Show / Hide Balance</button>
    </div>

    <div class="bottom-links">
      <a href="adminOrUser.php" class="logout-link">Logout</a>
      <a href="userDashboard.php" class="home-link">Go to Home Page</a>
    </div>
  </div>

  <script>
    function toggleBalance() {
      const balanceElement = document.getElementById('balance');
      balanceElement.classList.toggle('blurred');
    }
  </script>
</body>
</html> 