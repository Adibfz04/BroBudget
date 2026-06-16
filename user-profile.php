<?php
session_start();
include("config.php");

// Fetch all user profiles
$sql = "SELECT * FROM REGISTRATION";
$result = mysqli_query($conn, $sql);
$users = mysqli_num_rows($result) > 0 ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users' Profile | Admin</title>
    <link rel="icon" type="image/png" href="Image/BroBudget white.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; }

        body {
            font-family: 'Cy Grotesk Wide', sans-serif;
            padding: 20px;
            background-color: #1a192e;
        }

        @font-face {
            font-family: 'Cy Grotesk Wide';
            src: url(fonts/CyGroteskWideDemi.woff) format('woff');
        }

        .profile-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
        }

        .profile-card {
            background-color: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 20rem;
            margin: 15px;
            text-align: center;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .profile-card h3 { margin-bottom: 15px; color: #333; }
        .profile-card p { font-size: 16px; margin: 8px 0; color: #555; word-break: break-word; white-space: normal; }

        .btn {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            margin: 5px;
            cursor: pointer;
        }

        .btn:hover { background-color: #0056b3; }

        .delete-btn {
            background-color: #dc3545;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            margin: 5px;
            cursor: pointer;
            font-style: normal;
            font-family: Arial;
            font-size: 0.85rem;
        }

        .delete-btn:hover {
            background-color: #c82333;
        }

        .edit-form {
            margin-top: 10px;
            display: none;
            text-align: left;
        }

        .edit-form input {
            width: 100%;
            padding: 6px;
            margin: 5px 0;
        }

        hr {
            background-color: #f58235;
            height: 50px;
            width: 100%;
            border-color: #f58235;
        }

        .inline {
            display: flex;
            gap: 37%;
            align-items: center;
        }

        .hr-element{
            position:relative;
            margin:2rem 0;
        }

        .centered-element {
        position: absolute;
        top: 50%;
        left: 90%;
        transform: translate(-50%, -50%);
        padding: 0 10px;
        }
        .search-container {
            position: relative;
            display: inline-block;
        }

        .search-container i {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
        }

        .search-container input {
            padding: 8px 8px 8px 30px; /* left padding for icon */
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .back-container{
            position: relative;
            display: flex;
            align-items: center;
        }

        .back-container i{
            position: absolute;
            right: 1370px;
            margin-top: -33px;
            color: white;
            font-size: 30px;
        }

        .back-container a{
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="inline">
        <img src="Image/BroBudget orange.png" width="100px" height="100px">
        <h2 style="text-align: center; color: white;">User Profiles</h2>
        <img src="Image/Admin.png" alt="Admin icon" width="100px" height="100px">
    </div>
    <div class="hr-element">
        <hr>
        <div class="centered-element">
            <div class="search-container">
                <i class="fas fa-search"></i>
                <input type="text" id="user-search" placeholder="Search Users By Name...">
            </div>
            <div class="back-container">
                <a href="adminpage.php"><i class="fas fa-arrow-left"></i></a>
            </div>
        </div>
    </div>

    <p id="noResults" style="display: none; color: white; text-align: center; font-size: 1.2rem;">
        No users found.
    </p>

    <div class="profile-container">
        <?php if (count($users) > 0): ?>
            <?php foreach ($users as $user): ?>
                <div class="profile-card" data-name="<?= strtolower(htmlspecialchars($user['FIRSTNAME'] . ' ' . $user['LASTNAME'])) ?>">
                    <h3><?= htmlspecialchars($user['REGISTRATION_ID']) ?></h3>
                    <h3><?= htmlspecialchars($user['FIRSTNAME']) ?> <?= htmlspecialchars($user['LASTNAME']) ?></h3>
                    <p><strong>Email:<br></strong> <?= htmlspecialchars($user['EMAIL']) ?></p>
                    <p><strong>Phone Number:<br></strong> <?= htmlspecialchars($user['PHONE_NUM']) ?></p>
                    <p><strong>Password:<br></strong> <?= htmlspecialchars($user['PASSWORD']) ?></p>

                    <!-- Buttons -->
                    <button class="btn" onclick="toggleForm(<?= $user['REGISTRATION_ID'] ?>)">Edit</button>
                    <a class="btn delete-btn" href="delete-user.php?REGISTRATION_ID=<?= $user['REGISTRATION_ID'] ?>" onclick="return confirm('Delete this user?');">Delete</a>

                    <!-- Hidden Inline Edit Form -->
                    <form action="update-user.php" method="POST" id="form-<?= $user['REGISTRATION_ID'] ?>" class="edit-form">
                        <input type="hidden" name="id" value="<?= $user['REGISTRATION_ID'] ?>">
                        <input type="text" placeholder="First Name" name="firstname" value="<?= htmlspecialchars($user['FIRSTNAME']) ?>">
                        <input type="text" placeholder="Last Name" name="lastname" value="<?= htmlspecialchars($user['LASTNAME']) ?>">
                        <input type="email" placeholder="Email" name="email" value="<?= htmlspecialchars($user['EMAIL']) ?>">
                        <input type="text" placeholder="Phone Number" name="phoneNum" value="<?= htmlspecialchars($user['PHONE_NUM']) ?>">
                        <input type="text" placeholder="Password" id="password-<?= $user['REGISTRATION_ID'];?>" name="password" required>
                        <button type="submit" id="submitBtn-<?= $user['REGISTRATION_ID'] ?>" class="btn">Save</button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color:white;">No users found.</p>
        <?php endif; ?>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const forms = document.querySelectorAll(".edit-form");

            forms.forEach(function (form) {
                const adminId = form.getAttribute("id").split("-")[1];
                const submitBtn = document.getElementById("submitBtn-" + adminId);
                const passwordInput = document.getElementById("password-" + adminId);

                submitBtn.addEventListener("click", function (e) {
                const pw = passwordInput.value;
                const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

                if (!regex.test(pw)) {
                    e.preventDefault();
                    alert("Password must be at least 8 characters long and include:\n- An uppercase letter\n- A lowercase letter\n- A number\n- A special character.");
                    return false;
                }
                });
            });
        });

        function toggleForm(id) {
            const form = document.getElementById("form-" + id);
            form.style.display = (form.style.display === "none" || form.style.display === "") ? "block" : "none";
        }

        document.getElementById('user-search').addEventListener('input', function () {
        const searchTerm = this.value.toLowerCase();
        const cards = document.querySelectorAll('.profile-card');
        const noResults = document.getElementById('noResults');

        let visibleCount = 0;

        cards.forEach(card => {
            const name = card.getAttribute('data-name');
            if (name.includes(searchTerm)) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // Show or hide "No users found"
        noResults.style.display = visibleCount === 0 ? 'block' : 'none';
    });
    </script>
</body>
</html>
