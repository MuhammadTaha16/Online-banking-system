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
    $beneficiaryName = $_POST['beneficiaryName'];
    $beneficiaryAccount = $_POST['beneficiaryAccount'];
    $beneficiaryBank = $_POST['beneficiaryBank'];
    $beneficiaryPhone = $_POST['beneficiaryPhone'];

    // You may want to get the current user's ID from session
    $userId = $_SESSION['user_id'] ?? 1; // Replace with your logic

    try {
        $stmt = $pdo->prepare("INSERT INTO beneficiaries (user_id, name, account_number, bank_name, phone_number) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $beneficiaryName, $beneficiaryAccount, $beneficiaryBank, $beneficiaryPhone]);
        $success = "Beneficiary added successfully!";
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
  <title>Add Beneficiary</title>
  <link rel="stylesheet" href="addBeneficiary.css" />
</head>
<body>
  <!-- Background Bubbles -->
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>

  <div class="form-container">
    <h2>Add Beneficiary</h2>
    <?php if ($success): ?>
      <div class="success"><?php echo $success; ?></div>
    <?php elseif ($error): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST" action="">
      <label for="beneficiaryName">Beneficiary Full Name</label>
      <input type="text" id="beneficiaryName" name="beneficiaryName" placeholder="Enter Full Name" required />

      <label for="beneficiaryAccount">Account Number</label>
      <input type="text" id="beneficiaryAccount" name="beneficiaryAccount" placeholder="Enter Account Number" required />

      <label for="beneficiaryBank">Bank Name</label>
      <input type="text" id="beneficiaryBank" name="beneficiaryBank" placeholder="Enter Bank Name" required />

      <label for="beneficiaryPhone">Phone Number</label>
      <input type="tel" id="beneficiaryPhone" name="beneficiaryPhone" placeholder="Enter Phone Number" />

      <div class="button-row">
        <button class="btn teal" type="submit">Add Beneficiary</button>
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