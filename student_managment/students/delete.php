
<?php

require_once __DIR__ . "/../config/bootstrap.php";

require_login();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: view.php");
    exit;
}

verify_csrf();

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if ($id) {

    $stmt = $pdo->prepare(
        "DELETE FROM students WHERE id = ?"
    );

    $stmt->execute([$id]);

}

header("Location: view.php?deleted=1");
exit;
