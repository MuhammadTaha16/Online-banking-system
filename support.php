<?php
session_start();

// Optional: Only allow logged-in users to access support
// Uncomment below if you want to restrict support to logged-in users
// if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
//     header("Location: UserLogin.php");
//     exit();
// }

// You can add more PHP logic here for a contact form, support ticket, etc.
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Customer Support</title>
  <link rel="stylesheet" href="support.css" />
  <style>
    /* Same styles from previous pages */
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #e8f0ff, #ffffff);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
      position: relative;
    }

    .bubble {
      position: absolute;
      border-radius: 50%;
      background: rgba(0, 186, 181, 0.3);
      z-index: 0;
    }
    .bubble:nth-child(1) { width: 150px; height: 150px; top: 20%; left: 10%; }
    .bubble:nth-child(2) { width: 200px; height: 200px; top: 70%; left: 70%; }
    .bubble:nth-child(3) { width: 100px; height: 100px; top: 60%; left: 20%; }
    .bubble:nth-child(4) { width: 120px; height: 120px; top: 15%; right: 15%; }
    .bubble:nth-child(5) { width: 180px; height: 180px; bottom: 10%; right: 5%; }

    .form-container {
      background: white;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      width: 600px;
      z-index: 1;
      position: relative;
      text-align: center;
    }

    h2 {
      color: #0abab5;
      margin-bottom: 25px;
      font-weight: 700;
    }

    .support-item {
      text-align: left;
      margin-bottom: 20px;
    }

    .support-item strong {
      color: #2a5d9d;
    }

    .faq {
      margin-top: 20px;
      text-align: left;
    }

    .faq h3 {
      color: #0abab5;
      margin-bottom: 10px;
    }

    .faq p {
      margin: 5px 0 15px;
      color: #333;
    }

    .bottom-links {
      margin-top: 30px;
      display: flex;
      justify-content: space-between;
    }

    .logout-link,
    .home-link {
      color: #2a5d9d;
      font-weight: bold;
      text-decoration: none;
    }

    .logout-link:hover,
    .home-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <!-- Background Bubbles -->
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>

  <div class="form-container">
    <h2>Customer Support</h2>

    <div class="support-item">
      <p><strong>Phone:</strong> <a href="tel:03008427937">0300 8427937</a></p>
      <p><strong>Email:</strong> <a href="mailto:mdidd@gmail.com">mdidd@gmail.com</a></p>
    </div>

    <div class="faq">
      <h3>Frequently Asked Questions (FAQs)</h3>
      <p><strong>Q:</strong> How can I reset my password?</p>
      <p><strong>A:</strong> Go to the login page and click on "Forgot Password".</p>

      <p><strong>Q:</strong> Where can I find my transaction history?</p>
      <p><strong>A:</strong> You can view it on the dashboard under "Transaction History".</p>

      <p><strong>Q:</strong> Can I apply for a credit card online?</p>
      <p><strong>A:</strong> Yes, go to "Apply for Card" in your dashboard.</p>
    </div>

    <div class="faq">
      <h3>Other Support Features</h3>
      <ul style="text-align: left; padding-left: 20px; color: #333;">
        <li>🔒 Report lost or stolen card</li>
        <li>🔄 Request account statement</li>
        <li>🏦 Locate nearest branch or ATM</li>
        <li>📦 Track status of card/cheque book delivery</li>
        <li>💬 Chat or messaging support (coming soon)</li>
      </ul>
    </div>

    <div class="bottom-links">
      <a href="adminOrUser.php" class="logout-link">Logout</a>
      <a href="userDashboard.php" class="home-link">Go to Home Page</a>
    </div>
  </div>
</body>
</html> 