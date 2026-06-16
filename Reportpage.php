<?php 
session_start();
include "config.php";

// Execute and fetch user count
$user_sql = "SELECT COUNT(*) AS total FROM REGISTRATION";
$user_result = $conn->query($user_sql);
$user_row = $user_result->fetch_assoc();
$user_registered = $user_row['total'];

// Execute and fetch admin count
$admin_sql = "SELECT COUNT(*) AS total FROM ADMINS";
$admin_result = $conn->query($admin_sql);
$admin_row = $admin_result->fetch_assoc();
$admin_registered = $admin_row['total'];

// Execute and fetch complaint count
$complaint_sql = "SELECT COUNT(*) As total FROM COMPLAINT";
$complaint_result = $conn->query($complaint_sql);
$complaint_row = $complaint_result->fetch_assoc();
$all_complaint = $complaint_row['total'];

// Step 1: Load report file or initialize with zeroes
$categoryCounts = [];
if (file_exists('category_report.json')) {
    $categoryCounts = json_decode(file_get_contents('category_report.json'), true);
}

// Step 2: Define all expected categories and set default to 0
$categories = ['academic', 'food', 'transport', 'tech', 'care'];
$chartData = [];

foreach ($categories as $cat) {
    $chartData[] = isset($categoryCounts[$cat]) ? (int)$categoryCounts[$cat] : 0;
}

// Get list of admins
$admins = $conn->query("SELECT * FROM ADMINS");

// Get list of users
$users = $conn->query("SELECT * FROM REGISTRATION");

?>
 
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" type="image/png" href="Image/BroBudget white.png">
  <title>BroBudget Report</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    *{
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background-color: #ff7b29;
      color: white;
    }

    .back-button {
      background-color: #ff7b29;
      color: white;
      border: none;
      font-size: 16px;
      padding: 10px 20px;
      margin: 10px;
      cursor: pointer;
      position: absolute;
      top: 0;
      left: 0;
      font-weight: bold;
    }

    .container {
      background-color: #13132b;
      border-radius: 30px 30px 0 0;
      padding: 40px;
      margin-top: 20px;
    }
    .header {
      text-align: center;
      font-size: 32px;
      font-weight: bold;
      margin-bottom: 20px;
      margin-top: 10px;
    }
    .stats {
      display: flex;
      justify-content: space-around;
      margin-bottom: 20px;
    }
    .stat {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 16px;
    }
    .chart-container {
      width: 81.7%;
      margin: auto;
    }
    .legend {
      text-align: center;
      margin-bottom: 10px;
    }
    .legend span {
      display: inline-block;
      margin-right: 15px;
      font-size: 14px;
    }
    .legend .dot {
      height: 12px;
      width: 12px;
      border-radius: 50%;
      display: inline-block;
      margin-right: 5px;
    }

    .toggle-btn {
      padding: 10px 20px;
      margin: 10px;
      background-color: #c2185b;
      color: white;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
    }

    .table-section {
      overflow: hidden;
      max-height: 0;
      opacity: 0;
      transition: all 0.5s ease-in-out;
      margin: 0 auto;
      width: 90%;
    }

    .table-section.active {
      max-height: 1000px; /* large enough to contain content */
      opacity: 1;
      padding-top: 20px;
    }

    .styled-table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      color: black;
    }

    .styled-table th, .styled-table td {
      padding: 10px;
      border: 1px solid #ccc;
    }

    .styled-table thead {
      background-color: #c2185b;
      color: white;
    }

  </style>
</head>
<body>
    <button class="back-button" onclick="history.back()"><i class="fas fa-arrow-left"></i></button>
  <div class="header">REPORT</div>
  <div class="container">
    <div class="stats">
      <div class="stat">
        <span>👤</span> User Registered : <?php echo $user_registered ?>
      </div>
      <div class="stat">
        <span>👤</span> Admin Registered : <?php echo $admin_registered ?>
      </div>
      <div class="stat">
        <span>📋</span> Complaint : <?php echo $all_complaint ?>
      </div>
    </div>

    <div style="text-align: center; margin-top: 40px;">
      <button onclick="showTable('adminTable')" class="toggle-btn">Show Admins</button>
      <button onclick="showTable('userTable')" class="toggle-btn">Show Users</button>
    </div>

    <div id="adminTable" class="table-section">
      <h2 style="color: #c2185b;">Admin List</h2>
      <table class="styled-table">
        <thead>
          <tr><th>Admin ID</th><th>Name</th><th>Email</th></tr>
        </thead>
        <tbody>
          <?php while($admin = $admins->fetch_assoc()): ?>
            <tr>
              <td><?php echo $admin['ADMIN_ID']; ?></td>
              <td><?php echo $admin['FIRSTNAME'] . " " . $admin['LASTNAME']; ?></td>
              <td><?php echo $admin['EMAIL']; ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <div id="userTable" class="table-section">
      <h2 style="color: #c2185b;">User List</h2>
      <table class="styled-table">
        <thead>
          <tr><th>User ID</th><th>Username</th><th>Email</th><th>Phone Number</th></tr>
        </thead>
        <tbody>
          <?php while($user = $users->fetch_assoc()): ?>
            <tr>
              <td><?php echo $user['REGISTRATION_ID']; ?></td>
              <td><?php echo $user['FIRSTNAME'] . " " . $user['LASTNAME']; ?></td>
              <td><?php echo $user['EMAIL']; ?></td>
              <td><?php echo $user['PHONE_NUM']; ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
    <br>
    <div class="chart-container">
      <canvas id="spendingChart"></canvas>
    </div>
  </div>

  <script>
    function showTable(idToToggle) {
      const section = document.getElementById(idToToggle);
      const isActive = section.classList.contains('active');

      // Hide all sections first
      document.querySelectorAll('.table-section').forEach(sec => sec.classList.remove('active'));

      // Toggle current section only if it wasn't already active
      if (!isActive) {
        section.classList.add('active');
      }
    }

    const ctx = document.getElementById('spendingChart').getContext('2d');
    const spendingChart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['Academic', 'Food', 'Transport', 'Tech', 'Personal Care'],
        datasets: [{
          label: 'User',
          data: <?php echo json_encode($chartData); ?>,
          backgroundColor: [
            '#f7e04a',
            '#ff6701',
            '#ff4b61',
            '#1e9bff',
            '#6cff3e'
          ],
          borderRadius: 10
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            display: false
          },
          title: {
            display: true,
            text: 'Top User Spending Each Category',
            color: 'white',
            font: {
              size: 20,
              weight: 'bold'
            }
          }
        },
        scales: {
          x: {
            title: {
              display: true,
              text: 'Category',
              color: 'white',
              font: {
                size: 20,
                weight: 'bold'
              }
            },
            ticks: {
              color: 'white',
              font: {
                size:15
              }
            }
          },
          y: {
            beginAtZero: true,
            title: {
              display: true,
              text: 'User',
              color: 'white',
              font: {
                size: 20,
                weight: 'bold'
              }
            },
            ticks: {
              color: 'white',
              size: {
                size:100
              }
            }
          }
        }
      }
    });
  </script>
</body>
</html>
