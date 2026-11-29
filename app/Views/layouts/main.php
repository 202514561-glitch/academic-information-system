
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($title ?? 'AIS') ?></title>
</head>
<body>

    <header>
        <h1>Academic Information System</h1>
        <p>AIS Management Portal</p>
    </header>

    <nav>

    <?php if (isset($_SESSION['user_id'])): ?>

        <a href="/AIS/dashboard">Dashboard</a>
        |
        <a href="/AIS/students">Students</a>
        |
        <a href="/AIS/departments">Departments</a>
        |
        <a href="/AIS/programs">Programs</a>
        |
        <a href="/AIS/subjects">Subjects</a>
        |
        <a href="/AIS/sections">Sections</a>
        |
        <a href="/AIS/enrollments">Enrollments</a>
        |
        <a href="/AIS/index.php">Home</a>
        |
        <a href="/AIS/about">About</a>
        |

        <form action="/AIS/logout" method="POST" style="display: inline;">
            <button type="submit">Logout</button>
        </form>

    <?php else: ?>

        <a href="/AIS/login">Login</a>
        |
        <a href="/AIS/index.php">Home</a>
        |
        <a href="/AIS/about">About</a>

    <?php endif; ?>

    </nav>

    <main>
        <?= $content ?? '' ?>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> Academic Information System. All rights reserved.</p>
    </footer>

</body>
</html>
