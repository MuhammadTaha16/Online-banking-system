<?php
session_start();

// Redirect if not logged in (adjust as needed for your app)
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: UserLogin.php");
    exit();
}

// Optionally, fetch the user's balance from the database here
// $balance = ...;
$balance = "Rs. 129,500.00"; // Example static value
$accountNumber = "1234-XXXX-XXXX-5678"; // Example static value
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Quick Balance</title>
  <link rel="stylesheet" href="hideBalance.css" />
</head>
<body>
  <!-- Background Bubbles -->
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>

  <div class="form-container">
    <h2>Quick Balance</h2>
    <div class="balance-box">
      <p><strong>Account Number:</strong> <span id="accountNumber"><?php echo htmlspecialchars($accountNumber); ?></span></p>
      <p><strong>Current Balance:</strong> 
        <span id="balance" class="blurred"><?php echo htmlspecialchars($balance); ?></span>
      </p>
      <button class="btn teal" onclick="toggleBalance()">Show / Hide Balance</button>
    </div>

    <div class="bottom-links">
      <a href="adminOrUser.php" class="logout-link">Logout</a>
      <a href="userDashboard.php" class="home-link">Go to Home Page</a>
    </div>
  </div>

  <script>
    function toggleBalance() {
      const balanceElement = document.getElementById('balance');
      balanceElement.classList.toggle('blurred');
    }
  </script>
</body>
</html> 