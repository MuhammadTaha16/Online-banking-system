<!-- <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>RAJ Bank - Select User Type</title>
  <link rel="stylesheet" href="adminOrUser.css" />
</head>
<body>
  <div class="selection-card">
    <h1 class="logo">RAJ Bank</h1>

    <form id="userTypeForm">
      <div class="option-group">
        <label>
          <input type="radio" name="userType" value="admin" />
          I am Admin
        </label>
        <label>
          <input type="radio" name="userType" value="user" />
          I am User
        </label>
      </div>

      <button type="submit" class="continue-btn" disabled>Continue</button>
    </form>
  </div>

  <script>
    const form = document.getElementById('userTypeForm');
    const continueBtn = form.querySelector('.continue-btn');
    const radios = form.elements['userType'];

    form.addEventListener('change', () => {
      continueBtn.disabled = ![...radios].some(radio => radio.checked);
    });

    form.addEventListener('submit', e => {
      e.preventDefault();
      const selected = [...radios].find(r => r.checked);
      if (selected) {
        // Redirect based on the selected user type
        if (selected.value === 'admin') {
          window.location.href = 'Adminlogin.html'; // Redirect to admin login
        } else if (selected.value === 'user') {
          window.location.href = 'UserLOGIN.html'; // Redirect to user login
        }
      }
    });
  </script>
</body>
</html> -->


<?php
// Start session for future use
session_start();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userType = $_POST['userType'] ?? '';
    
    // Validate selection
    if (in_array($userType, ['admin', 'user'])) {
        // Store in session for later use
        $_SESSION['selected_type'] = $userType;
        
        // Redirect to appropriate login page
        if ($userType === 'admin') {
            header('Location: Adminlogin.php');
        } else {
            header('Location: UserLOGIN.php');
        }
        exit();
    } else {
        $error = "Please select a valid user type";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>RAJ Bank - Select User Type</title>
  <link rel="stylesheet" href="adminOrUser.css" />
</head>
<body>
  <div class="selection-card">
    <h1 class="logo">RAJ Bank</h1>

    <?php if (isset($error)): ?>
      <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form id="userTypeForm" method="POST">
      <div class="option-group">
        <label>
          <input type="radio" name="userType" value="admin" required />
          I am Admin
        </label>
        <label>
          <input type="radio" name="userType" value="user" required />
          I am User
        </label>
      </div>

      <button type="submit" class="continue-btn" disabled>Continue</button>
    </form>
  </div>

  <script>
    // Keep your existing JavaScript for better UX
    const form = document.getElementById('userTypeForm');
    const continueBtn = form.querySelector('.continue-btn');
    const radios = form.elements['userType'];

    form.addEventListener('change', () => {
      continueBtn.disabled = ![...radios].some(radio => radio.checked);
    });

    // Remove the JavaScript redirect since PHP will handle it
    form.addEventListener('submit', (e) => {
      // Let the form submit normally (to PHP)
    });
  </script>
</body>
</html>