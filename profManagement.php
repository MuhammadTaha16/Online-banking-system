<?php
session_start();

// Redirect if admin not logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: adminLogin.php");
    exit();
}

$success = "";
$error = "";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=raj_bank_system", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch admin details
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND user_type = 'admin' LIMIT 1");
    $stmt->execute([$_SESSION['admin_username']]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$admin) {
        $error = "Admin profile not found.";
    }

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $fullName = $_POST['fullName'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $password = $_POST['password'];

        $query = "UPDATE users SET full_name = ?, email = ?, phone_number = ?, address = ?";
        $params = [$fullName, $email, $phone, $address];

        if (!empty($password)) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $query .= ", password_hash = ?";
            $params[] = $hashedPassword;
        }

        $query .= " WHERE user_id = ?";
        $params[] = $admin['user_id'];

        $updateStmt = $pdo->prepare($query);
        $updateStmt->execute($params);

        $_SESSION['admin_username'] = $email;
        $success = "Profile updated successfully.";

        // Refresh admin data
        $stmt->execute([$_SESSION['admin_username']]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    }

} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Profile Management</title>
  <link rel="stylesheet" href="profManagement.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>

  <!-- Background Bubbles -->
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>

  <div class="form-container">
    <div class="logo"><i class="fas fa-user"></i></div>
    <h2>Manage Profile</h2>

    <?php if ($success): ?>
      <div class="success"><?php echo $success; ?></div>
    <?php elseif ($error): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if ($admin): ?>
    <form method="POST" action="">
      <label for="fullName">Full Name</label>
      <input type="text" id="fullName" name="fullName" value="<?php echo htmlspecialchars($admin['full_name']); ?>" required />

      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($admin['email']); ?>" required />

      <label for="phone">Phone Number</label>
      <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($admin['phone_number']); ?>" required />

      <label for="address">Address</label>
      <textarea id="address" name="address" rows="3" required><?php echo htmlspecialchars($admin['address'] ?? ''); ?></textarea>

      <label for="password">Change Password</label>
      <input type="password" id="password" name="password" placeholder="Enter New Password (Optional)" />

      <div class="button-row">
        <button class="btn teal" type="submit">Save Changes</button>
        <button class="btn red" type="reset">Cancel</button>
      </div>

      <div class="bottom-links">
        <a href="adminOrUser.html" class="logout-link">Logout</a>
        <a href="adminDashboard.php" class="home-link">Go to Home Page</a>
      </div>
    </form>
    <?php endif; ?>
  </div>
</body>
</html>
