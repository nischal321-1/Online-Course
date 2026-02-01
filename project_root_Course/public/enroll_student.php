<?php
require_once '../includes/init.php';

$courseId = (int)($_GET['course_id'] ?? 0);

$stmt = $pdo->prepare("SELECT title FROM courses WHERE id = :id");
$stmt->execute([':id' => $courseId]);
$course = $stmt->fetch();
if (!$course) {
    die('Course not found');
}

$errors = [];
$name = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token()) {
        $errors[] = 'Invalid form token.';
    }

    $name = trim($_POST['student_name'] ?? '');
    $email = trim($_POST['student_email'] ?? '');

    if ($name === '') $errors[] = 'Student name required';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required';

    if (!$errors) {
        $stmt = $pdo->prepare(
            "INSERT INTO enrollments (course_id, student_name, student_email, enrolled_at)
             VALUES (:course_id, :student_name, :student_email, NOW())"
        );
        $stmt->execute([
            ':course_id' => $courseId,
            ':student_name' => $name,
            ':student_email' => $email,
        ]);
        set_flash('success', 'Student enrolled successfully.');
        header('Location: index.php');
        exit;
    }
}

$csrf = generate_csrf_token();
?>
<?php include '../includes/header.php'; ?>

<h2>Enroll Student in <?= e($course['title']) ?></h2>

<?php if ($errors): ?>
    <ul style="color:red;">
        <?php foreach ($errors as $err): ?>
            <li><?= e($err) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
    <label>Name:
        <input type="text" name="student_name" value="<?= e($name) ?>">
    </label><br>
    <label>Email:
        <input type="email" name="student_email" value="<?= e($email) ?>">
    </label><br>
    <button type="submit">Enroll</button>
</form>

<?php include '../includes/footer.php'; ?>
