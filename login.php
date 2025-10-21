<?php
session_start();

// Destroy session only if user is logged in
if (isset($_SESSION['user'])) {
    session_unset(); // Unset all session variables
    session_destroy(); // Destroy the session
    header("Location: login.php"); // Redirect to login page
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Form</title>

    <!-- STYLES -->
    <link href="css/style.css" rel="stylesheet" type="text/css">
    <link rel="shortcut icon" href="images/favicon.ico">

    <!-- SCRIPTS -->
    <script src="js/jquery-2.2.0.min.js"></script>
    <script src="js/notify.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#login_btn').click(function(event) {
                event.preventDefault();

                var username = $('#username').val().trim();
                var password = $('#password').val().trim();

                if (username === '' || password === '') {
                    $("#wrapper").notify("Please enter your username and password", "warn", { position: "top center" });
                } else {
                    // Disable button and show loading indicator
                    $('#login_btn').prop("disabled", true);

                    $.ajax({
                        url: 'login_code.php',
                        type: 'POST',
                        data: { signin_username: username, signin_password: password },
                        dataType: "json",
                        success: function(response) {
                            if (response.status === "success") {
                                $("#wrapper").notify("Login Successful\nRedirecting...", "success", { position: "top center" });

                                setTimeout(function() {
                                    if (response.role === "admin") {
                                        window.location.href = "admin_dashboard.php"; // Redirect admin
                                    } else {
                                        window.location.href = "rectify"; // Redirect normal user
                                    }
                                }, 1500);
                            } else {
                                $("#wrapper").notify(response.message, "error", { position: "top center" });
                                $('#login_btn').prop("disabled", false).val("Login"); // Re-enable button
                            }
                        },
                        error: function() {
                            alert("Cannot connect to the server. Please try again.");
                            $('#login_btn').prop("disabled", false).val("Login");
                        }
                    });
                }
            });
        });
    </script>
</head>
<body>
    <div id="wrapper">
        <form class="login-form">
            <div class="header">
                <h1>Login Form</h1>
                <span>Enter your details below</span>
            </div>
            <div class="content">
                <input id="username" type="text" class="input username" placeholder="Username">
                <input id="password" type="password" class="input password" placeholder="Password">
            </div>
            <div class="footer">
                <input id="login_btn" type="submit" value="Login" class="button">
                <input type="button" value="Register" class="register" onclick="window.location.href='register.php'">
            </div>
        </form>
    </div>
</body>
</html>
