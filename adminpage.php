<?php 
session_start();
?>
<!DOCTYPE html>
<html>
<head>
  <title>BroBudget | Admin</title>

  <!--All device compatible-->
  <meta name="viewport" content="width=device-width, initial-scale:1.0">
  <meta charset="UTF-8">

  <!--Logo web-->
  <link rel="icon" type="image/png" href="Image/BroBudget white.png">

  <!-- Link to External CSS -->
  <link rel="stylesheet" href="adminpage.css"> 

  <!-- External JavaScript -->
  <script src="script.js" defer></script>
</head>
<body>
    <div class="container">
      <img src="Image/BroBudget orange.png" alt="bb orange" width="100px" height="100px">
       <span class="admin-name">
          <?php echo "ID: " . $_SESSION['admin_id'];?><br>
          <?php echo $_SESSION['admin_firstname'] . " " . $_SESSION['admin_lastname']; ?>
      </span>
      <img src="Image/Admin.png" alt="Admin icon" width="100px" height="100px">
    </div>
    <div class="hr-container">
      <hr>
      <a title="log out?" onclick="if(confirm('Do you want to log out?')){ alert('You have successfully logged out'); window.location.href = 'login_admin_page.php'; } return false;">
        <img src="Image/logout-no-bg.png" alt="logout button" width="50px" height="50px" style="background-color: #f58235; cursor: pointer; margin-top: 5px;">
      </a>
    </div>
    
    <div class="button-container">
        <button class="user-profile-btn" title="Update or Delete Users" onclick="window.location.href = 'user-profile.php'">
          <img src="Image/user icon.png" alt="User Icon" class="icon"><br>
          User's profile
        </button>

        <button class="user-complaint-btn" title="Look All the Complaints" onclick="window.location.href = 'admin-complaint.php'">
            <img src="Image/user complaint.png" alt="Complaint Icon" class="icon"><br>
            User’s complaint
        </button>
    </div>

    <div class="button-container" >
        <button class="admin-profile" title="Admin Lists" onclick="window.location.href='admin_profile.php'">
            <img src="Image/admin white.png" alt="Admin Icon" class="icon"><br>
            Admin's Profile
        </button>

        <button class="generate-report-btn" title="Report on the Usage" onclick="window.location.href='Reportpage.php'">
            <img src="Image/generate report.png" alt="Report Icon" class="icon"><br>
            Generate report
        </button>
    </div>
</body>
</html>
