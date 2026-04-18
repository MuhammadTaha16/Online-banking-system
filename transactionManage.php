<?php
session_start();

// Redirect if not logged in as admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: adminLogin.php");
    exit();
}

require_once "config.php"; // Make sure this sets up $pdo

$error = "";
$transactions = [];

// Fetch all transactions (join with users for names)
try {
    $stmt = $pdo->query("SELECT t.id, u.full_name, t.amount, t.date, t.status
                         FROM transactions t
                         JOIN users u ON t.user_id = u.user_id
                         ORDER BY t.date DESC");
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Transaction Monitoring</title>
  <link rel="stylesheet" href="transactionManage.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>
  <!-- Background Bubbles -->
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>

  <div class="monitor-container">
    <div class="logo"><i class="fas fa-file-invoice-dollar"></i></div>
    <h2>Transaction Monitoring</h2>
    <?php if ($error): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    <table>
      <thead>
        <tr>
          <th>Transaction ID</th>
          <th>User</th>
          <th>Amount</th>
          <th>Date</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($transactions)): ?>
          <?php foreach ($transactions as $txn): ?>
            <tr>
              <td><?php echo htmlspecialchars('TXN' . str_pad($txn['id'], 4, '0', STR_PAD_LEFT)); ?></td>
              <td><?php echo htmlspecialchars($txn['full_name']); ?></td>
              <td>PKR <?php echo number_format($txn['amount'], 0); ?></td>
              <td><?php echo htmlspecialchars($txn['date']); ?></td>
              <td>
                <span class="status <?php
                  if ($txn['status'] === 'success') echo 'success';
                  elseif ($txn['status'] === 'pending') echo 'pending';
                  else echo 'failed';
                ?>">
                  <?php echo ucfirst(htmlspecialchars($txn['status'])); ?>
                </span>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="5" style="text-align:center;">No transactions found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <div class="bottom-links">
      <a href="adminDashboard.php" class="home-link">Back to Dashboard</a>
      <a href="adminOrUser.php" class="logout-link">Logout</a>
    </div>
  </div>
</body>
</html> 