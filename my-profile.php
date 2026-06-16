<?php 
session_start();
include "config.php";

//get the details of the users
$email = $_SESSION['email'];
$sql = "SELECT * FROM REGISTRATION WHERE EMAIL = '$email'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
$registration_id = $user['REGISTRATION_ID'];

$notif_sql = "SELECT * FROM COMPLAINT WHERE USER_ID = '$registration_id' AND REPLY IS NOT NULL AND IS_READ = 0";
$notif_result = $conn->query($notif_sql);

$has_unread_reply = ($notif_result->num_rows > 0);
$check_notif = "SELECT 1 FROM COMPLAINT WHERE USER_ID = '$registration_id' AND REPLY IS NOT NULL AND IS_READ = 0 LIMIT 1";
$check_result = $conn->query($check_notif);
$has_unread = ($check_result->num_rows > 0);

?>

<html>
    <head>
        <title>My Profile</title>
        <link rel="icon" type="image/png" href="Image/BroBudget white.png">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            @font-face {
                font-family: 'Cy Grotesk Wide';
                src: url(fonts/CyGroteskWideDemi.woff) format('woff');
                font-style: normal;
                font-weight: normal;
            }

            body{
                font-family: 'Cy Grotesk Wide',sans-serif;
                background-color: #1a192e;
            }

            h1{
                color: #f58235;
                text-align: center;
                margin-top: 30px;
            }

            .inline {
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .dropdown-container {
                position: relative;
            }

            .inline i{
                font-size: 30px;
                color: white;
                cursor: pointer;
            }

            .menu{
                display: none;
                position: absolute;
                top: 35px;
                left: 0;
                background-color: white;
                border: 1px solid #ccc;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
                border-radius: 8px;
                min-width: 150px;
                z-index: 1000;
            }

            .menu a {
                display: block;
                padding: 10px;
                text-decoration: none;
                color: #333;
                cursor: pointer;
            }

            .menu a:hover {
                background-color: #f5f5f5;
            }

            .show{
                display: block;
            }

            .profile-sections {
                display: flex;
                justify-content: space-between;
                padding: 40px;
                gap: 40px;
                align-items: center;
            }

            .left, .right{
                flex: 1;
            }

            .profile-container{
                background-color: #323156;
                border-radius: 30px;
                width: 400px;
                height: 450px;
                padding: 20px;
                text-align: center;
                align-items: center;
                margin-left: 20%;
                margin-top: 5%;
            }

            .account-container{
                background-color: #323156;
                border-radius: 30px;
                width: 600px;
                height: 250px;
                padding: 30px;
                align-items: center;
                text-align: left;
                color: white; 
            }

            .name {
                color: white;
                font-weight: bolder;
                font-size: 30px;
            }

            .info{
                color: white;
                font-size: 20px;
                font-weight: bolder;
                text-align: left;
            }

            hr{
                color: white;
                margin-top: -15px;
            }

            span{
                color: white;
                font-size: 14px;
                margin-left: 5%;
            }

            .student-img{
                display: flex;
                align-items: center;
                margin-bottom: 20px;
            }

            .student-img img{
                margin-left: 50%;
                width:50px;
                height: 50px;
                gap: 10px;
            }

            .right-name{
                color: white;
                font-size: 20px;
                font-weight: lighter;
                text-align: center;
                margin-right: 50px;
            }

            .right button{
                margin-top: 20px;
                background-color: #ff6600;
                color: white;
                margin-left: 37%;
                border-radius: 30px;
                width: 100px;
                height: 50px;
                border-color: #ff6600;
                cursor: pointer;
                font-size: 20px;
                font-family: 'Cy Grotesk Wide',sans-serif;
            }

            .right button:hover{
                background-color: #f58235;
            }

            .btn-edit{
                border-radius: 30px;
                border-style: none;
                background-color: #ff6600;
                font-family: 'Cy Grotesk Wide', sans-serif;
                font-size: 20px;
                color: white;
                padding: 10px 20px;
                cursor: pointer;
            }

            .btn-edit:hover{
                background-color: #f58235;
            }

            .modal {
                display: none;
                position: fixed;
                z-index: 2000;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                overflow: auto;
                background-color: rgba(0,0,0,0.6);
            }

            .modal-content {
                background-color: #323156;
                margin: 10% auto;
                padding: 30px;
                border: 1px solid #888;
                width: 350px;
                border-radius: 20px;
                text-align: center;
                color: white;
                font-family: 'Cy Grotesk Wide', sans-serif;
            }

            .modal-content input {
                width: 90%;
                padding: 10px;
                font-size: 16px;
                border-radius: 10px;
                border: none;
            }

            .close {
                color: white;
                float: right;
                font-size: 28px;
                font-weight: bold;
                cursor: pointer;
            }

            .close:hover {
                color: #f58235;
            }

            .btn-save {
                background-color: #ff6600;
                color: white;
                border: none;
                padding: 10px 20px;
                border-radius: 20px;
                font-size: 16px;
                cursor: pointer;
                font-family: 'Cy Grotesk Wide', sans-serif;
            }

            .btn-save:hover {
                background-color: #f58235;
            }

            .notif-dot {
            position: absolute;
            top: -2px;
            right: -3px;
            width: 13px;
            height: 13px;
            background-color: red;
            border-radius: 50%;
            z-index: 10;
            }
        </style>
    </head>
    <body>
        <div class="inline">
            <div class="dropdown-container">
                <i class="fas fa-bars" onclick="toggleDropDown()"></i>
                <div id="drop-down-menu" class="menu">
                    <!-- Go to the budgetting history in another webpage -->
                    <a href="History.php" target="_self">History</a>
                    <!-- User Complaint -->
                     <a href="complaint.php">Have any issues?</a>
                    <!-- logout -->
                    <a onclick="logout()">Log Out</a>
                </div>
            </div>
            <h1>MY PROFILE</h1>
            <div id="notifWrapper" style="position: relative;">
            <i class="fa-solid fa-bell" id="notifBell" style="cursor: pointer; position: relative;">
                <span class="notif-dot" id="notifDot" style="display: none;"></span>
            </i>
            <div id="notifDropdown" class="notif-dropdown" style="display: none; position: absolute; top: 30px; right: 0; background: white; border: 1px solid #ccc; padding: 10px; width: 300px; max-height: 400px; overflow-y: auto; box-shadow: 0 4px 8px rgba(0,0,0,0.1); z-index: 1000;"></div>
            </div>
        </div>
        <div class="profile-sections">
            <!-- profile left -->
            <section class="left">
                <div class="profile-container">
                    <img src="Image/User or Student.png" alt="user">
                    <p id="name" class="name"><?php echo $_SESSION['firstname'] . " " . $_SESSION['lastname']?></p>
                    <p id="email" class="info">Email: <span><?php echo $_SESSION['email']; ?></span></p><hr>
                    <p id="numphone" class="info">Phone: <span><?php echo $_SESSION['numphone']??"NOT SET"; ?></span></p><hr>
                    <br>
                    <button id="editButton" class="btn-edit" onclick="toggleEdit()"> Edit </button>
                </div>
            </section>

            <!-- profile right -->
            <section class="right">
                <div class="account-container">
                    <strong>Account status</strong>
                    <p style="font-family: Arial, Helvetica, sans-serif;"> Active <a href="#" onclick="confirmDelete()" style="margin-left: 73%; color: white;">Delete Account</a> </p><hr>
                    <form id="deleteForm" method="post" action="delete_account.php" style="display:none;">
                    </form>
                    <br>
                    <strong>Password</strong>
                    <p style="font-family: Arial, Helvetica, sans-serif;">
                    <?php echo str_repeat('*',20); ?> 
                    <a href="#" style="color: white; margin-left:55%;" onclick="togglePasswordModal()">Change Password</a>
                    </p>
                    <hr>
                </div>
                <button onclick="window.location.href = 'start.html'"> Back </button>
            </section>
        </div>
        <!-- Edit Profile Modal -->
        <div id="editModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>
                <h2>Edit Profile</h2>
                <form action="update-profile.php" method="post">
                    <input type="text" name="firstname" id="modalFirstName" placeholder="First Name"><br><br>
                    <input type="text" name="lastname" id="modalLastName" placeholder="Last Name"><br><br>
                    <input type="email" name="email" id="modalEmail" placeholder="Email"><br><br>
                    <input type="text" name="numphone" id="modalPhone" placeholder="Phone Number"><br><br>
                    <button type="button" class="btn-save" onclick="saveProfile()">Save</button>
                </form>
            </div>
        </div>
        <!-- Change Password Modal -->
        <div id="passwordModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closePasswordModal()">&times;</span>
            <h2>Change Password</h2>
            <form id="passwordForm" method="post" onsubmit="return validatePassword()">
            <input type="password" name="current_password" id="currentPassword" placeholder="Current Password" required><br><br>
            <input type="password" name="new_password" id="newPassword" placeholder="New Password" required><br><br>
            <input type="password" name="confirm_password" id="confirmPassword" placeholder="Confirm Password" required><br><br>
            <button type="submit" id="submitBtn" class="btn-save">Save</button>
            </form> 
        </div>
        </div>
        <script>
            document.getElementById("notifBell").addEventListener("click", function () {
            const dropdown = document.getElementById("notifDropdown");

            // Toggle visibility
            if (dropdown.style.display === "block") {
                dropdown.style.display = "none";
                return;
            }

            fetch("get_notifications.php")
                .then(response => response.json())
                .then(data => {
                    dropdown.innerHTML = ""; 
                    if (data.length === 0) {
                        dropdown.innerHTML = "<p>No notifications.</p>";
                    } else {
                        data.forEach(item => {
                            const isUnread = item.IS_READ == 0;
                            dropdown.innerHTML += `
                                <div style="padding: 8px; margin-bottom: 10px; background: ${isUnread ? '#f0f8ff' : '#f9f9f9'}; border-left: 4px solid ${isUnread ? '#007bff' : '#ccc'}">
                                    <strong>Complaint:</strong><br>${item.DESCRIPTION}<br><br>
                                    <strong>Reply:</strong><br>${item.REPLY}<br>
                                    <small>${item.DATE_TIME}</small>
                                </div>
                            `;
                        });
                    }
                    dropdown.style.display = "block";
                    document.getElementById("notifDot").style.display = "none";
                })
                .catch(err => console.error("Error loading notifications:", err));
        });

            window.addEventListener("DOMContentLoaded", () => {
                const hasUnread = <?php echo $has_unread ? 'true' : 'false'; ?>;
                if (hasUnread) {
                    document.getElementById("notifDot").style.display = "inline-block";
                }
            });

            function confirmDelete(){
                if(confirm("Are you sure you want to delete this account? This action cannot be undone.")){
                    document.getElementById("deleteForm").submit();
                }
            }

            document.addEventListener("DOMContentLoaded", function () {
                const submitBtn = document.getElementById("submitBtn");
                const form = document.getElementById("passwordForm");

                submitBtn.addEventListener("click", function (e) {
                e.preventDefault();

                const currentPw = document.getElementById('currentPassword').value;
                const newPw = document.getElementById('newPassword').value;
                const confirmPw = document.getElementById('confirmPassword').value;

                const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

                if (newPw !== confirmPw) {
                    alert("The passwords do not match.");
                    return;
                }

                if (!regex.test(newPw)) {
                    alert("Password must be at least 8 characters long and include:\n- An uppercase letter\n- A lowercase letter\n- A number\n- A special character.");
                    return;
                }

                // Validate current password first
                fetch('validate_current_password.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: `current_password=${encodeURIComponent(currentPw)}`
                })
                .then(response => response.text())
                .then(result => {
                    if (result.trim() === 'valid') {
                        // Proceed to update password
                        fetch('update_password.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded'
                            },
                            body: `current_password=${encodeURIComponent(currentPw)}&new_password=${encodeURIComponent(newPw)}`
                        })
                        .then(response => response.text())
                        .then(message => {
                            alert(message);
                            closePasswordModal(); 
                        })
                        .catch(() => {
                            alert("Something went wrong while updating the password.");
                        });
                    } else {
                        alert("Current password is incorrect.");
                    }
                })
                .catch(() => {
                    alert("Something went wrong while validating the password.");
                });

            });
            });

            function toggleDropDown() {
                document.getElementById("drop-down-menu").classList.toggle("show");
            }

            window.addEventListener("click", function (event) {
                const menu = document.getElementById("drop-down-menu");
                const icon = document.querySelector(".fa-bars");
                if (!menu.contains(event.target) && event.target !== icon) {
                    menu.classList.remove("show");
                }
            });

            function logout(){
                const confirmed = confirm("Do you want to log out?")
                if(confirmed){
                alert("You have successfully logged out");
                window.location.href = 'home.html';
                }
                return false;
            }
            function toggleEdit() {
                document.getElementById("modalFirstName").value = "<?php echo $_SESSION['firstname']; ?>";
                document.getElementById("modalLastName").value = "<?php echo $_SESSION['lastname']; ?>";
                document.getElementById("modalEmail").value = "<?php echo $_SESSION['email']; ?>";
                document.getElementById("modalPhone").value = "<?php echo $_SESSION['numphone'] ?? ''; ?>";
                document.getElementById("editModal").style.display = "block";
            }

            function closeModal() {
                document.getElementById("editModal").style.display = "none";
            }

            function saveProfile() {
                const fname = document.getElementById("modalFirstName").value;
                const lname = document.getElementById("modalLastName").value;
                const email = document.getElementById("modalEmail").value;
                const phone = document.getElementById("modalPhone").value;

                if (phone.trim() === "") {
                    phone = "NOT SET";
                }

                // Update DOM elements
                document.getElementById("name").textContent = fname + " " + lname;
                document.getElementById("email").innerHTML = "Email: <span>" + email + "</span>";
                document.getElementById("numphone").innerHTML = "Phone: <span>" + phone + "</span>";

                // Close modal
                closeModal();

                fetch("update-profile.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: `firstname=${encodeURIComponent(fname)}&lastname=${encodeURIComponent(lname)}&email=${encodeURIComponent(email)}&numphone=${encodeURIComponent(phone)}`
                })
                .then(response => response.text())
                .then(data => console.log(data));
            }

            window.onclick = function(event) {
            const editModal = document.getElementById("editModal");
            const passwordModal = document.getElementById("passwordModal");
            if (event.target === editModal) {
                editModal.style.display = "none";
            }
            if (event.target === passwordModal) {
                passwordModal.style.display = "none";
            }
            }

            function togglePasswordModal() {
            document.getElementById("passwordModal").style.display = "block";
            }

            function closePasswordModal() {
            document.getElementById("passwordModal").style.display = "none";
            }

            // Password validation before submit
            function validatePassword() {
            const newPassword = document.getElementById("newPassword").value;
            const confirmPassword = document.getElementById("confirmPassword").value;

            if (newPassword !== confirmPassword) {
                alert("New password and confirm password do not match.");
                return false; // Prevent form submission
            }
            return true;
            }
        </script>
    </body>
</html>