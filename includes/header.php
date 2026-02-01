<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Online Course Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header>
    <h1>Online Course Management System</h1>
    <nav>
        <a href="index.php">Courses</a> |
        <a href="add_course.php">Add Course</a> |
        <a href="search.php">Search</a> |
        <a href="instructors.php">Instructors</a> |
        <a href="enrollments.php">Enrollments</a>
    </nav>
</header>
<main>
<?php $flash = get_flash(); ?>
<?php if ($flash): ?>
    <div class="flash-container">
        <?php foreach ($flash as $type => $msgs): ?>
            <?php foreach ($msgs as $msg): ?>
                <p class="flash-<?= e($type) ?>"><?= e($msg) ?></p>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
