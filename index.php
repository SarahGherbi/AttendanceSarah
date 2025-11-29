<?php
require_once 'db_connect.php';
$conn = db_connect();

// Fetch active session (if any)
$sessionQ = $conn->query("
    SELECT * FROM attendance_sessions 
    WHERE status='open' 
    ORDER BY date DESC, id DESC 
    LIMIT 1
");
$activeSession = $sessionQ ? $sessionQ->fetch_assoc() : null;
// Normalize active session fields to avoid undefined index warnings
$activeSessionId = $activeSession['id'] ?? 0;
$activeSessionGroup = $activeSession['group_id'] ?? '';
$activeSessionOpenedBy = $activeSession['opened_by'] ?? '';
$activeSessionDate = $activeSession['date'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">

<link rel="stylesheet" href="style.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Session styles moved to style.css for consistency and reuse -->

</head>
<body>


<!-- Decorative hero image -->
<div class="header-hero">
    <!-- Inline SVG to avoid needing an external image file -->
    <svg class="header-image" viewBox="0 0 900 180" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Attendance system banner">
        <defs>
            <linearGradient id="g1" x1="0" x2="1">
                <stop offset="0%" stop-color="#a7c8ff"/>
                <stop offset="100%" stop-color="#7baeff"/>
            </linearGradient>
        </defs>
        <rect width="100%" height="100%" rx="12" ry="12" fill="url(#g1)" />
        <g fill="#ffffff" font-family="Poppins, Arial, sans-serif">
            <text x="50" y="70" font-size="44" font-weight="700">Attendance</text>
            <text x="50" y="115" font-size="20" fill-opacity="0.95">Simple, quick attendance tracking</text>
        </g>
        <g transform="translate(700,30)" fill="#ffffff" opacity="0.95">
            <rect x="0" y="0" width="160" height="120" rx="10" ry="10" fill="#000" fill-opacity="0.08" />
            <circle cx="40" cy="48" r="18" />
            <rect x="70" y="30" width="70" height="12" rx="6" ry="6" />
            <rect x="70" y="56" width="50" height="10" rx="5" ry="5" />
        </g>
    </svg>
</div>

<!-- SESSION MANAGEMENT -->
<?php if ($activeSession): ?>
    <div class="session-card">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
            <div>
                <h2 style="margin:0 0 6px 0;">Active Session</h2>
                <div style="color:#2e7d32; font-weight:600;">Session ID: <?= htmlspecialchars($activeSessionId) ?></div>
                <div class="small-muted">Group: <?= htmlspecialchars($activeSessionGroup) ?> — Opened by: <?= htmlspecialchars($activeSessionOpenedBy) ?><?php if ($activeSessionDate): ?> on <?= htmlspecialchars($activeSessionDate) ?><?php endif; ?></div>
            </div>
            <div style="display:flex;gap:8px;align-items:center;">
                <form method="POST" action="close_session.php" style="margin:0;">
                    <input type="hidden" name="session_id" value="<?= htmlspecialchars($activeSessionId) ?>">
                    <button type="submit" class="btn-close session-actions">Close Session</button>
                </form>
                <a class="add-btn" href="view_attendance.php?session_id=<?= htmlspecialchars($activeSessionId) ?>&session_num=1">View Attendance</a>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="session-card">
        <h2 style="text-align:center; margin-top:0;">Start Attendance Session</h2>
        <form method="POST" action="create_session.php">
            <div class="session-grid">
                <div class="session-field">
                    <label for="course_id">Course ID</label>
                    <input id="course_id" type="number" name="course_id" value="1" required>
                </div>
                <div class="session-field">
                    <label for="group_id">Group ID</label>
                    <input id="group_id" type="text" name="group_id" value="G1" required>
                </div>
                <div class="session-field">
                    <label for="opened_by">Professor ID</label>
                    <input id="opened_by" type="number" name="opened_by" value="1" required>
                </div>
            </div>
            <div class="session-actions">
                <button type="submit" class="btn-start">Start Session</button>
            </div>
        </form>
        <div id="sessionNotice" class="small-muted">
            <strong>No active session.</strong> You must start a session before modifying attendance. Use the form above to begin.
        </div>
        <div style="text-align:center; margin-top:10px;"><a href="list_sessions.php">See all sessions</a></div>
    </div>
<?php endif; ?>


<!-- SEARCH BAR (only shown when a session is active) -->
<?php if ($activeSession): ?>
<div style="text-align:center; margin-top:15px;">
    <input type="text" id="searchName" placeholder="Search by name" style="width:60%; padding:8px;">
</div>
<?php endif; ?>


<!-- SORTING & REPORT BUTTONS (only shown when a session is active) -->
<?php if ($activeSession): ?>
<div class="buttons" style="text-align:center; margin:10px 0;">
    <button id="sortAbs">Sort by Absences ↑</button>
    <button id="sortPar">Sort by Participation ↓</button>
    <button id="highlightGood">Highlight Excellent Students</button>
    <button id="showReport">Show Report</button>
    <button id="saveAll">Save Session</button>
</div>
<?php endif; ?>


<!-- ATTENDANCE TABLE -->
<div id="attendanceWrapper" data-active-session="<?= htmlspecialchars($activeSessionId) ?>" <?= $activeSession ? '' : 'style="display:none;"' ?> >
<table id="attendanceTable">
    <thead>
        <tr>
            <th>Fullname</th>
            <th>Matricule</th>

            <th colspan="6">Sessions</th>
            <th colspan="6">Participation</th>

            <th>Absences</th>
            <th>Participation Count</th>
            <th>Message</th>
        </tr>

        <tr class="mini">
            <th></th><th></th>

            <th>S1</th><th>S2</th><th>S3</th><th>S4</th><th>S5</th><th>S6</th>
            <th>P1</th><th>P2</th><th>P3</th><th>P4</th><th>P5</th><th>P6</th>

            <th></th><th></th><th></th>
        </tr>
    </thead>

    <tbody id="attendanceBody">
        <!-- Loaded by attendance_rows.php via AJAX -->
    </tbody>
</table>
</div>


<!-- ADD STUDENT BUTTON (only when session active) -->
<?php if ($activeSession): ?>
<div class="top-add-button">
    <a href="add_student.php" class="add-btn">Add New Student</a>
</div>
<?php endif; ?>


<!-- REPORT SECTION -->
<section id="reportSection"></section>

<script src="script.js"></script>

</body>
</html>
