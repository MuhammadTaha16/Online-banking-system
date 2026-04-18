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
    $beneficiary = $_POST['beneficiary'];
    $account = $_POST['account'];
    $amount = $_POST['amount'];

    // You may want to get the current user's ID from session
    $userId = $_SESSION['user_id'] ?? 1; // Replace with your logic

    // You may want to add more validation here (e.g., check balance, valid beneficiary, etc.)

    try {
        $stmt = $pdo->prepare("INSERT INTO fund_transfers (user_id, beneficiary_account, from_account, amount, status, transferred_at) VALUES (?, ?, ?, ?, 'pending', NOW())");
        $stmt->execute([$userId, $beneficiary, $account, $amount]);
        $success = "Funds transfer request submitted successfully!";
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Funds Transfer</title>
  <link rel="stylesheet" href="fundsTransfer.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Segoe+UI&display=swap" rel="stylesheet">
</head>
<body>
  <!-- Background Bubbles -->
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>

  <div class="container">
    <h1>Funds Transfer</h1>
    <?php if ($success): ?>
      <div class="success"><?php echo $success; ?></div>
    <?php elseif ($error): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    <form class="transfer-form" method="POST" action="">
      <label for="beneficiary">Choose Beneficiary</label>
      <select id="beneficiary" name="beneficiary" required>
        <option value="">-- Select Beneficiary --</option>
        <option value="123456">John Doe - 123456</option>
        <option value="654321">Jane Smith - 654321</option>
      </select>

      <label for="account">Account Number</label>
      <input type="text" id="account" name="account" placeholder="Enter Account Number" required>

      <label for="amount">Amount</label>
      <input type="number" id="amount" name="amount" placeholder="Enter Amount" required>

      <div class="button-group">
        <button type="submit" class="submit-btn">Transfer</button>
        <button type="reset" class="cancel-btn">Cancel</button>
        <!-- The Check Balance button can be implemented with JS or a separate PHP handler if needed -->
      </div>
    </form>

    <a href="adminOrUser.php" class="logout-link">Logout</a>
  </div>
</body>
</html>
