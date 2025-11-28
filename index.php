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
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Attendance System</title>

<link rel="stylesheet" href="style.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<style>
.top-add-button {
    text-align:center;
    margin-top:20px;
}

.add-btn {
    padding:10px 20px;
    background:#4285F4;
    color:white;
    border-radius:5px;
    text-decoration:none;
    font-size:16px;
}

.add-btn:hover {
    background:#2f6bd6;
}
</style>

</head>
<body>

<h1 style="text-align:center">Attendance System</h1>

<!-- SESSION MANAGEMENT -->
<?php if ($activeSession): ?>
    <p style="text-align:center; color:green;">
        Active Session ID: <strong><?= htmlspecialchars($activeSession['id']) ?></strong> 
        (Group: <?= htmlspecialchars($activeSession['group_id']) ?>)
    </p>

    <form method="POST" action="close_session.php" style="text-align:center;">
        <input type="hidden" name="session_id" value="<?= htmlspecialchars($activeSession['id']) ?>">
        <button type="submit">Close Session</button>
    </form>

<?php else: ?>
    <form method="POST" action="create_session.php" style="text-align:center; margin-bottom:20px;">
        Course ID: 
        <input type="number" name="course_id" value="1" required>
        Group ID: 
        <input type="text" name="group_id" value="G1" required>
        Professor ID: 
        <input type="number" name="opened_by" value="1" required>
        <button type="submit">Start New Session</button>
    </form>
<?php endif; ?>


<!-- SEARCH BAR -->
<div style="text-align:center; margin-top:15px;">
    <input type="text" id="searchName" placeholder="Search by name" style="width:60%; padding:8px;">
</div>


<!-- SORTING & REPORT BUTTONS -->
<div class="buttons" style="text-align:center; margin:10px 0;">
    <button id="sortAbs">Sort by Absences ↑</button>
    <button id="sortPar">Sort by Participation ↓</button>
    <button id="highlightGood">Highlight Excellent Students</button>
    <button id="showReport">Show Report</button>
    <button id="saveAll">Save All</button>
    <?php if ($activeSession): ?>
        <a class="add-btn" href="view_attendance.php?session_id=<?= htmlspecialchars($activeSession['id']) ?>&session_num=1" style="margin-left:8px;">View Attendance</a>
    <?php endif; ?>
</div>


<!-- ATTENDANCE TABLE -->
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


<!-- ADD STUDENT BUTTON RESTORED -->
<div class="top-add-button">
    <a href="add_student.php" class="add-btn">Add New Student</a>
</div>


<!-- REPORT SECTION -->
<section id="reportSection"></section>

<script src="script.js"></script>

</body>
</html>
