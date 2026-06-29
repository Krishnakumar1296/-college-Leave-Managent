
<?php
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    echo $_POST['faculty_id'];
    exit();
}
session_start();

if(!isset($_SESSION['student_id']))
{
    header("Location: ../index.html");
    exit();
}

$student_id = intval($_SESSION['student_id']);
$student_name = $_SESSION['student_name'] ?? 'Student';
$student_code = 'STU' . str_pad((string)$student_id, 3, '0', STR_PAD_LEFT);
$initials = strtoupper(substr(trim($student_name), 0, 1) ?: 'S');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Apply Leave</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body class="profile-dashboard-page">

<header class="dashboard-topbar">
    <a class="dashboard-brand" href="../dashboard.php">
        <span>Student Dashboard</span>
    </a>

    <div class="dashboard-user">
        <div class="avatar avatar-small"><?php echo htmlspecialchars($initials); ?></div>
        <div>
            <strong><?php echo htmlspecialchars($student_name); ?></strong>
            <span><?php echo htmlspecialchars($student_code); ?></span>
        </div>
    </div>
</header>

<div class="dashboard-layout">

    <aside class="dashboard-sidebar">
        <nav>
            <a href="../dashboard.php">My Profile</a>
            <a class="active" href="apply_leave.php">Apply Leave</a>
            <a href="../leave_history.php">Leave History</a>
        </nav>

        <a class="dashboard-logout" href="logout.php">
            Logout
        </a>
    </aside>

    <main class="dashboard-main">

        <section class="profile-panel leave-form-panel">

            <h1>Apply Leave</h1>

            <form action="submit_leave.php" method="POST">

                <input type="hidden"
                       name="student_id"
                       value="<?php echo $student_id; ?>">

                <div class="form-row">
                    <label>Department</label>
                    <select id="department" name="department" required>
                        <option value="">-- Select Department --</option>
                        <option value="CSE">CSE</option>
                        <option value="ECE">ECE</option>
                        <option value="EEE">EEE</option>
                    </select>
                </div>

                <div class="form-row">
                    <label>Select Faculty</label>
                    <select id="faculty" name="faculty_id" required>
                        <option value="">-- Select Faculty --</option>
                    </select>
                </div>

                <div class="form-row">
                    <label>From Date</label>
                    <input type="date"
                           name="from_date"
                           required>
                </div>

                <div class="form-row">
                    <label>To Date</label>
                    <input type="date"
                           name="to_date"
                           required>
                </div>

                <div class="form-row">
                    <label>Reason</label>
                    <textarea
                        name="reason"
                        placeholder="Enter your leave reason"
                        required></textarea>
                </div>

                <div class="dashboard-actions">
                    <button class="profile-action-button"
                            type="submit">
                        Submit Leave
                    </button>

                    <a class="profile-action-button secondary"
                       href="../dashboard.php">
                        Back
                    </a>
                </div>

            </form>

        </section>

    </main>

</div>

<script>
document.getElementById("department").addEventListener("change", function() {
    let dept = this.value;
    let faculty = document.getElementById("faculty");

    faculty.innerHTML = '<option value="">-- Select Faculty --</option>';

    if(dept === "CSE"){
        faculty.innerHTML += '<option value="2">Priya Madam</option>';
        faculty.innerHTML += '<option value="3">Kumar Sir</option>';
    }
    else if(dept === "ECE"){
        faculty.innerHTML += '<option value="4">Raj Sir</option>';
    }
    else if(dept === "EEE"){
        faculty.innerHTML += '<option value="5">Devi Madam</option>';
    }
});
</script>

</body>
</html>
