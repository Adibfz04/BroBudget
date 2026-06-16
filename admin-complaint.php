<?php 
session_start();
include "config.php";

$sql = "SELECT * FROM COMPLAINT C
        JOIN REGISTRATION R
        ON C.USER_ID = R.REGISTRATION_ID
        WHERE C.USER_ID = R.REGISTRATION_ID
        ORDER BY C.DATE_TIME DESC";
$result = $conn->query($sql);
$record = $result->num_rows > 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Complaint</title>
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
    .complaint-container {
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
    .complaint-card {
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
    .complaint-left {
      max-width: 90%;
    }
    .complaint-card h3 {
      margin: 0 0 10px;
      font-weight: 700;
    }
    .complaint-card p {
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
      margin-top: auto;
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

    .back-container{
      display: flex;
    }

    .back-button{
      position: absolute;
      color: white;
      text-decoration: none;
      font-size: 30px;
      top: 25px;
      left: 20px;
    }


  </style>
</head>
<body>
  <div class="back-container">
    <a class="back-button" href="adminpage.php"><i class="fas fa-arrow-left"></i></a>
    <h1 style="margin-left: auto; margin-right: auto;">COMPLAINT</h1>
  </div>
  <div class="complaint-container">
  <?php if ($record): ?>
    <?php $modalId = 0; ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <?php $modalId++; ?>
      <div class="complaint-card">
        <div>
          <h3><i class="fas fa-clock"></i> Date : <?php echo date("d-m-Y", strtotime($row['DATE_TIME'])); ?></h3>
          <p>User Id : <?php echo $row['USER_ID']; ?></p>
          <p>Name : <?php echo htmlspecialchars($row['FIRSTNAME']). " " . htmlspecialchars($row['LASTNAME']); ?></p>
        </div>
        <button class="see-more-btn" onclick="openModal('modal<?php echo $modalId; ?>')">See detail</button>
        <a href="delete-complaint.php?complaint_id=<?php echo $row['COMPLAINT_ID']; ?>" class="delete-btn" onclick="return confirm('Delete this complaint?');"><i class="fas fa-times"></i></a>
        <?php if (!empty($row['REPLY'])): ?>
          <p style="color: #6cff3e; margin-left: 50px; margin-top: 75px;"><strong>Replied</strong></p>
        <?php endif; ?>
      </div>

      <!-- Modal -->
      <div id="modal<?php echo $modalId; ?>" class="modal">
        <div class="modal-content">
          <h3>Complaint Detail</h3>
          <p><strong>User Id:</strong> <?php echo $row['USER_ID']; ?></p>
          <p><strong>Name:</strong> <?php echo htmlspecialchars($row['FIRSTNAME']). " " . htmlspecialchars($row['LASTNAME']); ?></p>
          <p><strong>Complaint Id:</strong> <?php echo $row['COMPLAINT_ID']; ?></p>
          <p><strong>Issue:</strong> <br> <?php echo nl2br(htmlspecialchars($row['DESCRIPTION'])); ?></p>
          <hr>
          <form method="post" action="reply-complaint.php">
            <input type="hidden" name="complaint_id" value="<?php echo $row['COMPLAINT_ID']; ?>">
            <label><strong>Reply:</strong></label><br>
            <textarea name="reply" rows="4" style="width: 100%; margin-top: 5px;"><?php echo htmlspecialchars($row['REPLY']); ?></textarea>
            <br><br>
            <button type="submit" class="close-btn" style="background-color: green;">Submit Reply</button>
          </form>
          <button class="close-btn" onclick="closeModal('modal<?php echo $modalId; ?>')">Close</button>
        </div>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p style="text-align: center; width: 100%;">No complaints found.</p>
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
