<?php
session_start();

// Redirect if not logged in (adjust as needed for your app)
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: UserLogin.php");
    exit();
}

require_once "config.php"; // Make sure this sets up $pdo

$transactions = [];
$error = "";

// Fetch user's transactions
try {
    $userId = $_SESSION['user_id'];
    $stmt = $pdo->prepare("SELECT date, beneficiary, account_number, amount, status FROM transactions WHERE user_id = ? ORDER BY date DESC");
    $stmt->execute([$userId]);
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Transaction History</title>
  <link rel="stylesheet" href="transactionHistory.css" />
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
    <h1>Transaction History</h1>
    <?php if ($error): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    <table class="transaction-table">
      <thead>
        <tr>
          <th>Date</th>
          <th>Beneficiary</th>
          <th>Account Number</th>
          <th>Amount</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($transactions)): ?>
          <?php foreach ($transactions as $txn): ?>
            <tr>
              <td><?php echo htmlspecialchars($txn['date']); ?></td>
              <td><?php echo htmlspecialchars($txn['beneficiary']); ?></td>
              <td><?php echo htmlspecialchars($txn['account_number']); ?></td>
              <td><?php echo htmlspecialchars($txn['amount']); ?></td>
              <td class="<?php echo $txn['status'] === 'Completed' ? 'success' : 'failed'; ?>">
                <?php echo htmlspecialchars($txn['status']); ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="5" style="text-align:center;">No transactions found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <a href="adminDashboard.php" class="home-link">
      <i class="fas fa-home"></i> Go to Home
    </a>

    <a href="adminOrUser.php" class="logout-link">Logout</a>
  </div>

  <!-- FontAwesome CDN for home icon -->
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html> 