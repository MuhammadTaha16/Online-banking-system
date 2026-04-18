<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: UserLogin.php");
    exit();
}

require_once "config.php"; // Make sure this sets up $pdo

// Fetch user account info
$accountNumber = "N/A";
$balance = "N/A";
$status = "N/A";
$lastAccessed = date("d-M-Y h:i A");
try {
    $userId = $_SESSION['user_id'];
    $stmt = $pdo->prepare("SELECT account_number, balance, status, last_accessed FROM accounts WHERE user_id = ?");
    $stmt->execute([$userId]);
    $account = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($account) {
        $accountNumber = $account['account_number'];
        $balance = "Rs. " . number_format($account['balance'], 2);
        $status = ucfirst($account['status']);
        $lastAccessed = date("d-M-Y h:i A", strtotime($account['last_accessed']));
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
  <title>RAJ Bank - Dashboard</title>
  <link rel="stylesheet" href="userDashboard.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <div class="dashboard-header">
    <h1>Welcome to Your Account</h1>
    <div class="account-info">
      <p><strong>Account Number:</strong> <?php echo htmlspecialchars($accountNumber); ?></p>
      <p><strong>Balance:</strong> <?php echo htmlspecialchars($balance); ?></p>
      <p><strong>Status:</strong> <?php echo htmlspecialchars($status); ?></p>
      <p><strong>Last Accessed:</strong> <?php echo htmlspecialchars($lastAccessed); ?></p>
    </div>
  </div>

  <div class="dashboard-container">
    <div class="card" onclick="location.href='transactionHistory.php'"><i class="fas fa-history"></i><br>Transaction History</div>
    <div class="card" onclick="location.href='applyCard.php'"><i class="fas fa-credit-card"></i><br>Apply for Card</div>
    <div class="card" onclick="location.href='applyChequeBook.php'"><i class="fas fa-book"></i><br>Apply for Cheque Book</div>
    <div class="card" onclick="location.href='addBeneficiary.php'"><i class="fas fa-user-plus"></i><br>Add Beneficiary</div>
    <div class="card" onclick="location.href='withdrawFunds.php'"><i class="fas fa-hand-holding-usd"></i><br>Withdraw Fund</div>
    <div class="card" onclick="location.href='accountLimit.php'"><i class="fas fa-chart-line"></i><br>Account Limit</div>
    <div class="card" onclick="location.href='hideBalance.php'"><i class="fas fa-eye-slash"></i><br>Hide Balance</div>
    <div class="card" onclick="location.href='quickBalance.php'"><i class="fas fa-bolt"></i><br>Quick Balance</div>
    <div class="card" onclick="location.href='support.php'"><i class="fas fa-headset"></i><br>Support</div>
    <div class="card" onclick="location.href='profileManagement.php'"><i class="fas fa-user-cog"></i><br>Profile Management</div>
    <div class="card" onclick="location.href='fundsTransfer.php'"><i class="fas fa-exchange-alt"></i><br>Funds Transfer</div>
    <div class="card" onclick="location.href='billPayment.php'"><i class="fas fa-file-invoice-dollar"></i><br>Bill Payment</div>
  </div>
</body>
</html>
