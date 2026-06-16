<?php
session_start();
include "config.php";

$userId = $_SESSION['user_id'];
$sql = "SELECT * FROM FINANCIAL_RECORD F 
        JOIN REPORT R ON F.REPORT_ID = R.REPORT_ID 
        WHERE F.USER_ID = '$userId'
        ORDER BY R.DATE_TIME DESC";
$result = $conn->query($sql);
$record = $result->num_rows > 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Budget History</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="icon" type="image/png" href="Image/BroBudget white.png">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background-color: #14132b;
      color: white;
    }
    .history-container {
      padding: 40px;
      background-color: #f47c26;
      border-radius: 10px;
      width: 1200px;
      height: 500px;
      margin: 40px auto;
      overflow-y: auto;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
    }
    h1 {
      text-align: center;
      color: #f47c26;
      margin-bottom: 20px;
      font-size: 40px;
    }
    .history-card {
      background-color: #2d2b57;
      border-radius: 20px;
      padding: 20px;
      color: white;
      position: relative;
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      width: calc(50% - 40px);
      min-width: 300px;
      box-sizing: border-box;
      height: 150px;

    }
    .history-left {
      max-width: 90%;
    }
    .history-card h3 {
      margin: 0 0 10px;
      font-weight: 700;
    }
    .history-card p {
      margin: 10px 0;
    }
    .see-more-btn {
      background: linear-gradient(to right, #f47c26, #b24c00);
      color: white;
      font-weight: bold;
      padding: 12px 20px;
      border: none;
      border-radius: 30px;
      cursor: pointer;
      margin-top: 65px;
      white-space: nowrap;
    }
    .delete-btn {
      position: absolute;
      top: 20px;
      right: 19px;
      background-color: red;
      color: white;
      border: none;
      border-radius: 50%;
      width: 32px;
      height: 32px;
      font-size: 20px;
      text-align: center;
      cursor: pointer;
      font-weight: bold;
      text-decoration: none;
    }
    .modal, .confirm-delete {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.6);
      justify-content: center;
      align-items: center;
      z-index: 1000;
    }
    .modal-content, .confirm-content {
      background-color: white;
      color: black;
      padding: 20px;
      border-radius: 20px;
      width: 300px;
      text-align: center;
    }
    .close-btn {
      margin-top: 15px;
      background-color: #f47c26;
      border: none;
      color: white;
      padding: 10px 20px;
      border-radius: 20px;
      cursor: pointer;
    }

    @font-face {
      font-family: 'Cy Grotesk Wide';
      src: url(fonts/CyGroteskWideDemi.woff) format('woff');
    }

    body{
      font-family: 'Cy Grotesk Wide',sans-serif;
    }

    .container{
      display: flex;
      gap: 39%;
      align-items: center;
    }

    .container i{
      font-size: 40px;
      color: white;
      margin-left: 20px;
      cursor: pointer;
    }
  </style>
</head>
<body>
  <div class="container">
    <i class="fas fa-arrow-left" onclick="history.back()"></i>
    <h1>HISTORY</h1>
  </div>
  
  <div class="history-container">
    <?php if($record): ?>
      <?php $modalCount = 1; ?>
      <?php while($row = $result->fetch_assoc()): 
          $modalId = "modal" . $modalCount;
          $balance = $row['BALANCE'];
      ?>
        <div class="history-card">
          <div class="history-left">
            <h3><i class="fas fa-calendar"></i> <?php echo $row['DATE_TIME']; ?></h3>
            <p>Income : RM <?php echo number_format($row['INCOME'], 2); ?></p>
            <p>Spending : RM <?php echo number_format($row['SPENDING'], 2); ?></p>
            <p>Balance : RM <?php echo number_format($balance, 2); ?></p>
          </div>
          <button class="see-more-btn" onclick="openModal('<?php echo $modalId; ?>')">See more</button>
          <a href="delete-history.php?RECORD_ID=<?php echo $row['RECORD_ID']; ?>" onclick="return confirm('Are you sure you want to delete this record?');" class="delete-btn"><i class="fas fa-times"></i></a>
        </div>

        <!-- Modal for this card -->
        <div id="<?php echo $modalId; ?>" class="modal">
          <div class="modal-content">
            <h3>Spending Breakdown</h3>
            <p>Academic: RM <?php echo number_format($row['ACADEMIC_AMOUNT'], 2); ?></p>
            <p>Food: RM <?php echo number_format($row['FOOD_AMOUNT'], 2); ?></p>
            <p>Transport: RM <?php echo number_format($row['TRANSPORT_AMOUNT'], 2); ?></p>
            <p>Tech: RM <?php echo number_format($row['TECH_AMOUNT'], 2); ?></p>
            <p>Personal Care: RM <?php echo number_format($row['CARE_AMOUNT'], 2); ?></p>
            <br>
            <p> Amount to save:</p>
            <p>5% savings: RM <?php echo number_format($_SESSION['first-saving'], 2); ?></p>
            <p>10% savings: RM <?php echo number_format($_SESSION['second-saving'], 2); ?></p>
            <button class="close-btn" onclick="closeModal('<?php echo $modalId; ?>')">Close</button>
          </div>
        </div>

      <?php $modalCount++; endwhile; ?>
    <?php else: ?>
      <div style="text-align:center; width:100%; margin-top: 10%; color:white; font-size: 24px;">
        <p>No financial record found.</p>
      </div>
    <?php endif; ?>
  </div>

  <!-- Delete Confirmation -->
  <div id="confirmDelete" class="confirm-delete">
    <div class="confirm-content">
      <p>Are you sure you want to delete this record?</p>
      <button onclick="deleteCard()">Yes</button>
      <button onclick="cancelDelete()">No</button>
    </div>
  </div>

  <script>
    function openModal(id) {
      document.getElementById(id).style.display = 'flex';
    }

    function closeModal(id) {
      document.getElementById(id).style.display = 'none';
    }

    let cardToDelete = null;

    function confirmDelete(button) {
      cardToDelete = button.parentElement;
      document.getElementById('confirmDelete').style.display = 'flex';
    }

    function deleteCard() {
      if (cardToDelete) {
        cardToDelete.remove();
      }
      document.getElementById('confirmDelete').style.display = 'none';
    }

    function cancelDelete() {
      cardToDelete = null;
      document.getElementById('confirmDelete').style.display = 'none';
    }
  </script>
</body>
</html>
