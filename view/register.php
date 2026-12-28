<?php
// VIEW: register page. The form is sent to the register controller.
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | SafeCity</title>
    <link rel="stylesheet" href="../Css/registration.css">
    <script src="../JavaScript/registration.js" defer></script>
</head>
<body>
    <header>
        <h1>Create a SafeCity Account</h1>
        <nav><a href="index.html">Home</a> | <a href="login.php">Login</a></nav>
    </header>
    <hr>
    <main>
        <?php if (isset($_SESSION["error"])) { ?>
            <p class="error"><?php echo htmlspecialchars($_SESSION["error"]); ?></p>
            <?php unset($_SESSION["error"]); ?>
        <?php } ?>
        <?php if (isset($_SESSION["success"])) { ?>
            <p class="success"><?php echo htmlspecialchars($_SESSION["success"]); ?></p>
            <?php unset($_SESSION["success"]); ?>
        <?php } ?>
        <form action="../controller/registerController.php" method="post">
            <fieldset>
                <legend>Personal Information</legend>
                <p><label for="fullname">Full name:</label><br><input type="text" id="fullname" name="fullname" required></p>
                <p><label for="reg-email">Email:</label><br><input type="email" id="reg-email" name="email" required><br><span id="email-status"></span></p>
                <p><label for="phone">Phone number:</label><br><input type="tel" id="phone" name="phone" required></p>
                <p><label for="address">Area / neighborhood:</label><br><input type="text" id="address" name="address" required></p>
            </fieldset>
            <fieldset>
                <legend>Account Information</legend>
                <p><label for="new-password">Create password:</label><br><input type="password" id="new-password" name="password" required></p>
                <p><label for="user-role">Register as:</label><br>
                    <select id="user-role" name="role" required>
                        <option value="">Select a user type</option>
                        <option>Citizen</option>
                        <option>Rescue Team Member</option>
                        <option>Shelter Manager</option>
                        <option>Emergency Coordinator</option>
                    </select>
                </p>
            </fieldset>
            <p><button type="submit">Register</button> <button type="reset">Reset Form</button></p>
        </form>
        <p>Already registered? <a href="login.php">Login here</a>.</p>
    </main>
    <script src="../JavaScript/registerAjax.js"></script>
</body>
</html>
