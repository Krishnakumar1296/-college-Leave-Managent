<?php
session_start();

if(!isset($_SESSION['student_id'])){
    header("Location: index.html");
    exit();
}

include 'php/db_connect.php';

$student_id = intval($_SESSION['student_id']);
$student = [
    'id' => $student_id,
    'name' => $_SESSION['student_name'] ?? 'Student',
    'email' => 'Not available',
    'department' => 'Not available'
];

$notification_count = 0;

if ($stmt = $conn->prepare('SELECT COUNT(*) AS total FROM notifications WHERE student_id = ? AND (is_read IS NULL OR is_read = 0)')) {
    $stmt->bind_param('i', $student_id);
    $stmt->execute();
    $count_result = $stmt->get_result();
    if ($count_row = $count_result->fetch_assoc()) {
        $notification_count = intval($count_row['total']);
    }
}

if ($stmt = $conn->prepare('SELECT id, name, email, department FROM students WHERE id = ?')) {
    $stmt->bind_param('i', $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $student = array_merge($student, $row);
    }
}

$summary = [
    'total' => 0,
    'pending' => 0,
    'approved' => 0,
    'rejected' => 0
];

if ($stmt = $conn->prepare('SELECT LOWER(status) AS status, COUNT(*) AS total FROM leave_applications WHERE student_id = ? GROUP BY LOWER(status)')) {
    $stmt->bind_param('i', $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $status = trim($row['status'] ?: 'pending');
        $count = intval($row['total']);
        $summary['total'] += $count;

        if (isset($summary[$status])) {
            $summary[$status] = $count;
        }
    }
}

$name = htmlspecialchars($student['name']);
$email = htmlspecialchars($student['email']);
$department = htmlspecialchars($student['department']);
$studentCode = 'STU' . str_pad((string)$student_id, 3, '0', STR_PAD_LEFT);
$initials = strtoupper(substr(trim($student['name']), 0, 1) ?: 'S');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Dashboard</title>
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
            <strong><?php echo $name; ?></strong>
            <span><?php echo htmlspecialchars($studentCode); ?></span>
        </div>
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
</header>

<div class="dashboard-layout">
    <aside class="dashboard-sidebar">
        <nav aria-label="Dashboard navigation">
            <a class="active" href="dashboard.php">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 12a4 4 0 100-8 4 4 0 000 8z" fill="none" stroke="currentColor" stroke-width="2"/>
                    <path d="M4 21a8 8 0 0116 0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                My Profile
            </a>
            <a href="php/apply_leave.php">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6 3h9l3 3v15H6z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M14 3v4h4M9 15l2 2 4-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Apply Leave
            </a>
            <a href="leave_history.php">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 20V9M12 20V4M19 20v-7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <path d="M3 20h18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                Leave Summary
            </a>
            <a href="php/view_notifications.php">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 22a2.5 2.5 0 002.4-1.8H9.6A2.5 2.5 0 0012 22z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M18 16H6c1-1 2-2.7 2-6a4 4 0 118 0c0 3.3 1 5 2 6z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Notifications (<?php echo $notification_count; ?>)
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
        <section class="profile-panel">
            <div class="section-heading">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 12a4 4 0 100-8 4 4 0 000 8z" fill="none" stroke="currentColor" stroke-width="2"/>
                    <path d="M4 21a8 8 0 0116 0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <div>
                    <h1>Student Profile</h1>
                    <span aria-hidden="true"></span>
                </div>
            </div>

            <div class="profile-hero">
                <div class="avatar avatar-large"><?php echo htmlspecialchars($initials); ?></div>
                <div class="profile-summary">
                    <div class="profile-name-row">
                        <h2><?php echo $name; ?></h2>
                        <span><?php echo $department; ?> Student</span>
                    </div>
                    <p>
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="4" y="5" width="14" height="15" rx="2" fill="none" stroke="currentColor" stroke-width="2"/>
                            <path d="M8 3v4M15 3v4M4 10h14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        Student ID: <?php echo htmlspecialchars($studentCode); ?>
                    </p>
                    <p>
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M4 20V8l8-4 8 4v12" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                            <path d="M9 20v-6h6v6M3 20h18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <?php echo $department; ?> Department
                    </p>
                </div>
            </div>

            <div class="profile-divider"></div>

            <div class="profile-info-grid">
                <article class="profile-info-card">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 6h16v12H4z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                        <path d="M4 7l8 6 8-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                    </svg>
                    <div>
                        <h3>Email</h3>
                        <p><?php echo $email; ?></p>
                    </div>
                </article>
                <article class="profile-info-card">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 20V8l8-4 8 4v12" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                        <path d="M9 20v-6h6v6M3 20h18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <div>
                        <h3>Department</h3>
                        <p><?php echo $department; ?></p>
                    </div>
                </article>
                <article class="profile-info-card">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 20V9M12 20V4M19 20v-7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M3 20h18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <div>
                        <h3>Total Leaves</h3>
                        <p><?php echo intval($summary['total']); ?></p>
                    </div>
                </article>
                <article class="profile-info-card">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 8v5l3 2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"/>
                    </svg>
                    <div>
                        <h3>Pending Leaves</h3>
                        <p><?php echo intval($summary['pending']); ?></p>
                    </div>
                </article>
                <article class="profile-info-card">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 13l4 4L19 7" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <div>
                        <h3>Approved Leaves</h3>
                        <p><?php echo intval($summary['approved']); ?></p>
                    </div>
                </article>
            </div>

            <div class="dashboard-actions">
                <a class="profile-action-button" href="php/apply_leave.php">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
                    </svg>
                    Apply Leave
                </a>
                <a class="profile-action-button secondary" href="leave_history.php">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M7 4h10v16H7z" fill="none" stroke="currentColor" stroke-width="2"/>
                        <path d="M10 8h4M10 12h4M10 16h2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    View History
                </a>
            </div>
        </section>
    </main>
</div>
</body>
</html>
