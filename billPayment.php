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
    $biller = $_POST['biller'];
    $accountNumber = $_POST['accountNumber'];
    $amount = $_POST['amount'];

    // You may want to get the current user's ID from session
    $userId = $_SESSION['user_id'] ?? 1; // Replace with your logic

    try {
        $stmt = $pdo->prepare("INSERT INTO bill_payments (user_id, biller, account_number, amount, status, paid_at) VALUES (?, ?, ?, ?, 'paid', NOW())");
        $stmt->execute([$userId, $biller, $accountNumber, $amount]);
        $success = "Bill payment successful!";
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Bill Payments</title>
  <link rel="stylesheet" href="billPayment.css" />
</head>
<body>

  <!-- Background bubbles -->
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>

  <div class="container">
    <h1>Bill Payments</h1>
    <?php if ($success): ?>
      <div class="success"><?php echo $success; ?></div>
    <?php elseif ($error): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST" action="">
      <label for="biller">Select Biller:</label>
      <select id="biller" name="biller" required>
        <option value="">--Choose Biller--</option>
        <option value="electricity">Electricity</option>
        <option value="water">Water</option>
        <option value="internet">Internet</option>
        <option value="phone">Phone</option>
      </select>

      <label for="accountNumber">Account Number:</label>
      <input type="text" id="accountNumber" name="accountNumber" required />

      <label for="amount">Amount:</label>
      <input type="number" id="amount" name="amount" required min="1" />

      <button type="submit">Pay Bill</button>
    </form>

    <a href="userDashboard.php" class="logout-link">Back to Home</a>
  </div>

</body>
</html> 