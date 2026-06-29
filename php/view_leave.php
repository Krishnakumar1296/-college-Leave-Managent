<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['student_id'])){
    header('Location: ../index.html');
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id <= 0){
    header('Location: ../leave_history.php');
    exit();
}

$student_id = intval($_SESSION['student_id']);
$student_name = $_SESSION['student_name'] ?? 'Student';
$student_code = 'STU' . str_pad((string)$student_id, 3, '0', STR_PAD_LEFT);
$initials = strtoupper(substr(trim($student_name), 0, 1) ?: 'S');

$stmt = $conn->prepare('SELECT id, student_id, from_date, to_date, reason, status FROM leave_applications WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if(!$row = $res->fetch_assoc()){
    header('Location: ../leave_history.php');
    exit();
}

if(intval($row['student_id']) !== $student_id){
    header('Location: ../leave_history.php');
    exit();
}

$status = strtolower(trim($row['status'] ?: 'pending'));
$appno = 'LV'.date('Y').'/'.str_pad((string)$row['id'],3,'0',STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Application Details</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body class="profile-dashboard-page">
<header class="dashboard-topbar">
    <a class="dashboard-brand" href="../dashboard.php" aria-label="Student dashboard home">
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
            <a href="../dashboard.php">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 12a4 4 0 100-8 4 4 0 000 8z" fill="none" stroke="currentColor" stroke-width="2"/>
                    <path d="M4 21a8 8 0 0116 0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                My Profile
            </a>
            <a href="apply_leave.php">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6 3h9l3 3v15H6z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M14 3v4h4M9 15l2 2 4-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Apply Leave
            </a>
            <a class="active" href="../leave_history.php">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 20V9M12 20V4M19 20v-7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <path d="M3 20h18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                Leave Summary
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
        <section class="profile-panel detail-panel">
            <div class="section-heading history-heading">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M7 4h10v16H7z" fill="none" stroke="currentColor" stroke-width="2"/>
                    <path d="M10 8h4M10 12h4M10 16h2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <div>
                    <h1>Application Details</h1>
                    <span aria-hidden="true"></span>
                </div>
                <a class="profile-action-button secondary history-new-button" href="../leave_history.php">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M15 18l-6-6 6-6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Back
                </a>
            </div>

            <div class="detail-status-row">
                <div>
                    <span>Application No</span>
                    <strong><?php echo htmlspecialchars($appno); ?></strong>
                </div>
                <?php if($status === 'approved') echo '<span class="badge approved">Approved</span>';
                elseif($status === 'rejected') echo '<span class="badge rejected">Rejected</span>';
                elseif($status === 'withdrawn') echo '<span class="badge withdrawn">Withdrawn</span>';
                else echo '<span class="badge pending">Pending</span>'; ?>
            </div>

            <div class="detail-grid">
                <article class="profile-info-card">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="4" y="5" width="16" height="15" rx="2" fill="none" stroke="currentColor" stroke-width="2"/>
                        <path d="M8 3v4M16 3v4M4 10h16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <div>
                        <h3>From Date</h3>
                        <p><?php echo htmlspecialchars($row['from_date']); ?></p>
                    </div>
                </article>
                <article class="profile-info-card">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="4" y="5" width="16" height="15" rx="2" fill="none" stroke="currentColor" stroke-width="2"/>
                        <path d="M8 3v4M16 3v4M4 10h16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <div>
                        <h3>To Date</h3>
                        <p><?php echo htmlspecialchars($row['to_date']); ?></p>
                    </div>
                </article>
            </div>

            <article class="detail-reason-card">
                <h3>Reason</h3>
                <p><?php echo nl2br(htmlspecialchars($row['reason'])); ?></p>
            </article>

            <div class="dashboard-actions">
                <?php if($status === 'pending'): ?>
                    <form class="withdraw-form" method="POST" action="withdraw.php">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars((string)$row['id']); ?>">
                        <button class="profile-action-button danger" type="submit">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M6 6l12 12M18 6L6 18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
                            </svg>
                            Withdraw
                        </button>
                    </form>
                <?php endif; ?>
                <a class="profile-action-button secondary" href="../leave_history.php">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M15 18l-6-6 6-6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Leave Summary
                </a>
            </div>
        </section>
    </main>
</div>
<script>
document.addEventListener('DOMContentLoaded', function(){
    const form = document.querySelector('form.withdraw-form');
    if(form){
        form.addEventListener('submit', function(event){
            if(!confirm('Are you sure you want to withdraw this leave application?')){
                event.preventDefault();
            }
        });
    }
});
</script>
</body>
</html>
