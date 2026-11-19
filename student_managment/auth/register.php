
<?php
require_once __DIR__ . "/../config/bootstrap.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();

    $first = trim($_POST["first_name"] ?? "");
    $last = trim($_POST["last_name"] ?? "");
    $email = strtolower(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";

    if ($first === "" || $last === "") {
        $errors[] = "Enter your full name.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    if (strlen($password) < 8) {
        $errors[] = "Password must have at least 8 characters.";
    }

    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                "INSERT INTO users
                (first_name,last_name,email,password)
                VALUES (?,?,?,?)"
            );

            $stmt->execute([
                $first,
                $last,
                $email,
                password_hash($password, PASSWORD_DEFAULT)
            ]);

            header("Location: login.php?registered=1");
            exit;

        } catch (PDOException $e) {

            $errors[] = "Email already exists.";

        }
    }
}

$page_title = "Registration";

require __DIR__ . "/../includes/header.php";
?>

<div class="auth-wrap">

    <div class="auth-card">

        <a class="brand" href="../index.php">
            Student<span>Hub</span>
        </a>

        <h1>Create Account</h1>

        <p class="subtitle">Register your account.</p>

        <?php foreach ($errors as $error): ?>

            <div class="alert alert-danger">
                <?= e($error) ?>
            </div>

        <?php endforeach; ?>

        <form method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <label class="form-label">First Name</label>
            <input type="text" name="first_name"
                   class="form-control mb-3" required>

            <label class="form-label">Last Name</label>
            <input type="text" name="last_name"
                   class="form-control mb-3" required>

            <label class="form-label">Email</label>
            <input type="email" name="email"
                   class="form-control mb-3" required>

            <label class="form-label">Password</label>
            <input type="password" name="password"
                   class="form-control mb-3" minlength="8" required>

            <label class="form-label">Confirm Password</label>
            <input type="password" name="confirm_password"
                   class="form-control mb-3" minlength="8" required>

            <button class="btn btn-primary w-100">
                Register
            </button>

        </form>

        <p class="text-center mt-3">
            Already have an account?
            <a href="login.php">Login</a>
        </p>

    </div>

</div>

<?php require __DIR__ . "/../includes/footer.php"; ?>
