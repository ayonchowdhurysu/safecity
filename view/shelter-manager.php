<?php
// VIEW: shelter manager dashboard. The evacuee forms go to the evacuee controller.
session_start();
require_once "../model/evacueeModel.php";

// Only logged-in shelter managers can open this page.
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "Shelter Manager") {
    header("Location: login.php");
    exit;
}

// Get the data this page shows from the model.
$capacity = 200;
$evacuees = getAllEvacuees();
$totalPeople = countEvacueePeople();
$available = $capacity - $totalPeople;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shelter Manager | SafeCity</title>
    <link rel="stylesheet" href="../Css/shelter.css">
</head>

<body>

    <header>
        <h1>Shelter Manager Dashboard</h1>
        <p>SafeCity Disaster Response and Evacuation Management System</p>
        <p class="top-links"><a href="index.html">Home</a> | <a href="shelters.html">Shelters</a> | <a href="alerts.html">Alerts</a> | <a href="../controller/logoutController.php">Logout</a></p>
    </header>

    <nav class="tabs">
        <button id="dashboardBtn">Dashboard</button>
        <button id="evacueesBtn">Evacuees</button>
        <button id="occupancyBtn">Occupancy</button>
        <button id="inventoryBtn">Inventory</button>
        <button id="requestsBtn">Supply Requests</button>
        <button id="reportsBtn">Reports</button>
    </nav>

    <main>

        <section id="dashboard">

            <h2>Shelter Manager Dashboard</h2>
            <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION["name"]); ?></strong>, to the SafeCity Shelter Management Panel.</p>

            <?php if (isset($_SESSION["error"])) { ?>
            <p class="error"><?php echo htmlspecialchars($_SESSION["error"]); ?></p>
            <?php unset($_SESSION["error"]); ?>
        <?php } ?>
        <?php if (isset($_SESSION["success"])) { ?>
            <p class="success"><?php echo htmlspecialchars($_SESSION["success"]); ?></p>
            <?php unset($_SESSION["success"]); ?>
        <?php } ?>

            <div class="cards">

                <div class="card">
                    <h3>Current Evacuees</h3>
                    <p id="evacueeCount"><?php echo $totalPeople; ?></p>
                </div>

                <div class="card">
                    <h3>Shelter Capacity</h3>
                    <p id="shelterCapacity"><?php echo $capacity; ?></p>
                </div>

                <div class="card">
                    <h3>Available Spaces</h3>
                    <p id="availableSpaces"><?php echo $available; ?></p>
                </div>

            </div>

            <h3>Shelter Information</h3>
            <p>Shelter Name: Community Hall A</p>
            <p>Location: Dhaka</p>
            <p>Maximum Capacity: 200 people</p>

        </section>

        <section id="evacuees" class="hidden">

            <h2>Evacuee Registration</h2>

            <form id="evacueeForm" action="../controller/evacueeController.php" method="post">

                <input type="hidden" name="action" value="add">

                <label>Evacuee Name</label>
                <input type="text" id="evacueeName" name="name" required>

                <label>Household Size</label>
                <input type="number" id="householdSize" name="household" min="1" required>

                <label>Special Assistance Requirements</label>
                <input type="text" id="assistance" name="assistance">

                <button type="submit">Register Evacuee</button>

            </form>

            <h3>Registered Evacuees</h3>
            <div id="evacueeList">
                <?php if (count($evacuees) === 0) { ?>
                    <p>No evacuees registered yet.</p>
                <?php } ?>

                <?php foreach ($evacuees as $evacuee) { ?>
                    <p>
                        Name: <?php echo htmlspecialchars($evacuee["name"]); ?><br>
                        Household Size: <?php echo $evacuee["household"]; ?><br>
                        Special Assistance: <?php echo htmlspecialchars($evacuee["assistance"] !== "" ? $evacuee["assistance"] : "None"); ?>
                    </p>
                    <form action="../controller/evacueeController.php" method="post" onsubmit="return confirm('Record departure for this household?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="evacuee_id" value="<?php echo $evacuee["id"]; ?>">
                        <button type="submit">Record Departure</button>
                    </form>
                    <hr>
                <?php } ?>
            </div>

        </section>


        <section id="occupancy" class="hidden">

            <h2>Shelter Occupancy</h2>

            <p>Maximum Capacity: <?php echo $capacity; ?></p>
            <p>Current Evacuees: <span id="occupancyCount"><?php echo $totalPeople; ?></span></p>
            <p>Available Spaces: <span id="occupancyAvailable"><?php echo $available; ?></span></p>

            <p id="shelterStatus">Shelter Status: <?php echo ($available === 0) ? "FULL" : "Available"; ?></p>

            <p>To record a departure, open the Evacuees tab and click "Record Departure" for that household.</p>

        </section>


        <section id="inventory" class="hidden">

            <h2>Shelter Inventory</h2>

            <form id="inventoryForm">

                <label>Supply Name</label>

                <select id="supplyName">
                    <option value="Food">Food</option>
                    <option value="Drinking Water">Drinking Water</option>
                    <option value="Blankets">Blankets</option>
                    <option value="Medical Supplies">Medical Supplies</option>
                </select>

                <label>Quantity</label>
                <input type="number" id="supplyQuantity" min="1" required>

                <button type="submit">Update Inventory</button>

            </form>

            <h3>Available Supplies</h3>
            <div id="inventoryList"></div>

        </section>


        <section id="requests" class="hidden">

            <h2>Request Additional Supplies</h2>

            <form id="requestForm">

                <label>Supply Required</label>
                <input type="text" id="requestedSupply" required>

                <label>Required Quantity</label>
                <input type="number" id="requestedQuantity" min="1" required>

                <label>Reason for Request</label>
                <textarea id="requestReason" required></textarea>

                <button type="submit">Submit Request</button>

            </form>

            <div id="requestMessage"></div>

        </section>


        <section id="reports" class="hidden">

            <h2>Submit Shelter Report</h2>

            <form id="reportForm">

                <label>Report Category</label>

                <select id="reportCategory">
                    <option value="Overcrowding">Overcrowding</option>
                    <option value="Sanitation">Sanitation</option>
                    <option value="Damaged Facilities">Damaged Facilities</option>
                    <option value="Safety Concerns">Safety Concerns</option>
                </select>

                <label>Report Details</label>
                <textarea id="reportDetails" required></textarea>

                <button type="submit">Submit Report</button>

            </form>

            <div id="reportMessage"></div>

        </section>

    </main>

    <footer>
        <p>SafeCity - Disaster Response System</p>
    </footer>

    <script src="../JavaScript/shelter.js"></script>

</body>
</html>
