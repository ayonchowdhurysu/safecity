<?php
// VIEW: rescue team dashboard. The mission form goes to the mission controller.
session_start();
require_once "../model/missionModel.php";

// Only logged-in rescue team members can open this page.
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "Rescue Team Member") {
    header("Location: login.php");
    exit;
}

// Get the missions from the model.
$missions = getAllMissions();
$statuses = ["Assigned", "Accepted", "On the way", "Completed"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rescue Team Dashboard | SafeCity</title>
    <link rel="stylesheet" href="../Css/rescue.css">
</head>
<body>
    <header>
        <h1>Rescue Team Member Dashboard</h1>
        <nav><a href="index.html">Home</a> | <a href="alerts.html">Alerts</a> | <a href="../controller/logoutController.php">Logout</a></nav>
    </header>
    <hr>
    <main>
        <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION["name"]); ?></strong>. View assigned missions and report conditions from the field.</p>
        <section>
            <h2>Assigned Missions</h2>
            <table border="1" cellpadding="6">
                <thead><tr><th>Mission ID</th><th>Location</th><th>Task</th><th>Priority</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($missions as $mission) { ?>
                        <tr>
                            <td>MS-<?php echo $mission["id"]; ?></td>
                            <td><?php echo htmlspecialchars($mission["location"]); ?></td>
                            <td><?php echo htmlspecialchars($mission["task"]); ?></td>
                            <td><?php echo htmlspecialchars($mission["priority"]); ?></td>
                            <td><?php echo htmlspecialchars($mission["status"]); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            <?php if (isset($_SESSION["error"])) { ?>
            <p class="error"><?php echo htmlspecialchars($_SESSION["error"]); ?></p>
            <?php unset($_SESSION["error"]); ?>
        <?php } ?>
        <?php if (isset($_SESSION["success"])) { ?>
            <p class="success"><?php echo htmlspecialchars($_SESSION["success"]); ?></p>
            <?php unset($_SESSION["success"]); ?>
        <?php } ?>
            <form action="../controller/missionController.php" method="post">
                <p><label for="mission">Mission:</label>
                    <select id="mission" name="mission">
                        <?php foreach ($missions as $mission) { ?>
                            <option value="<?php echo $mission["id"]; ?>">MS-<?php echo $mission["id"]; ?></option>
                        <?php } ?>
                    </select>
                </p>
                <p><label for="mission-status">Update status:</label>
                    <select id="mission-status" name="status">
                        <?php foreach ($statuses as $status) { ?>
                            <option><?php echo $status; ?></option>
                        <?php } ?>
                    </select>
                </p>
                <button type="submit">Submit Status</button>
            </form>
        </section>
        <section>
            <h2>Team Availability</h2>
            <form action="#" method="get">
                <p><label for="availability">Availability:</label>
                    <select id="availability" name="availability"><option>Available</option><option>Busy</option><option>Unavailable</option></select>
                </p>
                <p><label for="current-area">Current neighborhood:</label><br><input id="current-area" name="current-area" placeholder="Enter current area"></p>
                <button type="submit">Update Team Information</button>
            </form>
        </section>
        <section>
            <h2>Submit Field Report</h2>
            <form action="#" method="get">
                <p><label for="report-area">Location / neighborhood:</label><br><input id="report-area" name="area" required></p>
                <p><label for="hazard">Road condition or hazard:</label><br><select id="hazard" name="hazard"><option>Road open</option><option>Road blocked</option><option>Flooding</option><option>Building damage</option><option>Other hazard</option></select></p>
                <p><label for="rescued">Number of people rescued:</label><br><input type="number" id="rescued" name="rescued" min="0"></p>
                <p><label for="report-notes">Additional notes:</label><br><textarea id="report-notes" name="notes" rows="5" cols="40"></textarea></p>
                <button type="submit">Submit Report (demo)</button>
            </form>
        </section>
        <section>
            <h2>Request Supplies</h2>
            <form action="#" method="get">
                <p><label for="supply-type">Supply type:</label><br><select id="supply-type" name="supply"><option>Medical kits</option><option>Food</option><option>Drinking water</option><option>Blankets</option></select></p>
                <p><label for="supply-quantity">Quantity:</label><br><input type="number" id="supply-quantity" name="quantity" min="1"></p>
                <button type="submit">Request Supplies (demo)</button>
            </form>
        </section>
    </main>
<script src="../JavaScript/rescue.js"></script>
</body>
</html>
