<?php
// VIEW: coordinator dashboard. It only shows data; the buttons go to the coordinator controller.
session_start();
require_once "../model/helpRequestModel.php";

// Only logged-in coordinators can open this page.
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "Emergency Coordinator") {
    header("Location: login.php");
    exit;
}

// Get the data this page shows from the model.
$requests = getAllRequests();
$pendingCount = countPendingRequests();
$statuses = ["Pending", "Assigned to a team", "Completed"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emergency Coordinator Dashboard | SafeCity</title>
    <link rel="stylesheet" href="../Css/coordinator.css">
</head>
<body>
    <header>
        <h1>Emergency Coordinator Dashboard</h1>
        <nav><a href="index.html">Home</a> | <a href="alerts.html">Alerts</a> | <a href="shelters.html">Shelters</a> | <a href="../controller/logoutController.php">Logout</a></nav>
    </header>
    <hr>
    <main>
        <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION["name"]); ?></strong>. Manage response activities from this portal.</p>
        <section>
            <h2>Disaster Scenario Control</h2>
            <form action="#" method="get">
                <p><label for="scenario">Scenario type:</label>
                    <select id="scenario" name="scenario"><option>Flood</option><option>Cyclone</option><option>Earthquake</option></select>
                </p>
                <p><label for="speed">Simulation speed:</label>
                    <select id="speed" name="speed"><option>Slow</option><option>Normal</option><option>Fast</option></select>
                </p>
                <button type="button">Start Scenario</button>
                <button type="button">Pause Scenario</button>
                <button type="reset">Reset Options</button>
            </form>
            <p>Scenario controls are interface examples only; no simulation runs in HTML.</p>
        </section>
        <section>
            <h2>Manage a Shelter</h2>
            <form action="#" method="get">
                <p><label for="shelter-name">Shelter name:</label><br><input id="shelter-name" name="shelter-name" required></p>
                <p><label for="capacity">Total capacity:</label><br><input type="number" id="capacity" name="capacity" min="0"></p>
                <p><label for="food-stock">Food stock (units):</label><br><input type="number" id="food-stock" name="food-stock" min="0"></p>
                <button type="submit">Save Shelter Details</button>
            </form>
        </section>
        <section>
            <h2>Road Status</h2>
            <table border="1" cellpadding="6">
                <thead><tr><th>Road</th><th>Area</th><th>Status</th><th>Action (demo)</th></tr></thead>
                <tbody>
                    <tr><td>River Road</td><td>North District</td><td>Closed</td><td><button type="button">Reopen</button></td></tr>
                    <tr><td>Central Avenue</td><td>Central District</td><td>Open</td><td><button type="button">Close</button></td></tr>
                </tbody>
            </table>
        </section>
        <section>
            <h2>Rescue Team Approval</h2>
            <table border="1" cellpadding="6">
                <thead><tr><th>Team</th><th>Area</th><th>Approval Status</th><th>Action</th></tr></thead>
                <tbody><tr><td>Team Alpha</td><td>North District</td><td>Pending</td><td><button type="button">Approve</button></td></tr></tbody>
            </table>
        </section>
        <section>
            <h2>Response Summary (sample)</h2>
            <ul><li>Evacuees assisted: 120</li><li>Open shelters: 4</li><li>Pending help requests: <span id="pending-count"><?php echo $pendingCount; ?></span></li><li>Reported supply shortages: 3</li></ul>
        </section>
        <section>
            <h2>Citizen Help Requests</h2>

            <?php if (isset($_SESSION["error"])) { ?>
            <p class="error"><?php echo htmlspecialchars($_SESSION["error"]); ?></p>
            <?php unset($_SESSION["error"]); ?>
        <?php } ?>
        <?php if (isset($_SESSION["success"])) { ?>
            <p class="success"><?php echo htmlspecialchars($_SESSION["success"]); ?></p>
            <?php unset($_SESSION["success"]); ?>
        <?php } ?>

            <p id="ajax-message"></p>

            <table border="1" cellpadding="6" id="requests-table">
                <thead><tr><th>ID</th><th>Citizen</th><th>Location</th><th>People</th><th>Type</th><th>Details</th><th>Status</th><th>Delete</th></tr></thead>
                <tbody>
                    <?php if (count($requests) === 0) { ?>
                        <tr><td colspan="8">No help requests yet.</td></tr>
                    <?php } ?>

                    <?php foreach ($requests as $row) { ?>
                        <tr id="request-<?php echo $row["id"]; ?>">
                            <td>HR-<?php echo $row["id"]; ?></td>
                            <td><?php echo htmlspecialchars($row["name"]); ?></td>
                            <td><?php echo htmlspecialchars($row["location"]); ?></td>
                            <td><?php echo $row["people"]; ?></td>
                            <td><?php echo htmlspecialchars($row["type"]); ?></td>
                            <td><?php echo htmlspecialchars($row["details"]); ?></td>
                            <td>
                                <form action="../controller/coordinatorController.php" method="post" class="status-form">
                                    <input type="hidden" name="request_id" value="<?php echo $row["id"]; ?>">
                                    <input type="hidden" name="action" value="update">
                                    <select name="status">
                                        <?php foreach ($statuses as $status) { ?>
                                            <option <?php if ($status === $row["status"]) { echo "selected"; } ?>><?php echo $status; ?></option>
                                        <?php } ?>
                                    </select>
                                    <button type="submit">Update</button>
                                </form>
                            </td>
                            <td>
                                <form action="../controller/coordinatorController.php" method="post" class="delete-form" onsubmit="return confirm('Delete this request?');">
                                    <input type="hidden" name="request_id" value="<?php echo $row["id"]; ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <button type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>
    </main>
    <script src="../JavaScript/coordinator.js"></script>
    <script src="../JavaScript/coordinatorAjax.js"></script>
</body>
</html>
