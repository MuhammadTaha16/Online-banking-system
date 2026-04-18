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
    $chequeBookType = $_POST['chequeBookType'];
    $deliveryMethod = $_POST['deliveryMethod'];

    // You may want to get the current user's ID from session
    $userId = $_SESSION['user_id'] ?? 1; // Replace with your logic

    try {
        $stmt = $pdo->prepare("INSERT INTO cheque_book_applications (user_id, full_name, account_number, cheque_book_type, delivery_method, status, applied_at) VALUES (?, ?, ?, ?, ?, 'pending', NOW())");
        $stmt->execute([$userId, $fullName, $accountNumber, $chequeBookType, $deliveryMethod]);
        $success = "Cheque book application submitted successfully!";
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
  <title>Apply for Cheque Book</title>
  <link rel="stylesheet" href="applyChequeBook.css" />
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
    <!-- Logo Icon -->
    <div class="logo"><i class="fas fa-book"></i></div>
    <h2>Apply for Cheque Book</h2>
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

      <label for="chequeBookType">Cheque Book Type</label>
      <select id="chequeBookType" name="chequeBookType" required>
        <option value="">-- Select Cheque Book Type --</option>
        <option value="standard">Standard Cheque Book</option>
        <option value="premium">Premium Cheque Book</option>
      </select>

      <label for="deliveryMethod">Delivery Method</label>
      <select id="deliveryMethod" name="deliveryMethod" required>
        <option value="">-- Select Delivery Method --</option>
        <option value="branch">Pick up from Branch</option>
        <option value="home">Home Delivery</option>
      </select>

      <div class="button-row">
        <button class="btn teal" type="submit">Submit Application</button>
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