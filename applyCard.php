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
    $cardType = $_POST['cardType'];
    $deliveryAddress = $_POST['deliveryAddress'];

    // You may want to get the current user's ID from session
    $userId = $_SESSION['user_id'] ?? 1; // Replace with your logic

    try {
        $stmt = $pdo->prepare("INSERT INTO card_applications (user_id, full_name, account_number, card_type, delivery_address, status, applied_at) VALUES (?, ?, ?, ?, ?, 'pending', NOW())");
        $stmt->execute([$userId, $fullName, $accountNumber, $cardType, $deliveryAddress]);
        $success = "Card application submitted successfully!";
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
  <title>Apply for Card</title>
  <link rel="stylesheet" href="applyCard.css" />
</head>
<body>
  <!-- Background Bubbles -->
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>

  <div class="form-container">
    <h2>Apply for Card</h2>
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

      <label for="cardType">Card Type</label>
      <select id="cardType" name="cardType" required>
        <option value="">-- Select Card Type --</option>
        <option value="debit">Debit Card</option>
        <option value="credit">Credit Card</option>
      </select>

      <label for="deliveryAddress">Delivery Address</label>
      <input type="text" id="deliveryAddress" name="deliveryAddress" placeholder="Enter Delivery Address" required />

      <div class="button-row">
        <button class="btn teal" type="submit">Submit</button>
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