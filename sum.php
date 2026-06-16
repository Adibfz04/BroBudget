<?php
session_start();
?>

<!DOCTYPE html>
<html>
    <head>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <title>BroBudget | Summary</title>
        <link rel="icon" type="image/png" href="Image/BroBudget white.png">
        <link rel="stylesheet" href="Academicpage.css" />
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
        <style>

            body {
                margin: 0;
                height: 100hv;
                background-color: #1a192e;
                align-items: center;
                color: white;
            }
    

            .image-container {
                display: flex;
                justify-content: center; /* center horizontally */
                align-items: center;
                gap: 5px; /* spacing between the images */
            }

            .logo img {
                width: 150px;
                height: auto;
            }

            .user img {
                width: 100px;
                height: auto;
                margin-top: 13px;
            }

            .rect {
                background-color: #f58235;
                height: 52px;
                width: 1528px;
            }

            .navbar {
                background-color: transparent;
                display: flex;
                margin-left: 100px;
                gap: 80px;
                padding: 15px 0;
            }

            .nav-item {
                color: white;
                text-decoration: none;
                font-size: 20px;
                font-family: 'Cy Grotesk Wide'sans-serif;
                font-weight: normal;
                transition: 0.3s;
            }

            .nav-item:hover {
                font-weight: bold;
            }

            .nav-item.active {
                font-weight: bold;
                text-decoration: underline;
            }

            .content {
                display: flex;
                flex-wrap: wrap;
                justify-content: space-between;
                padding: 20px;
            }

            .left, .center, .right {
                flex: 1;
                padding: 10px;
            }

            h1{
                font-family: 'Cy Grotesk Wide',sans-serif;
            }

            .left h1 {
                font-size: 35px;
                color: white;
            }

            p{
                font-family: 'Cy Grotesk Wide',sans-serif;
            }

            .left p {
                margin-top: 10px;
                font-size: 20px;
                color: #ccc;
                text-align: justify;
            }

            .center {
                text-align: center;
            }

            #budgetChart {
                width: 300px;
                height: 300px;
                margin-right: 400px;
                margin-top: 100px;
            }

            .legend {
              display: flex;
              flex-direction: column;
              align-items: flex-start;
              gap: 12px;
              margin-top: -375px;
              transform: translateX(340px);
              font-family: 'Cy Grotesk Wide', sans-serif;
            }

            .legend-item {
              display: flex;
              align-items: center;
              font-size: 16px;
              color: white;
            }

            .color-box {
              display: inline-block;
              width: 20px;
              height: 20px;
              margin-right: 10px;
              border-radius: 4px;
            }

            /* Keep color definitions simple */
            .academic { background-color: #fdd835; }
            .food { background-color: #fb8c00; }
            .transport { background-color: #e53935; }
            .tech { background-color: #29b6f6; }
            .care { background-color: #66bb6a; }
            .balance { background-color: #9575cd; }

            .summary-box {
                border: 1px solid white;
                padding: 15px;
            }

            .summary-box table {
                width: 100%;
                margin-top: 10px;
            }

            .summary-box td {
                padding: 5px 0;
            }

            .suggestions-link {
                display: inline-block;
                margin-top: 15px;
                color: white;
                text-decoration: underline;
            }

            @font-face {
                font-family: 'Cy Grotesk Wide';
                src: url('fonts/CyGroteskWideDemi.woff') format('woff');
                font-style: normal;
                font-weight: normal;
            }

            .next-suggestion-button {
                display: inline-block;
                padding: 12px 24px;
                background-color: #f58235;
                color: white;
                font-family: 'Cy Grotesk Wide', sans-serif;
                font-size: 18px;
                text-decoration: none;
                border-radius: 8px;
                margin-left: 18px;
                transition: background-color 0.3s ease;
                margin-top: 20px;
            }

            .next-suggestion-button:hover {
                background-color: #e57300;
            }
        </style>
    </head>
    <body>
        <header class="top-bar">
          <div class="menu-icon"><i class="fas fa-home" onclick="window.location.href='start.html'"></i></div>
              <div class="logo-section">
                <img src="image/BroBudget orange.png" alt="BroBudget Logo" class="logo">
                <img src="Image/User or Student.png" alt="User Icon" class="user-icon">
              </div>
          <div class="back-icon"></div>
        </header>

          <nav class="nav-bar">
                <a href="Inputpage.html" data-link="nav-link">Financial</a>  
                <a href="Academicpage.php" class="nav-item">Academic</a>
                <a href="Food.php" class="nav-item">Food</a>
                <a href="Transport.php" class="nav-item">Transport</a>
                <a href="Tech.php" class="nav-item">Tech</a>
                <a href="Care.php" class="nav-item">Personal Care</a>
                <a href="" class="nav-item active">Summary</a>
                <a href="suggestion.php" class="nav-item">1st Suggestion</a>
                <a href="suggestion2.php" class="nav-item">2nd Suggestion</a> 
          </nav>

        <div class="content">
            <section class="left">
              <h1>Your budget balances</h1>
              <p>You’ve still got some wiggle room in your budget. Check out our tips to boost your finances and set aside a little extra for life’s surprises.</p>
            </section>

            <section class="center">
                <canvas id="budgetChart"></canvas>
                <div class="legend">
                  <div class="legend-item"><span class="color-box academic"></span> Academic (RM) <?php echo number_format($_SESSION['categories']['academic'],2);?></div>
                  <div class="legend-item"><span class="color-box food"></span> Food (RM) <?php echo number_format($_SESSION['categories']['food'], 2);?></div>
                  <div class="legend-item"><span class="color-box transport"></span> Transport (RM) <?php echo number_format($_SESSION['categories']['transport'],2);?></div>
                  <div class="legend-item"><span class="color-box tech"></span> Tech (RM) <?php echo number_format($_SESSION['categories']['tech'],2);?></div>
                  <div class="legend-item"><span class="color-box care"></span> Personal Care (RM) <?php echo number_format($_SESSION['categories']['care'],2);?></div>
                  <div class="legend-item"><span class="color-box balance"></span> Balance (RM) <?php echo number_format($_SESSION['balance'],2);?></div>
                </div>
              </section>
          
              <section class="right">
                <div class="summary-box">
                  <h2>Summary total (RM)</h2>
                  <table>
                    <tr>
                      <td>Income</td>
                      <td id="income">RM <?php echo number_format($_SESSION['income'], 2); ?></td>
                    </tr>
                    <tr>
                      <td>Spending</td>
                      <td id="spending">RM <?php echo number_format($_SESSION['spending'], 2); ?></td>
                    </tr>
                    <tr>
                      <td>Balance</td>
                      <td id="balance">RM <?php echo number_format($_SESSION['balance'], 2); ?></td>
                    </tr>
                  </table>
                </div>
                <a href="suggestion.php" class="next-suggestion-button">Our suggestions ➔</a>
              </section>
            </main>
            </div>
          
            <script>
            const academicTotal = <?php echo floatval($_SESSION['categories']['academic'] ?? 0); ?>;
            const foodTotal = <?php echo floatval($_SESSION['categories']['food'] ?? 0); ?>;
            const transportTotal = <?php echo floatval($_SESSION['categories']['transport'] ?? 0); ?>;
            const techTotal = <?php echo floatval($_SESSION['categories']['tech'] ?? 0); ?>;
            const careTotal = <?php echo floatval($_SESSION['categories']['care'] ?? 0); ?>;

            const totalIncome = <?php echo floatval($_SESSION['income'] ?? 0); ?>;
            const totalBalance = <?php echo floatval($_SESSION['balance'] ?? 0) ?>;

              //calculation for percentage
              const academicPercent = academicTotal/totalIncome * 100;
              const foodPercent = foodTotal/totalIncome * 100;
              const transportPercent = transportTotal/totalIncome * 100;
              const techPercent = techTotal/totalIncome * 100;
              const carePercent = careTotal/totalIncome * 100;
              const balancePercent = totalBalance/totalIncome * 100;

              const data = {
                labels: ['Academic', 'Food', 'Transport', 'Tech', 'Care','Balance'],
                datasets: [{
                  data: [academicPercent.toFixed(2), foodPercent.toFixed(2), transportPercent.toFixed(2), techPercent.toFixed(2), carePercent.toFixed(2), balancePercent.toFixed(2)],
                  backgroundColor: [
                    '#fdd835',  // Yellow
                    '#fb8c00',  // Orange
                    '#e53935',  // Red
                    '#29b6f6',  // Blue
                    '#66bb6a',   // Green
                    '#9575cd'    // Purple
                  ],
                  borderWidth: 1
                }]
              };
          
              const config = {
                type: 'doughnut',
                data: data,
                options: {
                  cutout: '60%',
                  plugins: {
                    legend: {
                      display: false
                    }
                  }
                },
              };
          
              const budgetChart = new Chart(
                document.getElementById('budgetChart'),
                config
              );
            </script>          
    </body>

</html>