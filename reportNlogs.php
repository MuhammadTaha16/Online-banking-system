<?php
session_start();

// Redirect if not logged in as admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: adminLogin.php");
    exit();
}

require_once "config.php"; // Make sure this sets up $pdo

$success = "";
$error = "";

// Default filter values
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$type = $_GET['type'] ?? 'all';
$user = $_GET['user'] ?? '';

// Build query
$query = "SELECT t.date, u.full_name, t.type, t.amount, t.status
          FROM transactions t
          JOIN users u ON t.user_id = u.user_id
          WHERE 1=1";
$params = [];

// Apply filters
if ($from) {
    $query .= " AND t.date >= ?";
    $params[] = $from;
}
if ($to) {
    $query .= " AND t.date <= ?";
    $params[] = $to;
}
if ($type && $type !== 'all') {
    $query .= " AND t.type = ?";
    $params[] = $type;
}
if ($user) {
    $query .= " AND (u.full_name LIKE ? OR u.user_id = ?)";
    $params[] = "%$user%";
    $params[] = $user;
}
$query .= " ORDER BY t.date DESC";

try {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
    $logs = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Reports & Logs</title>
  <link rel="stylesheet" href="reportsNlog.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>
  <!-- Background Bubbles -->
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>

  <div class="report-container">
    <div class="logo"><i class="fas fa-file-alt"></i></div>
    <h2>Reports & Transaction Logs</h2>

    <?php if ($success): ?>
      <div class="success"><?php echo $success; ?></div>
    <?php elseif ($error): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form class="filters" method="GET" action="">
      <label>From: <input type="date" name="from" value="<?php echo htmlspecialchars($from); ?>" /></label>
      <label>To: <input type="date" name="to" value="<?php echo htmlspecialchars($to); ?>" /></label>
      <label>
        Type:
        <select name="type">
          <option value="all" <?php if($type=='all') echo 'selected'; ?>>All</option>
          <option value="deposit" <?php if($type=='deposit') echo 'selected'; ?>>Deposit</option>
          <option value="withdrawal" <?php if($type=='withdrawal') echo 'selected'; ?>>Withdrawal</option>
          <option value="transfer" <?php if($type=='transfer') echo 'selected'; ?>>Transfer</option>
          <option value="bill" <?php if($type=='bill') echo 'selected'; ?>>Bill Payment</option>
        </select>
      </label>
      <label>
        User:
        <input type="text" name="user" placeholder="Username or ID" value="<?php echo htmlspecialchars($user); ?>" />
      </label>
      <button class="btn teal" type="submit">Filter</button>
    </form>

    <table>
      <thead>
        <tr>
          <th>Date</th>
          <th>User</th>
          <th>Type</th>
          <th>Amount</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($logs)): ?>
          <?php foreach ($logs as $log): ?>
            <tr>
              <td><?php echo htmlspecialchars($log['date']); ?></td>
              <td><?php echo htmlspecialchars($log['full_name']); ?></td>
              <td><?php echo htmlspecialchars(ucfirst($log['type'])); ?></td>
              <td>Rs. <?php echo number_format($log['amount'], 2); ?></td>
              <td>
                <span class="status <?php echo $log['status'] === 'success' ? 'green' : 'red'; ?>">
                  <?php echo htmlspecialchars(ucfirst($log['status'])); ?>
                </span>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="5" style="text-align:center;">No records found.</td></tr>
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