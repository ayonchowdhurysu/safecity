// AJAX: update or delete help requests without reloading the page.
const ajaxMessage = document.getElementById("ajax-message");
const pendingCount = document.getElementById("pending-count");

// Send data to the AJAX controller and run "done" with the JSON answer.
function sendRequest(data, done) {
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "../controller/requestAjaxController.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onload = function () {
        const response = JSON.parse(xhr.responseText);

        ajaxMessage.textContent = response.message;
        ajaxMessage.className = response.success ? "success" : "error";

        if (response.success) {
            pendingCount.textContent = response.pendingCount;
            done(response);
        }
    };

    xhr.send(data);
}

// Update buttons
const statusForms = document.querySelectorAll(".status-form");

statusForms.forEach(function (form) {
    form.addEventListener("submit", function (event) {
        event.preventDefault();

        const requestId = form.elements["request_id"].value;
        const status = form.elements["status"].value;
        const data = "action=update&request_id=" + requestId + "&status=" + encodeURIComponent(status);

        sendRequest(data, function () {
            // The new status is already selected in the dropdown, so nothing else to change.
        });
    });
});

// Delete buttons
const deleteForms = document.querySelectorAll(".delete-form");

deleteForms.forEach(function (form) {
    form.addEventListener("submit", function (event) {
        // If the user pressed Cancel on the confirm box, stop here.
        if (event.defaultPrevented) {
            return;
        }
        event.preventDefault();

        const requestId = form.elements["request_id"].value;
        const data = "action=delete&request_id=" + requestId;

        sendRequest(data, function () {
            // Remove the row from the table.
            document.getElementById("request-" + requestId).remove();

            // Show a message if the table is now empty.
            const tbody = document.querySelector("#requests-table tbody");
            if (tbody.rows.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8">No help requests yet.</td></tr>';
            }
        });
    });
});
