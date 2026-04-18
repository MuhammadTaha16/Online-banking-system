<?php // You can add PHP code here if needed ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Approval Requests</title>
  <link rel="stylesheet" href="chequeBookApproval.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>
  <!-- Background Bubbles -->
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>
  <div class="bubble"></div>

  <div class="approval-container">
    <div class="logo"><i class="fas fa-envelope-open-text"></i></div>
    <h2>Chequebook / Card Approval Requests</h2>

    <table>
      <thead>
        <tr>
          <th>Request ID</th>
          <th>User Name</th>
          <th>Type</th>
          <th>Requested Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>REQ1001</td>
          <td>Ali Khan</td>
          <td>Chequebook</td>
          <td>2025-05-28</td>
          <td>
            <button class="btn green">Approve</button>
            <button class="btn red">Deny</button>
          </td>
        </tr>
        <tr>
          <td>REQ1002</td>
          <td>Sana Ahmed</td>
          <td>Debit Card</td>
          <td>2025-05-27</td>
          <td>
            <button class="btn green">Approve</button>
            <button class="btn red">Deny</button>
          </td>
        </tr>
        <!-- Add more rows as needed -->
      </tbody>
    </table>

    <div class="bottom-links">
      <a href="adminDashboard.html" class="home-link">Back to Dashboard</a>
      <a href="adminOrUser.html" class="logout-link">Logout</a>
    </div>
  </div>
</body>
</html> 