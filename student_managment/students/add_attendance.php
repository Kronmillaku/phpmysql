
<?php
require_once '../config/db.php';

$id = (int)($_GET['id'] ?? $_POST['student_id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student not found!");
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $date = $_POST['attendance_date'] ?? '';
    $status = $_POST['status'] ?? '';

    if (
        $date === '' ||
        !in_array($status, ['Present', 'Absent', 'Late'], true)
    ) {
        $error = "Please complete all fields!";
    } else {

        $stmt = $pdo->prepare("
            INSERT INTO attendance
            (student_id, attendance_date, status)
            VALUES (?, ?, ?)
        ");

        $stmt->execute([$id, $date, $status]);

        header("Location: profile.php?id=" . $id);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Add Attendance - StudentHub</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f1f5f9;
}
.card {
    max-width: 550px;
    margin: 60px auto;
    border: none;
    border-radius: 16px;
}
.btn-primary {
    background: #2563eb;
}
</style>
</head>

<body>

<div class="container">
<div class="card shadow p-4">

<h3>📅 Add Attendance</h3>

<p class="text-muted">
Student: <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?>
</p>

<?php if ($error): ?>
<div class="alert alert-danger">
<?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>

<form method="POST">

<input type="hidden" name="student_id" value="<?= $id ?>">

<div class="mb-3">
<label class="form-label">Date</label>
<input type="date" name="attendance_date"
class="form-control" value="<?= date('Y-m-d') ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Status</label>

<select name="status" class="form-select" required>
<option value="">Choose status</option>
<option value="Present">Present</option>
<option value="Absent">Absent</option>
<option value="Late">Late</option>
</select>
</div>

<button type="submit" class="btn btn-primary w-100">
Save Attendance
</button>

<a href="profile.php?id=<?= $id ?>" class="btn btn-light w-100 mt-2">
Cancel
</a>

</form>
</div>
</div>

</body>
</html>
