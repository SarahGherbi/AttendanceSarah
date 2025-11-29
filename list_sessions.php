<?php
require_once "db_connect.php";
$conn = db_connect();

$result = $conn->query("SELECT * FROM attendance_sessions ORDER BY id DESC");
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>All Attendance Sessions</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .sessions-container { max-width:980px; margin:18px auto; }
        .sessions-table { width:100%; border-collapse:collapse; background:white; border-radius:8px; overflow:hidden; }
        .sessions-table th, .sessions-table td { padding:10px 12px; text-align:left; border-bottom:1px solid #eef6ff; }
        .sessions-table th { background:#f1f7ff; font-weight:600; }
        .empty-note { padding:18px; text-align:center; color:#475569; }
        .actions a, .actions form { display:inline-block; margin-right:6px; }
        .small-quiet { font-size:13px; color:#64748b; }
    </style>
</head>
<body>

<div class="sessions-container">
    <h1 style="text-align:center">All Attendance Sessions</h1>

    <?php if (!$result): ?>
        <div class="session-card">
            <div class="empty-note">Unable to fetch sessions. Please check the database connection.</div>
        </div>
    <?php else: ?>
        <?php if ($result->num_rows === 0): ?>
            <div class="session-card">
                <div class="empty-note">No sessions found. You can <a class="add-btn" href="create_session.php">start a new session</a>.</div>
            </div>
        <?php else: ?>
            <div class="session-card">
                <table class="sessions-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Course</th>
                            <th>Group</th>
                            <th>Date</th>
                            <th>Opened By</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td class="small-quiet"><?= htmlspecialchars($row['course_id'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['group_id'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['date'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['opened_by'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['status'] ?? '') ?></td>
                            <td class="actions">
                                <a class="add-btn" href="view_attendance.php?session_id=<?= urlencode($row['id']) ?>">View</a>
                                <?php if (($row['status'] ?? '') === 'open'): ?>
                                    <form method="POST" action="close_session.php" onsubmit="return confirm('Close this session?');" style="display:inline;margin:0;padding:0;">
                                        <input type="hidden" name="session_id" value="<?= htmlspecialchars($row['id']) ?>">
                                        <button type="submit" class="btn-close">Close</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div style="text-align:center;margin-top:18px;"><a class="add-btn" href="index.php">⬅ Back</a></div>
</div>

</body>
</html>
