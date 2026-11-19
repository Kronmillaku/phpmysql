
<?php
require_once __DIR__ . "/../config/bootstrap.php";

$error = "";

if (isset($_SESSION["user_id"])) {
    header("Location: ../dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();

    $email = strtolower(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";

    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE email = ?"
    );

    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password"])) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["first_name"] = $user["first_name"];
        $_SESSION["last_name"] = $user["last_name"];
        $_SESSION["email"] = $user["email"];

        header("Location: ../dashboard.php");
        exit;

    } else {

        $error = "Incorrect email or password.";

    }
}

$page_title = "Login";

require __DIR__ . "/../includes/header.php";
?>

<div class="auth-wrap">

    <div class="auth-card">

        <a class="brand" href="../index.php">
            Student<span>Hub</span>
        </a>

        <h1>Welcome Back</h1>

        <p class="subtitle">Login to your account.</p>

        <?php if (isset($_GET["registered"])): ?>

            <div class="alert alert-success">
                Registration successful!
            </div>

        <?php endif; ?>

        <?php if ($error): ?>

            <div class="alert alert-danger">
                <?= e($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <label class="form-label">Email</label>

            <input type="email"
                   name="email"
                   class="form-control mb-3"
                   required>

            <label class="form-label">Password</label>

            <input type="password"
                   name="password"
                   class="form-control mb-4"
                   required>

            <button class="btn btn-primary w-100">
                Login
            </button>

        </form>

        <p class="text-center mt-3">
            Don't have an account?
            <a href="register.php">Register</a>
        </p>

    </div>

</div>

<?php require __DIR__ . "/../includes/footer.php"; ?>
