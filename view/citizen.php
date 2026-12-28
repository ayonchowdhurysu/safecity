<?php
// VIEW: citizen portal. It only shows data; the form goes to the help request controller.
session_start();
require_once "../model/helpRequestModel.php";

// Only logged-in citizens can open this page.
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "Citizen") {
    header("Location: login.php");
    exit;
}

// Get this citizen's requests from the model.
$requests = getRequestsByUser($_SESSION["user_id"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citizen Portal | SafeCity</title>
    <link rel="stylesheet" href="../Css/citizen.css">
</head>
<body>
   
    <header>
        <h1>Citizen Portal</h1>

        <nav><a href="index.html">Home</a> | <a href="shelters.html">Find Shelters</a> | <a href="alerts.html">Alerts</a> | <a href="../controller/logoutController.php">Logout</a></nav>
        
    </header>
    <hr>

   
    <main>
        <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION["name"]); ?></strong>. Check sample neighborhood alerts, explore shelter information, and submit a request for assistance.</p>

        
        <section>

            <h2>Neighborhood Risk Information</h2>

            <form action="#" method="get">
                <p><label for="neighborhood">Choose neighborhood:</label><br>

                    <select id="neighborhood" name="neighborhood"><option>North District</option><option>Central District</option><option>South District</option></select>
                </p>
                <button type="submit">View Area (demo)</button>
            </form>

            <table border="1" cellpadding="6">
                <thead><tr><th>Neighborhood</th><th>Risk</th><th>Advice</th></tr></thead>

                <tbody>
                    <tr><td>North District</td><td>High</td><td>Avoid low-lying roads and follow official instructions.</td></tr>

                    <tr><td>Central District</td><td>Medium</td><td>Keep emergency supplies ready.</td></tr>

                    <tr><td>South District</td><td>Low</td><td>Continue to monitor alerts.</td></tr>
                </tbody>

            </table>

            <p>Risk information is static sample data. This page does not calculate a live risk level or route.</p>

        </section>

   
        <section>

            <h2>Find a Shelter</h2>
            <p><a href="shelters.html">View shelter list, capacity, and available supplies</a>.</p>

        </section>

       
        <section>
            <h2>Request Help</h2>

            <?php if (isset($_SESSION["error"])) { ?>
            <p class="error"><?php echo htmlspecialchars($_SESSION["error"]); ?></p>
            <?php unset($_SESSION["error"]); ?>
        <?php } ?>
        <?php if (isset($_SESSION["success"])) { ?>
            <p class="success"><?php echo htmlspecialchars($_SESSION["success"]); ?></p>
            <?php unset($_SESSION["success"]); ?>
        <?php } ?>

            <form action="../controller/helpRequestController.php" method="post">
                <fieldset>
                    <legend>Help Request Details</legend>

                    <p><label for="help-location">Current location / neighborhood:</label><br><input id="help-location" name="location" required></p>

                    <p><label for="people-count">Number of people needing help:</label><br><input type="number" id="people-count" name="people" min="1" required></p>

                    <p><label for="need-type">Type of help:</label><br><select id="need-type" name="need"><option>Rescue</option><option>Medical</option><option>Food</option></select></p>

                    <p><label for="help-details">Details:</label><br><textarea id="help-details" name="details" rows="4" cols="40"></textarea></p>

                    <button type="submit">Submit Help Request</button>

                    <button type="reset">Clear Form</button>
                </fieldset>

            </form>
        </section>

        
        <section>

            <h2>My Help Requests</h2>

            <table border="1" cellpadding="6">

                <thead><tr><th>Request ID</th><th>Location</th><th>People</th><th>Type</th><th>Status</th></tr></thead>

                <tbody>
                    <?php if (count($requests) === 0) { ?>
                        <tr><td colspan="5">You have not sent any help requests yet.</td></tr>
                    <?php } ?>

                    <?php foreach ($requests as $row) { ?>
                        <tr>
                            <td>HR-<?php echo $row["id"]; ?></td>
                            <td><?php echo htmlspecialchars($row["location"]); ?></td>
                            <td><?php echo $row["people"]; ?></td>
                            <td><?php echo htmlspecialchars($row["type"]); ?></td>
                            <td><?php echo htmlspecialchars($row["status"]); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>

            </table>

        </section>

       
        <section>

            <h2>Safety Confirmation</h2>

            <form action="#" method="get">
                <p><label><input type="checkbox" name="self-safe"> I confirm that I am safe.</label></p>
                <p><label><input type="checkbox" name="family-safe"> I confirm that my family members are safe.</label></p>
                <button type="submit">Submit Safety Confirmation (demo)</button>
            </form>

        </section>
    </main>

  
    <script src="../JavaScript/citizen.js"></script>
</body>
</html>