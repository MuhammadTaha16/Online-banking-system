<?php
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: adminLogin.php");
    exit();
}

// Get session values
$adminUsername = $_SESSION['admin_username'];
$adminId = "ADM-0024"; // You can pull this dynamically from DB if needed
$loginTime = date("d-M-Y h:i A"); // Current time
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="adminDashboard.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>

  <div class="admin-header">
    <h1>Admin Control Panel</h1>
    <div class="admin-info">
      <p><strong>Admin ID:</strong> <?php echo htmlspecialchars($adminId); ?></p>
      <p><strong>Name:</strong> <?php echo htmlspecialchars($adminUsername); ?></p>
      <p><strong>Login Time:</strong> <?php echo htmlspecialchars($loginTime); ?></p>
    </div>
  </div>

  <div class="dashboard-container">
    <div class="card" onclick="location.href='manageUser.php'">
      <i class="fas fa-users-cog"></i> Manage Users
    </div>
    <div class="card" onclick="location.href='transactionManage.php'">
      <i class="fas fa-search-dollar"></i> Transaction Monitoring
    </div>
    <div class="card" onclick="location.href='transactionHistory.php'">
      <i class="fas fa-history"></i> Transaction History
    </div>
    <div class="card" onclick="location.href='chequeBookApproval.php'">
      <i class="fas fa-id-card-alt"></i> Approve/Deny Requests
    </div>
    <div class="card" onclick="location.href='reportNlogs.php'">
      <i class="fas fa-chart-bar"></i> Reports & Logs
    </div>
    <div class="card" onclick="location.href='userLoginHistory.php'">
      <i class="fas fa-user-clock"></i> Login History
    </div>
    <div class="card logout" onclick="location.href='adminOrUser.php'">
      <i class="fas fa-sign-out-alt"></i> Logout
    </div>
  </div>

</body>
</html>
