<?php 
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Complaint</title>
    <link rel="icon" type="image/png" href="Image/BroBudget white.png">
    <style>
        body {
            background-color: #2e2b5b;
            font-family: Arial, sans-serif;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background-color: #f27c28;
            padding: 40px;
            border-radius: 30px;
            width: 700px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            position: relative;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 10px;
        }

        textarea {
            width: 100%;
            height: 200px;
            border: 2px solid #a259ff;
            border-radius: 5px;
            padding: 10px;
            font-size: 16px;
        }

        button {
            margin-top: 20px;
            float: right;
            padding: 10px 20px;
            font-weight: bold;
            background: linear-gradient(to right, white, #eeeeee);
            border: none;
            border-radius: 20px;
            color: #f27c28;
            cursor: pointer;
        }

        .back-button {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 24px;
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <a class="back-button" href="my-profile.php">&#8630;</a>
        <h1>COMPLAINT</h1>
        <form method="post" action="insert-complaint.php">
            <label>Tell us your issue:</label>
            <textarea name="complaint" required></textarea>
            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>
