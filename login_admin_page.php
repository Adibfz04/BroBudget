<?php 
include "config.php";
$query = "SELECT ADMIN_ID, FIRSTNAME, LASTNAME FROM admins ORDER BY ADMIN_ID ASC";
$result = mysqli_query($conn, $query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale:1.0">
    <title>Login Page - Admin</title>
    <link rel="icon" type="image/png" href="Image/BroBudget white.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="login_admin.css">
</head>
<body>
  <a href="home.html" title="Go back" style="position:absolute; top:15px; left:15px; color:white; font-size:24px;">
    <i class="fas fa-arrow-left"></i>
  </a>
  <div class="signup-container">
    <div class="center-container">
      <div class="logo-section">
        <img src="Image/BroBudget white.png" alt="BroBudget Logo" />
      </div>
      <div class="admin-section">
        <img src="Image/admin white.png" alt="Icon" />
      </div>
    </div>     
      <form action="login_admin.php" method="POST">
        <select name="admin_id" style="margin-right: 120px;" required>
            <option value="">-- Select Admin ID --</option>
            <?php
              if ($result) {
                  while ($row = mysqli_fetch_assoc($result)) {
                      $fullName = $row['FIRSTNAME'] . ' ' . $row['LASTNAME'];
                      echo "<option value='{$row['ADMIN_ID']}' data-name='{$fullName}'>{$row['ADMIN_ID']}</option>";
                  }
              } else {
                  echo "<option value=''>Error loading admins</option>";
              }
            ?>
        </select>
        <input type="text" id="adminName" name="name" style="margin-right: 120px; background-color: #f5f5f5; color: black;" placeholder="Admin Name" readonly>
        <input type="password" name="password" style="margin-right: 120px;" placeholder="Enter password" required>
        <br>
        <button type="submit">LOGIN</button>
      </form>
    </div>

    <script>
      document.querySelector('select[name="admin_id"]').addEventListener('change', function () {
          const selectedOption = this.options[this.selectedIndex];
          const name = selectedOption.getAttribute('data-name') || '';
          document.getElementById('adminName').value = name;
      });
    </script>
</body>
</html>
