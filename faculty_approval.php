<?php
session_start();

if(!isset($_SESSION['student_id'])){
    header("Location: index.html");
    exit();
}

include 'php/db_connect.php';

$student_id = intval($_SESSION['student_id']);
$student_name = $_SESSION['student_name'] ?? 'Student';
$student_code = 'STU' . str_pad((string)$student_id, 3, '0', STR_PAD_LEFT);
$initials = strtoupper(substr(trim($student_name), 0, 1) ?: 'S');
$rows = [];

if ($stmt = $conn->prepare("SELECT id, from_date, to_date, reason, status FROM leave_applications WHERE student_id = ? ORDER BY id DESC")) {
    $stmt->bind_param('i', $student_id);
    $stmt->execute();
    $res = $stmt->get_result();
    while($row = $res->fetch_assoc()) {
        $rows[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Faculty Approval</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="profile-dashboard-page">
<header class="dashboard-topbar">
    <a class="dashboard-brand" href="dashboard.php" aria-label="Student dashboard home">
        <span class="brand-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24">
                <rect x="4" y="5" width="14" height="15" rx="2" fill="none" stroke="currentColor" stroke-width="2"/>
                <path d="M8 3v4M15 3v4M4 10h14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                <circle cx="17" cy="17" r="4" fill="#0b5ee8"/>
                <path d="M15.5 17l1 1 2-2.5" fill="none" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </span>
        <span>Student<br>Dashboard</span>
    </a>

    <div class="dashboard-user">
        <div class="avatar avatar-small"><?php echo htmlspecialchars($initials); ?></div>
        <div>
            <strong><?php echo htmlspecialchars($student_name); ?></strong>
            <span><?php echo htmlspecialchars($student_code); ?></span>
        </div>
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
</header>

<div class="dashboard-layout">
    <aside class="dashboard-sidebar">
        <nav aria-label="Dashboard navigation">
            <a href="dashboard.php">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 12a4 4 0 100-8 4 4 0 000 8z" fill="none" stroke="currentColor" stroke-width="2"/>
                    <path d="M4 21a8 8 0 0116 0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                Dashboard
            </a>
            <a href="php/apply_leave.php">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6 3h9l3 3v15H6z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M14 3v4h4M9 15l2 2 4-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Apply Leave
            </a>
            <a class="active" href="faculty_approval.php">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 13l4 4L19 7" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Faculty Approval
            </a>
            <a href="leave_history.php">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 20V9M12 20V4M19 20v-7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <path d="M3 20h18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                Leave History
            </a>
        </nav>

        <a class="dashboard-logout" href="php/logout.php">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M10 17l5-5-5-5M15 12H3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M13 4h5a3 3 0 013 3v10a3 3 0 01-3 3h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            Logout
        </a>
    </aside>

    <main class="dashboard-main">
        <section class="profile-panel history-panel">
            <div class="section-heading history-heading">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 13l4 4L19 7" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <div>
                    <h1>Faculty Approval</h1>
                    <span aria-hidden="true"></span>
                </div>
                <a class="profile-action-button history-new-button" href="leave_history.php">
                    Leave History
                </a>
            </div>

            <?php if(empty($rows)): ?>
                <p class="notice history-empty">No leave applications sent for approval yet.</p>
            <?php else: ?>
                <div class="history-table-wrap">
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>Application No</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Reason</th>
                                <th>Approval Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach($rows as $row):
                            $status = strtolower(trim($row['status'] ?: 'pending'));
                            $appno = 'LV'.date('Y').'/'.str_pad((string)$row['id'],3,'0',STR_PAD_LEFT);
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($appno); ?></td>
                                <td><?php echo htmlspecialchars($row['from_date']); ?></td>
                                <td><?php echo htmlspecialchars($row['to_date']); ?></td>
                                <td><?php echo htmlspecialchars($row['reason']); ?></td>
                                <td>
                                    <?php if($status === 'approved') echo '<span class="badge approved">Approved</span>';
                                    elseif($status === 'rejected') echo '<span class="badge rejected">Rejected</span>';
                                    elseif($status === 'withdrawn') echo '<span class="badge withdrawn">Withdrawn</span>';
                                    else echo '<span class="badge pending">Pending Faculty Approval</span>'; ?>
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
</body>
</html>
