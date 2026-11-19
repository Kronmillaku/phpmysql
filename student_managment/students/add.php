
<?php
require_once __DIR__ . "/../config/bootstrap.php";
require_login();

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

            $stmt = $pdo->prepare(
                "INSERT INTO students
                (first_name,last_name,email,phone,course)
                VALUES (?,?,?,?,?)"
            );

            $stmt->execute([
                $first,
                $last,
                $email,
                $phone ?: null,
                $course ?: null
            ]);

            header("Location: view.php?saved=1");
            exit;

        } catch (PDOException $e) {

            $errors[] = "Student email already exists.";

        }
    }
}

$page_title = "Add Student";

require __DIR__ . "/../includes/header.php";
require __DIR__ . "/../includes/sidebar.php";
?>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Add Student</h1>
            <p class="subtitle">Enter student information.</p>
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
                           class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name"
                           class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                           class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone"
                           class="form-control">
                </div>

                <div class="col-md-12">
                    <label class="form-label">Course</label>
                    <input type="text" name="course"
                           class="form-control">
                </div>

            </div>

            <button class="btn btn-primary mt-4">
                Save Student
            </button>

        </form>

    </div>

</main>

<?php require __DIR__ . "/../includes/footer.php"; ?>
