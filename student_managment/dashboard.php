
<?php

require_once __DIR__ . "/config/bootstrap.php";

require_login();

$totalStudents = $pdo->query(
    "SELECT COUNT(*) FROM students"
)->fetchColumn();

$totalUsers = $pdo->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();

$recent = $pdo->query(
    "SELECT * FROM students ORDER BY id DESC LIMIT 5"
)->fetchAll();

$page_title = "Dashboard";

require __DIR__ . "/includes/header.php";
require __DIR__ . "/includes/sidebar.php";

?>

<main class="main">

    <div class="topbar">

        <div>
            <div class="eyebrow">OVERVIEW</div>

            <h1>Dashboard</h1>

            <p class="subtitle">
                Welcome back,
                <?= e($_SESSION["first_name"]) ?>!
            </p>
        </div>

        <a href="students/add.php"
           class="btn btn-primary">
            + Add Student
        </a>

    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-6">

            <div class="card-clean">

                <div class="stat-label">
                    Total Students
                </div>

                <div class="stat-number">
                    <?= $totalStudents ?>
                </div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card-clean">

                <div class="stat-label">
                    Registered Users
                </div>

                <div class="stat-number">
                    <?= $totalUsers ?>
                </div>

            </div>

        </div>

    </div>

    <div class="card-clean">

        <h5 class="fw-bold">Recent Students</h5>

        <div class="table-responsive">

            <table class="table">

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Phone</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($recent as $student): ?>

                    <tr>

                        <td>
                            <?= e($student["first_name"]) ?>
                            <?= e($student["last_name"]) ?>
                        </td>

                        <td>
                            <?= e($student["email"]) ?>
                        </td>

                        <td>
                            <?= e($student["course"] ?? "") ?>
                        </td>

                        <td>
                            <?= e($student["phone"] ?? "") ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</main>

<?php require __DIR__ . "/includes/footer.php"; ?>
