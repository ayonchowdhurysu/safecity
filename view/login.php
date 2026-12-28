<?php
// VIEW: login page. The form is sent to the login controller.
session_start();

// Fill the email box from the cookie if the user ticked "Remember me" before.
$savedEmail = "";
if (isset($_COOKIE["remember_email"])) {
    $savedEmail = $_COOKIE["remember_email"];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SafeCity</title>
    <link rel="stylesheet" href="../Css/login.css">
</head>
<body>
    <header>
        <h1>SafeCity Login</h1>
        <nav><a href="index.html">Home</a> | <a href="register.php">Register</a></nav>
    </header>
    <hr>
    <main>
        <h2>Sign in to your account</h2>
        <?php if (isset($_SESSION["error"])) { ?>
            <p class="error"><?php echo htmlspecialchars($_SESSION["error"]); ?></p>
            <?php unset($_SESSION["error"]); ?>
        <?php } ?>
        <?php if (isset($_SESSION["success"])) { ?>
            <p class="success"><?php echo htmlspecialchars($_SESSION["success"]); ?></p>
            <?php unset($_SESSION["success"]); ?>
        <?php } ?>
        <form action="../controller/loginController.php" method="post">
            <p><label for="email">Email address:</label><br><input type="email" id="email" name="email" value="<?php echo htmlspecialchars($savedEmail); ?>" required></p>
            <p><label for="password">Password:</label><br><input type="password" id="password" name="password" required></p>
            <p><label><input type="checkbox" name="remember" <?php if ($savedEmail !== "") { echo "checked"; } ?>> Remember me</label></p>
            <p><button type="submit">Login</button> <button type="reset">Clear</button></p>
        </form>
        <p><a href="#" id="forgot-password">Forgot password?</a></p>
        <p>New to SafeCity? <a href="register.php">Create an account</a>.</p>
    </main>
    <script src="../JavaScript/login.js"></script>
</body>
</html>
