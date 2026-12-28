const forms = document.querySelectorAll("form");
const tables = document.querySelectorAll("table");


forms[0].addEventListener("submit", function (event) {
    event.preventDefault();
    const selectedArea = document.getElementById("neighborhood").value;
    const rows = tables[0].querySelectorAll("tbody tr");

    rows.forEach(function (row) {
        const areaName = row.cells[0].textContent;
        row.style.backgroundColor = (areaName === selectedArea) ? "#fef08a" : "";
    });
});


// The help request form (forms[1]) is sent to citizen.php and saved in the database.

forms[2].addEventListener("submit", function (event) {
    event.preventDefault();
    const selfSafe = forms[2].elements["self-safe"].checked;
    const familySafe = forms[2].elements["family-safe"].checked;

    if (!selfSafe && !familySafe) {
        alert("Please check at least one box before submitting.");
    } else {
        alert("Safety status confirmed. Thank you!");
    }
});