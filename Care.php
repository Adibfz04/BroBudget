<?php
session_start();


?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale:1.0">
  <title>BroBudget | Personal Care</title>
  <link rel="stylesheet" href="Academicpage.css">
  <link rel="icon" type="image/png" href="Image/BroBudget white.png" >
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>
<body>

  <header class="top-bar">
    <div class="menu-icon"><i class="fas fa-home" onclick="window.location.href='start.html'"></i></div>
    <div class="logo-section">
      <img src="Image/BroBudget orange.png" alt="BroBudget Logo" class="logo">
      <img src="Image/User or Student.png" alt="User Icon" class="user-icon">
    </div>
    <div class="back-icon"></div>
  </header>

  <nav class="nav-bar">
    <a href="Inputpage.html" data-link="nav-link">Financial</a>
    <a href="Academicpage.php" data-link="nav-link">Academic</a>
    <a href="Food.php" data-link="nav-link">Food</a>
    <a href="Transport.php" data-link="nav-link">Transport</a>
    <a href="Tech.php" data-link="nav-link">Tech</a>
    <a href="" class="active">Personal Care</a>
    <a href="sum.php" data-link="nav-link">Summary</a>
    <a href="suggestion.php" class="nav-item">1st Suggestion</a>
    <a href="suggestion2.php" class="nav-item">2nd Suggestion</a>
  </nav>

  <main class="main-content">
    <section class="spending-input">
        <h1 class="section-title">PERSONAL CARE</h1>
      <div class="input-group">
        <label>Haircut / Saloon</label>
        <div class="input-row">
          <input id="saloon-amount" min="0" type="number" class="input-field" placeholder="RM">
          <select id="saloon-type" class="dropdown">
            <option>Per month</option>
            <option>Per year</option>
            <option>Per day</option>
            <option>Per semester</option>
          </select>
        </div>
      </div>

      <div class="input-group">
        <label>Skincare</label>
        <div class="input-row">
          <input id="skincare-amount" min="0" type="number" class="input-field" placeholder="RM">
          <select id="skincare-type" class="dropdown">
            <option>Per month</option>
            <option>Per year</option>
            <option>Per day</option>
            <option>Per semester</option>
          </select>
        </div>
      </div>

      <div class="input-group">
        <label>Health</label>
        <div class="input-row">
          <input id="health-amount" min="0" type="number" class="input-field" placeholder="RM">
          <select id="health-type" class="dropdown">
            <option>Per month</option>
            <option>Per year</option>
            <option>Per day</option>
            <option>Per semester</option>
          </select>
        </div>
      </div>

      <div class="input-group">
        <label>Others</label>
        <div class="input-row">
          <input id="others-amount" min="0" type="number" class="input-field" placeholder="RM">
          <select id="others-type" class="dropdown">
            <option>Per month</option>
            <option>Per year</option>
            <option>Per day</option>
            <option>Per semester</option>
          </select>
        </div>
      </div>
    </section>
    
    <section class="summary-section">
        <h2 class="summary-heading">Your spending (monthly)</h2> 
        <div class="summary-box">
        <table class="summary-table">
          <tr>
              <td>Income</td>
              <td class="amount">RM <?php echo number_format($_SESSION['income'],2)?></td>
            </tr>
            <tr>
              <td>Spending</td>
              <td class="amount">RM <?php echo number_format($_SESSION['spending'],2)?></td>
            </tr>
            <tr>
              <td>Balance</td>
              <td class="amount">RM <?php echo number_format($_SESSION['balance'],2)?></td>
            </tr>
          </table>
        </div>
      
        <div class="button-container">
          <button class="back-button" onclick="window.location.href='Tech.php'">← Back</button>
          <button id="save-care" class="continue-btn">Continue</button>
        </div>
      
    </section>
    </main>
    <script>
        function convertToMonthly(amount, type) {
        switch (type) {
        case "Per month": return amount;
        case "Per year": return amount / 12;
        case "Per day": return amount * 30;
        case "Per semester": return amount / 6;
        default: return 0;
        }
        }
    
        function calcCare() {
        var total = <?php echo $_SESSION['spending']; ?>;
        const income = parseFloat(document.querySelector(".summary-table tr:nth-child(1) .amount").textContent.replace("RM", "").replace(",", "").trim()) || 0;

        const saloon = parseFloat(document.getElementById("saloon-amount").value) || 0;
        const saloonType = document.getElementById("saloon-type").value;

        const skincare = parseFloat(document.getElementById("skincare-amount").value) || 0;
        const skincareType = document.getElementById("skincare-type").value;

        const health = parseFloat(document.getElementById("health-amount").value) || 0;
        const healthType = document.getElementById("health-type").value;

        const others = parseFloat(document.getElementById("others-amount").value) || 0;
        const othersType = document.getElementById("others-type").value;

        const monthlySaloon = convertToMonthly(saloon, saloonType);
        const monthlySkincare = convertToMonthly(skincare, skincareType);
        const monthlyHealth = convertToMonthly(health, healthType);
        const monthlyOthers = convertToMonthly(others, othersType);

        const totalSpending = monthlySaloon + monthlySkincare + monthlyHealth + monthlyOthers;
        total += totalSpending;
        const balance = income - total;

        document.querySelector(".summary-table tr:nth-child(2) .amount").textContent = "RM " + total.toFixed(2);
        document.querySelector(".summary-table tr:nth-child(3) .amount").textContent = "RM " + balance.toFixed(2);

        return totalSpending;
        }
        
        function saveFinancialToSession(spending) {
            const formData = new FormData();
            formData.append('spending', spending);
            formData.append('category','care');

            fetch('save_financial_session.php', {
            method: 'POST',
            body: formData
            })
            .then(res => res.text())
            .then(data => {
            if (data === 'session_saved') {
                console.log("Financial data stored in session successfully.");
            } else {
                console.error("Failed to store financial data in session.");
            }
            });
        }

        window.addEventListener("DOMContentLoaded", () => {
            const inputs = document.querySelectorAll("input, select");
            inputs.forEach(el => {
            el.addEventListener("input", calcCare);
            el.addEventListener("change", calcCare);
            });
        });

        document.getElementById("save-care").addEventListener("click", () => {
        const spending = calcCare(); 
        saveFinancialToSession(spending);
        setTimeout(() => {
          window.location.href="sum.php";
        },300);
    });

    document.querySelectorAll('[data-link="nav-link"]').forEach(link => {
    link.addEventListener("click", function (event) {
      event.preventDefault();

      const spending = calcCare(); 
      saveFinancialToSession(spending); 

      setTimeout(() => {
        window.location.href = link.href;
      }, 300);
    });
  });
    </script>
</body>
</html>