# SafeCity (MVC + AJAX version): setup on XAMPP (Mac)

1. In `/Applications/XAMPP/xamppfiles/htdocs/`, delete the old `SafeCity` folder and copy in this `SafeCity` folder.
2. Open XAMPP (manager-osx) and start **Apache** and **MySQL**.
3. Database (phpMyAdmin → **Import**):
   - New computer (never imported before): import `database.sql` only.
   - Already imported `database.sql` before: import `update.sql` only (adds the `missions` and `evacuees` tables and 2 new accounts).
4. Open http://localhost/SafeCity/ (it opens `view/index.html`).

Sample accounts (password `password123`): `coordinator@safecity.com`, `citizen@safecity.com`, `rescue@safecity.com`, `shelter@safecity.com`

## Folder structure

```
SafeCity/
├── index.php                  opens view/index.html
├── database.sql               creates the database and all 4 tables (new install)
├── update.sql                 adds missions + evacuees to an existing database
├── model/                     MODEL: talks to the database
│   ├── db.php                 getConnection()
│   ├── userModel.php          getUserByEmail(), emailExists(), addUser()
│   ├── missionModel.php       getAllMissions(), updateMissionStatus()
│   ├── evacueeModel.php       addEvacuee(), getAllEvacuees(), countEvacueePeople(), deleteEvacuee()
│   └── helpRequestModel.php   addHelpRequest(), getRequestsByUser(), getAllRequests(),
│                              countPendingRequests(), updateRequestStatus(), deleteRequest()
├── view/                      VIEW: what the user sees
│   ├── index.html, alerts.html, shelters.html
│   └── login.php, register.php, citizen.php, coordinator.php, rescue-team.php, shelter-manager.php
├── controller/                CONTROLLER: receives forms, checks data, decides what happens
│   ├── loginController.php
│   ├── registerController.php
│   ├── logoutController.php
│   ├── helpRequestController.php
│   ├── coordinatorController.php
│   ├── missionController.php       rescue team: update mission status
│   ├── evacueeController.php       shelter manager: register evacuee / record departure
│   ├── checkEmailController.php    AJAX: answers {"exists": true/false}
│   └── requestAjaxController.php   AJAX: update/delete, answers with JSON
├── Css/                       styles used by the views
└── JavaScript/                browser scripts used by the views
```

## How one request flows (example: citizen sends a help request)

1. **View** `view/citizen.php` shows the form. The form's `action` is `../controller/helpRequestController.php`.
2. **Controller** `helpRequestController.php` checks the user is a logged-in citizen and checks the form data.
3. It calls the **Model** function `addHelpRequest()` in `helpRequestModel.php`, which runs the SQL `INSERT`.
4. The controller saves a message in `$_SESSION["success"]` and redirects back to the view.
5. The **View** calls `getRequestsByUser()` and shows the updated table and the message.

## Rules followed
- Only **model** files contain SQL.
- **Views** contain HTML and only read data (they call model "get" functions). They never insert, update or delete.
- **Controllers** contain no HTML. They read `$_POST`, validate, call the model, set a session message, and redirect.
- Alerts, shelters and the home page are static, so they are plain HTML views.

## AJAX + JSON (XMLHttpRequest)

| Feature | Page | JS file | Controller | JSON answer |
|---|---|---|---|---|
| Live "email already registered" check | `view/register.php` | `JavaScript/registerAjax.js` (GET) | `checkEmailController.php` | `{"exists": true}` |
| Update / delete help request without reload | `view/coordinator.php` | `JavaScript/coordinatorAjax.js` (POST) | `requestAjaxController.php` | `{"success": true, "message": "...", "pendingCount": 1}` |

Round trip: user action → JS creates `XMLHttpRequest` → `xhr.open()` + `xhr.send()` → controller checks session and data → model runs SQL →
controller sends `json_encode(...)` → `xhr.onload` runs `JSON.parse(xhr.responseText)` → JS updates the page (text, row removed, pending count).

If JavaScript is turned off, the normal forms still work through `coordinatorController.php` and `registerController.php`.
To watch the requests: Chrome → Inspect → Network tab.

## Who owns which part
| Portal | Member | Table | Model | Controller | View |
|---|---|---|---|---|---|
| Citizen | Ayon | `help_requests` | `helpRequestModel.php` | `helpRequestController.php` | `citizen.php` |
| Coordinator | Kishore | `help_requests` | `helpRequestModel.php` | `coordinatorController.php`, `requestAjaxController.php` | `coordinator.php` |
| Rescue Team | Rahat | `missions` | `missionModel.php` | `missionController.php` | `rescue-team.php` |
| Shelter Manager | Mysha | `evacuees` | `evacueeModel.php` | `evacueeController.php` | `shelter-manager.php` |

## Security
- Prepared statements for every query (no SQL injection)
- `password_hash()` / `password_verify()`
- `htmlspecialchars()` on all output (no XSS)
- Every portal and controller checks the logged-in role
- `session_regenerate_id(true)` after login (no session fixation)
- "Remember me" cookie is `httponly` and `samesite=Lax`
