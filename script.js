document.addEventListener("DOMContentLoaded", function () {
    const submitBtn = document.getElementById("submitBtn");
    const form = document.getElementById("registrationForm");

    submitBtn.addEventListener("click", function (e) {
        const pw = document.getElementById('password').value;
        const confirmPw = document.getElementById('confirmPassword').value;

        const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

        if (pw !== confirmPw) {
            alert("The passwords do not match.");
            return;
        }
 
        if (!regex.test(pw)) {
            alert("Password must be at least 8 characters long and include:\n- An uppercase letter\n- A lowercase letter\n- A number\n- A special character.");
            return;
        }

        // If all checks pass, submit the form manually
        form.submit();
    });
});

function confirmation(){
    const confirmed = confirm("Do you want to log out?")
    if(confirmed){
      alert("You have successfully logged out");
      window.location.href = 'login_admin_page.php';
    }
    return false;
  }