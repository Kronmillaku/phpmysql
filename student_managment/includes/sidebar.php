
<aside class="sidebar">

    <a href="/phpmysql/student_managment/dashboard.php" class="brand">
        Student<span>Hub</span>
    </a>

    <div class="menu-label">MAIN MENU</div>

    <a href="/phpmysql/student_managment/dashboard.php" class="side-link">
        ▦ Dashboard
    </a>

    <a href="/phpmysql/student_managment/students/view.php" class="side-link">
        ♙ Students
    </a>

    <a href="/phpmysql/student_managment/students/add.php" class="side-link">
        + Add Student
    </a>

    <div class="sidebar-bottom">

        <div class="user-mini">
            <strong>
                <?= e($_SESSION["first_name"] ?? "User") ?>
                <?= e($_SESSION["last_name"] ?? "") ?>
            </strong>
            <small>Administrator</small>
        </div>

        <a href="/phpmysql/student_managment/auth/logout.php" class="side-link logout">
            Logout
        </a>

    </div>

</aside>
