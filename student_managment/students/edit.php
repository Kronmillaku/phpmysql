
<?php
require_once __DIR__ . "/../config/bootstrap.php";
require_login();

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: view.php");
    exit;
}

$stmt = $pdo->prepare(
    "SELECT * FROM students WHERE id = ?"
);

$stmt->execute([$id]);

$student = $stmt->fetch();

if (!$student) {
    die("Student not found!");
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();

    $first = trim($_POST["first_name"] ?? "");
    $last = trim($_POST["last_name"] ?? "");
    $email = strtolower(trim($_POST["email"] ?? ""));
    $phone = trim($_POST["phone"] ?? "");
    $course = trim($_POST["course"] ?? "");

    if ($first === "" || $last === "") {
        $errors[] = "Name is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email.";
    }

    if (!$errors) {

        try {

            $update = $pdo->prepare(
                "UPDATE students SET
                first_name = ?,
                last_name = ?,
                email = ?,
                phone = ?,
                course = ?
                WHERE id = ?"
            );

            $update->execute([
                $first,
                $last,
                $email,
                $phone ?: null,
                $course ?: null,
                $id
            ]);

            header("Location: view.php?saved=1");
            exit;

        } catch (PDOException $e) {

            $errors[] = "Email is already used by another student.";

        }
    }

    $student["first_name"] = $first;
    $student["last_name"] = $last;
    $student["email"] = $email;
    $student["phone"] = $phone;
    $student["course"] = $course;
}

$page_title = "Edit Student";

require __DIR__ . "/../includes/header.php";
require __DIR__ . "/../includes/sidebar.php";
?>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Edit Student</h1>
            <p class="subtitle">Update student information.</p>
        </div>
    </div>

    <div class="card-clean">

        <?php foreach ($errors as $error): ?>

            <div class="alert alert-danger">
                <?= e($error) ?>
            </div>

        <?php endforeach; ?>

        <form method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name"
                           class="form-control"
                           value="<?= e($student["first_name"]) ?>"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name"
                           class="form-control"
                           value="<?= e($student["last_name"]) ?>"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                           class="form-control"
                           value="<?= e($student["email"]) ?>"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone"
                           class="form-control"
                           value="<?= e($student["phone"] ?? "") ?>">
                </div>

                <div class="col-md-12">
                    <label class="form-label">Course</label>
                    <input type="text" name="course"
                           class="form-control"
                           value="<?= e($student["course"] ?? "") ?>">
                </div>

            </div>

            <button class="btn btn-primary mt-4">
                Update Student
            </button>

        </form>

    </div>

</main>

<?php require __DIR__ . "/../includes/footer.php"; ?>
