<?php
session_start();

// Redirect if not logged in as admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: adminLogin.php");
    exit();
}

require_once "config.php"; // Make sure this sets up $pdo

$error = "";
$logins = [];

// Fetch login history (join with users for names)
try {
    $stmt = $pdo->query("SELECT l.username, l.login_time, l.ip_address, l.status
                         FROM login_history l
                         ORDER BY l.login_time DESC");
    $logins = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login History</title>
  <link rel="stylesheet" href="userLoginHistory.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>
  <!-- Background Bubbles -->
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>

  <div class="history-container">
    <div class="logo"><i class="fas fa-user-clock"></i></div>
    <h2>User Login History</h2>
    <?php if ($error): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    <table>
      <thead>
        <tr>
          <th>Username</th>
          <th>Login Time</th>
          <th>IP Address</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($logins)): ?>
          <?php foreach ($logins as $login): ?>
            <tr>
              <td><?php echo htmlspecialchars($login['username']); ?></td>
              <td><?php echo htmlspecialchars($login['login_time']); ?></td>
              <td><?php echo htmlspecialchars($login['ip_address']); ?></td>
              <td>
                <span class="status <?php echo $login['status'] === 'Success' ? 'green' : 'red'; ?>">
                  <?php echo htmlspecialchars($login['status']); ?>
                </span>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="4" style="text-align:center;">No login history found.</td></tr>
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