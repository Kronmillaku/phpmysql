
<?php
require_once __DIR__ . "/../config/bootstrap.php";
require_login();

$search = trim($_GET["search"] ?? "");

if ($search !== "") {

    $like = "%$search%";

    $stmt = $pdo->prepare(
        "SELECT * FROM students
        WHERE first_name LIKE ?
        OR last_name LIKE ?
        OR email LIKE ?
        OR course LIKE ?
        ORDER BY id DESC"
    );

    $stmt->execute([$like, $like, $like, $like]);

    $students = $stmt->fetchAll();

} else {

    $students = $pdo->query(
        "SELECT * FROM students ORDER BY id DESC"
    )->fetchAll();

}

$page_title = "Students";

require __DIR__ . "/../includes/header.php";
require __DIR__ . "/../includes/sidebar.php";
?>

<main class="main">

    <div class="topbar">

        <div>
            <h1>Students</h1>
            <p class="subtitle">Manage student records.</p>
        </div>

        <a href="add.php" class="btn btn-primary">
            + Add Student
        </a>

    </div>

    <?php if (isset($_GET["saved"])): ?>
        <div class="alert alert-success">
            Student saved successfully!
        </div>
    <?php endif; ?>

    <?php if (isset($_GET["deleted"])): ?>
        <div class="alert alert-success">
            Student deleted successfully!
        </div>
    <?php endif; ?>

    <div class="card-clean">

        <form method="GET" class="mb-3 d-flex gap-2">

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Search students..."
                   value="<?= e($search) ?>">

            <button class="btn btn-primary">
                Search
            </button>

        </form>

        <div class="table-responsive">

            <table class="table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Course</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($students as $student): ?>

                    <tr>

                        <td><?= (int)$student["id"] ?></td>

                       <td colspan="2">
    <a href="profile.php?id=<?= (int)$student['id'] ?>"
       class="student-link">
        <?= e($student["first_name"] . " " . $student["last_name"]) ?>
    </a>
</td>

                        <td><?= e($student["email"]) ?></td>

                        <td><?= e($student["phone"] ?? "") ?></td>

                        <td><?= e($student["course"] ?? "") ?></td>

                        <td>

                            <a class="btn btn-sm btn-outline-primary"
                               href="edit.php?id=<?= (int)$student["id"] ?>">
                                Edit
                            </a>

                            <form method="POST"
                                  action="delete.php"
                                  class="d-inline">

                                <input type="hidden"
                                       name="csrf_token"
                                       value="<?= e(csrf_token()) ?>">

                                <input type="hidden"
                                       name="id"
                                       value="<?= (int)$student["id"] ?>">

                                <button class="btn btn-sm btn-outline-danger"
                                        data-confirm="Are you sure you want to delete this student?">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

            <?php if (!$students): ?>
                <div class="empty-state">
                    No students found.
                </div>
            <?php endif; ?>

        </div>

    </div>

</main>

<?php require __DIR__ . "/../includes/footer.php"; ?>

