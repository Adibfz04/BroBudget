<?php 
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>BroBudget | 1st Suggestion</title>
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
            justify-content: center;
            align-items: center;
            gap: 5px;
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
            padding: 20px;
        }

        .left, .center, .right {
            flex: 1;
            padding: 10px;
        }

        h1 {
            font-family: 'Cy Grotesk Wide', sans-serif;
        }

        .left h1 {
            font-size: 35px;
            color: white;
        }

        p {
            font-family: 'Cy Grotesk Wide', sans-serif;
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
        .savings { background-color: #9B59B6;}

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
            transition: background-color 0.3s ease;
            margin-top: 20px;
            margin-left: 18px;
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
            <a href="sum.php" class="nav-item">Summary</a>
            <a href="" class="nav-item active">1st Suggestion</a>
            <a href="suggestion2.php" class="nav-item">2nd Suggestion</a>
        </nav>
    

    <div class="content">
        <section class="left">
            <?php $balance = $_SESSION['balance']; ?>
            <h1>
                <?php if ($balance > 0): ?>
                    Based on your balance, here's how you can save 5%
                <?php elseif ($balance == 0): ?>
                    Let’s explore ways to improve your balance and start saving
                <?php elseif ($balance < 0): ?>
                    Let's get your finances back on track before saving
                <?php endif; ?>
            </h1>
            <?php
            $savings = $_SESSION['income'] * 0.05;
            ?>
            <p>
                <?php if ($balance > 0): ?>
                    Great job maintaining a positive balance! Here are some suggestions to help you grow your savings—consider setting aside 5%.  
                    Based on your income of RM <?php echo number_format($_SESSION['income'], 2); ?>, that’s around RM <?php echo number_format($savings, 2); ?> you could save for the future.
                
                <?php elseif ($balance == 0): ?>
                    Your balance is currently zero. Here are some suggestions to help you review your spending and 
                    find ways to increase your income or adjust expenses, so you can work toward saving 5% in the near future.
                
                <?php elseif ($balance < 0): ?>
                    Your balance is below zero. Here are some suggestions to help you get back on track—focus on reducing unnecessary expenses and 
                    exploring ways to boost your income. Once you're in the positive, you can start working toward saving 5%.
                <?php endif; ?>
            </p>
        </section>

        <section class="center">
            <canvas id="budgetChart"></canvas>
            <div class="legend">
             <?php
                $income = $_SESSION['income'];
                $_SESSION['first-saving'] = $savings;

                function suggested($percent, $income) {
                return number_format($income * $percent / 100, 2);
            }
                ?>
                <div class="legend-item"><span class="color-box academic"></span> Academic (RM) <?php echo suggested(25, $income); ?></div>
                <div class="legend-item"><span class="color-box food"></span> Food (RM) <?php echo suggested(35, $income); ?></div>
                <div class="legend-item"><span class="color-box transport"></span> Transport (RM) <?php echo suggested(15, $income); ?></div>
                <div class="legend-item"><span class="color-box tech"></span> Tech (RM) <?php echo suggested(10, $income); ?></div>
                <div class="legend-item"><span class="color-box care"></span> Personal Care (RM) <?php echo suggested(10, $income); ?></div>
                <div class="legend-item"><span class="color-box savings"></span> Savings (RM) <?php echo suggested(5, $income); ?></div>
            </div>
        </section>

        <section class="right">
            <div class="summary-box">
                <h2>Summary total (RM)</h2>
                <table>
                    <tr>
                        <td>Income</td>
                        <td>RM <?php echo number_format($_SESSION['income'], 2); ?></td>
                    </tr>
                    <tr>
                        <td>Spending</td>
                        <td>RM <?php echo number_format($_SESSION['spending'], 2); ?></td>
                    </tr>
                    <tr>
                        <td>Balance</td>
                        <td>RM <?php echo number_format($_SESSION['balance'], 2); ?></td>
                    </tr>
                </table>
            </div>
            <a href="suggestion2.php" class="next-suggestion-button">Next Suggestion →</a>
        </section>
    </div>

   <script>
    const income = <?php echo $_SESSION['income'] ?>;

    // Suggested budget percentages
    const academicPercent = 25;
    const foodPercent = 35;
    const transportPercent = 15;
    const techPercent = 10;
    const carePercent = 10;
    const savingsPercent = 5;

    // Calculate RM amounts
    const academicAmount = income * academicPercent / 100;
    const foodAmount = income * foodPercent / 100;
    const transportAmount = income * transportPercent / 100;
    const techAmount = income * techPercent / 100;
    const careAmount = income * carePercent / 100;
    const savingsAmount = income * savingsPercent / 100;

    const data = {
        labels: ['Academic', 'Food', 'Transport', 'Tech', 'Care', 'Savings'],
        datasets: [{
            data: [
                academicAmount,
                foodAmount,
                transportAmount,
                techAmount,
                careAmount,
                savingsAmount
            ],
            backgroundColor: [
                '#fdd835',
                '#fb8c00',
                '#e53935',
                '#29b6f6', 
                '#66bb6a',
                '#9B59B6'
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
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.raw.toFixed(2);
                            const percent = (value / income * 100).toFixed(1);
                            return `${context.label}: RM ${value} (${percent}%)`;
                        }
                    }
                },
                legend: {
                    display: false
                }
            }
        }
    };

    const budgetChart = new Chart(
        document.getElementById('budgetChart'),
        config
    );
</script>
</body>
</html>
