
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

    $subject = trim($_POST['subject'] ?? '');
    $grade = (int)($_POST['grade'] ?? 0);
    $date = $_POST['grade_date'] ?? '';

    if ($subject === '' || $grade < 1 || $grade > 5 || $date === '') {
        $error = "Please complete all fields correctly!";
    } else {

        $stmt = $pdo->prepare("
            INSERT INTO grades (student_id, subject, grade, grade_date)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([$id, $subject, $grade, $date]);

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
<title>Add Grade - StudentHub</title>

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

<h3>📚 Add Grade</h3>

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
<label class="form-label">Subject</label>
<input type="text" name="subject" class="form-control"
placeholder="Mathematics" required>
</div>

<div class="mb-3">
<label class="form-label">Grade</label>
<select name="grade" class="form-select" required>
<option value="">Choose grade</option>
<?php for ($i = 1; $i <= 5; $i++): ?>
<option value="<?= $i ?>"><?= $i ?></option>
<?php endfor; ?>
</select>
</div>

<div class="mb-3">
<label class="form-label">Date</label>
<input type="date" name="grade_date"
class="form-control" value="<?= date('Y-m-d') ?>" required>
</div>

<button type="submit" class="btn btn-primary w-100">
Save Grade
</button>

<a href="profile.php?id=<?= $id ?>" class="btn btn-light w-100 mt-2">
Cancel
</a>

</form>
</div>
</div>

</body>
</html>
