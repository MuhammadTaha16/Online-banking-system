<?php
session_start();

// Redirect if admin not logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: adminLogin.php");
    exit();
}

$success = "";
$error = "";

// Connect to DB
try {
    $pdo = new PDO("mysql:host=localhost;dbname=raj_bank_system", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Handle user deletion
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user_id'])) {
        $deleteId = $_POST['delete_user_id'];
        $delStmt = $pdo->prepare("DELETE FROM users WHERE user_id = ? AND user_type = 'customer'");
        if ($delStmt->execute([$deleteId])) {
            $success = "User deleted successfully.";
        } else {
            $error = "Failed to delete user.";
        }
    }

    // Fetch all customers
    $stmt = $pdo->query("SELECT user_id, full_name, email, phone_number FROM users WHERE user_type = 'customer' ORDER BY created_at DESC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("DB connection failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Manage Users</title>
  <link rel="stylesheet" href="manageUser.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <script>
    function confirmDelete(userId) {
      if (confirm('Are you sure you want to delete this user?')) {
        document.getElementById('delete_user_id').value = userId;
        document.getElementById('deleteForm').submit();
      }
    }
  </script>
</head>
<body>

  <!-- Background Bubbles -->
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>

  <div class="user-container">
    <div class="logo"><i class="fas fa-users-cog"></i></div>
    <h2>Manage Users</h2>
    <?php if ($success): ?>
      <div class="success"><?php echo $success; ?></div>
    <?php elseif ($error): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form id="deleteForm" method="POST" style="display:none;">
      <input type="hidden" name="delete_user_id" id="delete_user_id" value="">
    </form>

    <table>
      <thead>
        <tr>
          <th>User ID</th>
          <th>Full Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($users)): ?>
          <?php foreach ($users as $user): ?>
            <tr>
              <td><?php echo 'U' . str_pad($user['user_id'], 3, '0', STR_PAD_LEFT); ?></td>
              <td><?php echo htmlspecialchars($user['full_name']); ?></td>
              <td><?php echo htmlspecialchars($user['email']); ?></td>
              <td><?php echo htmlspecialchars($user['phone_number']); ?></td>
              <td>
                <!-- Edit button can link to a user edit page -->
                <a href="editUser.php?id=<?php echo $user['user_id']; ?>" class="btn edit"><i class="fas fa-edit"></i></a>
                <button class="btn delete" type="button" onclick="confirmDelete('<?php echo $user['user_id']; ?>')"><i class="fas fa-trash-alt"></i></button>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="5">No users found.</td></tr>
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
