// Safely escape text typed by users before it is shown on the page.
function escapeHTML(text) {
    const div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
}

// DASHBOARD NAVIGATION

function showSection(sectionId) {

    document.getElementById("dashboard").classList.add("hidden");
    document.getElementById("evacuees").classList.add("hidden");
    document.getElementById("occupancy").classList.add("hidden");
    document.getElementById("inventory").classList.add("hidden");
    document.getElementById("requests").classList.add("hidden");
    document.getElementById("reports").classList.add("hidden");

    document.getElementById(sectionId).classList.remove("hidden");
}

document.getElementById("dashboardBtn").addEventListener("click", function() {
    showSection("dashboard");
});

document.getElementById("evacueesBtn").addEventListener("click", function() {
    showSection("evacuees");
});

document.getElementById("occupancyBtn").addEventListener("click", function() {
    showSection("occupancy");
});

document.getElementById("inventoryBtn").addEventListener("click", function() {
    showSection("inventory");
});

document.getElementById("requestsBtn").addEventListener("click", function() {
    showSection("requests");
});

document.getElementById("reportsBtn").addEventListener("click", function() {
    showSection("reports");
});

// EVACUEE REGISTRATION
// The form is sent to evacueeController.php and saved in the database.
// JavaScript only checks the form first, so wrong data is not sent.

document.getElementById("evacueeForm").addEventListener("submit", function(event) {

    let name = document.getElementById("evacueeName").value.trim();

    let household = Number(
        document.getElementById("householdSize").value
    );

    let available = Number(
        document.getElementById("availableSpaces").textContent
    );

    if (name === "" || household < 1 || !Number.isInteger(household)) {

        event.preventDefault();
        alert("Please enter a valid name and household size.");

    }

    else if (household > available) {

        event.preventDefault();
        alert("Not enough available shelter spaces!");

    }
});

// Open the right tab after the page reloads (for example ?tab=evacuees).
const params = new URLSearchParams(window.location.search);

if (params.get("tab")) {
    showSection(params.get("tab"));
}

// INVENTORY MANAGEMENT

let inventory = [];

function displayInventory() {

    let output = "";

    for (let i = 0; i < inventory.length; i++) {

        output += "<p>";
        output += escapeHTML(inventory[i].name) + ": ";
        output += inventory[i].quantity;
        output += "</p>";

    }

    document.getElementById("inventoryList").innerHTML = output;
}


document.getElementById("inventoryForm").addEventListener("submit", function(event) {

    event.preventDefault();

    let name = document.getElementById("supplyName").value;

    let quantity = Number(
        document.getElementById("supplyQuantity").value
    );

    if (quantity < 1 || !Number.isInteger(quantity)) {

        alert("Enter a valid quantity.");

        return;

    }

    let found = false;

    for (let i = 0; i < inventory.length; i++) {

        if (inventory[i].name === name) {

            inventory[i].quantity = inventory[i].quantity + quantity;

            found = true;

        }
    }

    if (found === false) {

        let item = {
            name: name,
            quantity: quantity
        };

        inventory.push(item);

    }

    displayInventory();

    document.getElementById("inventoryForm").reset();

    alert("Inventory updated successfully!");

});

// SUPPLY REQUESTS

document.getElementById("requestForm").addEventListener("submit", function(event) {

    event.preventDefault();

    let supply = document.getElementById("requestedSupply").value;

    let quantity = document.getElementById("requestedQuantity").value;

    let reason = document.getElementById("requestReason").value;

    document.getElementById("requestMessage").innerHTML =
        "<p>Supply request submitted successfully!</p>" +
        "<p>Supply: " + escapeHTML(supply) + "</p>" +
        "<p>Quantity: " + escapeHTML(quantity) + "</p>" +
        "<p>Reason: " + escapeHTML(reason) + "</p>";

    document.getElementById("requestForm").reset();

});


// SHELTER REPORTS

document.getElementById("reportForm").addEventListener("submit", function(event) {

    event.preventDefault();

    let category = document.getElementById("reportCategory").value;

    let details = document.getElementById("reportDetails").value;

    document.getElementById("reportMessage").innerHTML =
        "<p>Report submitted successfully!</p>" +
        "<p>Category: " + escapeHTML(category) + "</p>" +
        "<p>Details: " + escapeHTML(details) + "</p>";

    document.getElementById("reportForm").reset();

});
