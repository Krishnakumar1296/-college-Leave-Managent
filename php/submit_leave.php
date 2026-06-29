
<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['student_id'])){
    header("Location: ../index.html");
    exit();
}

$student_id = intval($_SESSION['student_id']);
$faculty_id = intval($_POST['faculty_id'] ?? 0);

$from_date = $_POST['from_date'] ?? '';
$to_date = $_POST['to_date'] ?? '';
$reason = trim($_POST['reason'] ?? '');

function leave_result_page($title, $message, $primaryHref, $primaryText, $secondaryHref = '../dashboard.php', $secondaryText = 'Dashboard')
{
    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='utf-8'>
        <meta name='viewport' content='width=device-width,initial-scale=1'>
        <title>" . htmlspecialchars($title) . "</title>
        <link rel='stylesheet' href='../css/styles.css'>
    </head>
    <body class='student-login-page'>
        <main class='login-shell'>
            <section class='login-card result-card'>
                <h1>" . htmlspecialchars($title) . "</h1>
                <p class='result-message'>" . htmlspecialchars($message) . "</p>

                <div class='dashboard-actions'>
                    <a class='profile-action-button' href='" . htmlspecialchars($primaryHref) . "'>
                        " . htmlspecialchars($primaryText) . "
                    </a>

                    <a class='profile-action-button secondary' href='" . htmlspecialchars($secondaryHref) . "'>
                        " . htmlspecialchars($secondaryText) . "
                    </a>
                </div>
            </section>
        </main>
    </body>
    </html>";
}

if (
    $from_date === '' ||
    $to_date === '' ||
    $reason === '' ||
    $faculty_id <= 0
) {
    leave_result_page(
        'Submission Error',
        'Please fill all fields and select a faculty.',
        'apply_leave.php',
        'Back'
    );
    exit();
}

$stmt = $conn->prepare("
    INSERT INTO leave_applications
    (
        student_id,
        faculty_id,
        from_date,
        to_date,
        reason,
        status
    )
    VALUES
    (
        ?, ?, ?, ?, ?, 'Pending'
    )
");

$stmt->bind_param(
    "iisss",
    $student_id,
    $faculty_id,
    $from_date,
    $to_date,
    $reason
);

if($stmt->execute())
{
    leave_result_page(
        'Leave Applied',
        'Your leave request has been sent to the selected faculty.',
        '../leave_history.php',
        'View Leave History'
    );
}
else
{
    leave_result_page(
        'Submission Error',
        $conn->error,
        'apply_leave.php',
        'Back'
    );
}

$stmt->close();
$conn->close();
?>
