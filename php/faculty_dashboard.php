<?php
session_start();

if (!isset($_SESSION['faculty_id'])) {
    header('Location: ../index.html');
    exit();
}

include 'db_connect.php';

$faculty_name = $_SESSION['faculty_name'] ?? 'Faculty';
$faculty_id = intval($_SESSION['faculty_id']);
$faculty_code = 'FAC' . str_pad((string)$faculty_id, 3, '0', STR_PAD_LEFT);
$initials = strtoupper(substr(trim($faculty_name), 0, 1) ?: 'F');
$rows = [];
$summary = [
    'total' => 0,
    'pending' => 0,
    'approved' => 0,
    'rejected' => 0
];

$sql = "SELECT la.id,
               la.student_id,
               la.faculty_id,
               la.from_date,
               la.to_date,
               la.reason,
               la.status,
               s.name AS student_name
        FROM leave_applications la
        LEFT JOIN students s ON s.id = la.student_id
        WHERE la.faculty_id = ?
        ORDER BY la.id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $faculty_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result) {
    while ($row = $result->fetch_assoc()) {

        $rows[] = $row;

        $status = strtolower(trim($row['status'] ?? 'pending'));

        $summary['total']++;

        if ($status === 'pending') {
            $summary['pending']++;
        } elseif ($status === 'approved') {
            $summary['approved']++;
        } elseif ($status === 'rejected') {
            $summary['rejected']++;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Faculty Dashboard</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body class="profile-dashboard-page">
<header class="dashboard-topbar">
    <a class="dashboard-brand" href="faculty_dashboard.php" aria-label="Faculty dashboard home">
        <span class="brand-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24">
                <rect x="4" y="5" width="14" height="15" rx="2" fill="none" stroke="currentColor" stroke-width="2"/>
                <path d="M8 3v4M15 3v4M4 10h14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                <circle cx="17" cy="17" r="4" fill="#0b5ee8"/>
                <path d="M15.5 17l1 1 2-2.5" fill="none" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </span>
        <span>Faculty<br>Dashboard</span>
    </a>

    <div class="dashboard-user">
        <div class="avatar avatar-small"><?php echo htmlspecialchars($initials); ?></div>
        <div>
            <strong><?php echo htmlspecialchars($faculty_name); ?></strong>
            <span><?php echo htmlspecialchars($faculty_code); ?></span>
        </div>
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
</header>

<div class="dashboard-layout">
    <aside class="dashboard-sidebar">
        <nav aria-label="Faculty navigation">
            <a class="active" href="faculty_dashboard.php">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 20V9M12 20V4M19 20v-7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <path d="M3 20h18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                Leave Requests
            </a>
        </nav>

        <a class="dashboard-logout" href="logout.php">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M10 17l5-5-5-5M15 12H3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M13 4h5a3 3 0 013 3v10a3 3 0 01-3 3h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            Logout
        </a>
    </aside>

    <main class="dashboard-main">
        <section class="profile-panel history-panel faculty-panel">
            <div class="section-heading history-heading">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 20V9M12 20V4M19 20v-7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <path d="M3 20h18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <div>
                    <h1>Leave Requests</h1>
                    <span aria-hidden="true"></span>
                </div>
            </div>

            <div class="summary-card-grid">
                <article>
                    <span>Total</span>
                    <strong><?php echo intval($summary['total']); ?></strong>
                </article>
                <article>
                    <span>Pending</span>
                    <strong><?php echo intval($summary['pending']); ?></strong>
                </article>
                <article>
                    <span>Approved</span>
                    <strong><?php echo intval($summary['approved']); ?></strong>
                </article>
                <article>
                    <span>Rejected</span>
                    <strong><?php echo intval($summary['rejected']); ?></strong>
                </article>
            </div>

            <?php if(empty($rows)): ?>
                <p class="notice history-empty">No leave applications found.</p>
            <?php else: ?>
                <div class="history-table-wrap">
                    <table class="history-table faculty-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Student</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach($rows as $row):
                            $status = strtolower(trim($row['status'] ?: 'pending'));
                            $studentName = $row['student_name'] ?: 'Student #' . $row['student_id'];
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['id']); ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($studentName); ?></strong><br>
                                    <span class="muted-cell">STU<?php echo htmlspecialchars(str_pad((string)$row['student_id'], 3, '0', STR_PAD_LEFT)); ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($row['from_date']); ?></td>
                                <td><?php echo htmlspecialchars($row['to_date']); ?></td>
                                <td><?php echo htmlspecialchars($row['reason']); ?></td>
                                <td>
                                    <?php if($status === 'approved') echo '<span class="badge approved">Approved</span>';
                                    elseif($status === 'rejected') echo '<span class="badge rejected">Rejected</span>';
                                    elseif($status === 'withdrawn') echo '<span class="badge withdrawn">Withdrawn</span>';
                                    else echo '<span class="badge pending">Pending</span>'; ?>
                                </td>
                                <td>
                                    <?php if($status === 'pending'): ?>
                                        <div class="faculty-actions">
                                            <a class="mini-action approve" href="approve_leave.php?id=<?php echo urlencode($row['id']); ?>">Approve</a>
                                            <a class="mini-action reject" href="reject_leave.php?id=<?php echo urlencode($row['id']); ?>">Reject</a>
                                        </div>
                                    <?php else: ?>
                                        <span class="muted-cell">Completed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('a.approve').forEach(function(link){
        link.addEventListener('click', function(event){
            if(!confirm('Are you sure you want to approve this application?')){
                event.preventDefault();
            }
        });
    });
    document.querySelectorAll('a.reject').forEach(function(link){
        link.addEventListener('click', function(event){
            if(!confirm('Are you sure you want to reject this application?')){
                event.preventDefault();
            }
        });
    });
});
</script>
</body>
</html>
