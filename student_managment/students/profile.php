
<?php
require_once '../config/db.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    die("Nxënësi nuk u gjet!");
}

// Merr nxënësin
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Nxënësi nuk ekziston!");
}

// Statistikat e notave
$stmt = $pdo->prepare("
    SELECT COUNT(*) AS total_grades,
           COALESCE(AVG(grade), 0) AS average_grade
    FROM grades WHERE student_id = ?
");
$stmt->execute([$id]);
$gradeStats = $stmt->fetch(PDO::FETCH_ASSOC);

// Statistikat e vijueshmerise
$stmt = $pdo->prepare("
    SELECT
        COUNT(*) AS total_days,
        SUM(status = 'Absent') AS absences,
        SUM(status = 'Present') AS present,
        SUM(status = 'Late') AS late
    FROM attendance
    WHERE student_id = ?
");
$stmt->execute([$id]);
$attendanceStats = $stmt->fetch(PDO::FETCH_ASSOC);

$absences = (int)($attendanceStats['absences'] ?? 0);
$present = (int)($attendanceStats['present'] ?? 0);
$late = (int)($attendanceStats['late'] ?? 0);
$totalDays = (int)$attendanceStats['total_days'];

$attendancePercent = $totalDays > 0
    ? round(($present + $late) / $totalDays * 100)
    : 0;

// Lista e notave
$stmt = $pdo->prepare("
    SELECT * FROM grades
    WHERE student_id = ?
    ORDER BY grade_date DESC
");
$stmt->execute([$id]);
$grades = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Lista e vijueshmerise
$stmt = $pdo->prepare("
    SELECT * FROM attendance
    WHERE student_id = ?
    ORDER BY attendance_date DESC
");
$stmt->execute([$id]);
$attendance = $stmt->fetchAll(PDO::FETCH_ASSOC);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Profile - StudentHub</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f1f5f9;
    font-family: Arial, sans-serif;
    color: #1e293b;
}
.container {
    max-width: 1100px;
    margin-top: 35px;
    margin-bottom: 40px;
}
.profile-card, .stat-card {
    background: white;
    padding: 24px;
    border-radius: 15px;
    margin-bottom: 22px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.05);
}
.stat-card {
    height: 100%;
}
.stat-card h2 {
    font-size: 30px;
    font-weight: bold;
    color: #2563eb;
}
.stat-card p {
    color: #64748b;
}
.section-title {
    font-weight: bold;
    margin-bottom: 18px;
}
.table {
    vertical-align: middle;
}
</style>
</head>

<body>

<div class="container">

<a href="view.php" class="text-decoration-none">← Back to Students</a>

<div class="profile-card mt-4">
    <h2><?= e($student['first_name'] . ' ' . $student['last_name']) ?></h2>
    <p class="text-muted">Student Profile</p>
    <hr>

    <div class="row g-3">
        <div class="col-md-4">
            <strong>Email:</strong><br>
            <?= e($student['email'] ?? '') ?>
        </div>
        <div class="col-md-4">
            <strong>Phone:</strong><br>
            <?= e($student['phone'] ?? '') ?>
        </div>
        <div class="col-md-4">
            <strong>Course:</strong><br>
            <?= e($student['course'] ?? '') ?>
        </div>
    </div>
</div>

<h4 class="section-title">Student Statistics</h4>

<div class="row g-3 mb-4">

    <div class="col-md-3 col-6">
        <div class="stat-card">
            <p>Average Grade</p>
            <h2><?= number_format((float)$gradeStats['average_grade'], 2) ?></h2>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="stat-card">
            <p>Total Grades</p>
            <h2><?= (int)$gradeStats['total_grades'] ?></h2>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="stat-card">
            <p>Absences</p>
            <h2><?= $absences ?></h2>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="stat-card">
            <p>Attendance</p>
            <h2><?= $attendancePercent ?>%</h2>
        </div>
    </div>

</div>

<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="add_grade.php?id=<?= $id ?>" class="btn btn-primary">
        + Add Grade
    </a>

    <a href="add_attendance.php?id=<?= $id ?>" class="btn btn-success">
        + Add Attendance
    </a>
</div>

<div class="profile-card">
    <h4 class="section-title">📚 Grades</h4>

    <div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Subject</th>
                <th>Grade</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($grades): ?>
            <?php foreach ($grades as $grade): ?>
            <tr>
                <td><?= e($grade['subject']) ?></td>
                <td><?= (int)$grade['grade'] ?></td>
                <td><?= e($grade['grade_date']) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="3" class="text-center">No grades yet.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>

<div class="profile-card">
    <h4 class="section-title">📅 Attendance</h4>

    <p>
        Present: <?= $present ?> |
        Late: <?= $late ?> |
        Absent: <?= $absences ?>
    </p>

    <div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($attendance): ?>
            <?php foreach ($attendance as $day): ?>
            <tr>
                <td><?= e($day['attendance_date']) ?></td>
                <td>
                    <?php if ($day['status'] === 'Absent'): ?>
                        <span class="badge bg-danger">Absent</span>
                    <?php elseif ($day['status'] === 'Present'): ?>
                        <span class="badge bg-success">Present</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark">Late</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="2" class="text-center">No attendance records yet.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>

</div>
</body>
</html>
