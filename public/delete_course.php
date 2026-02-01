<?php
require_once '../includes/init.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT title FROM courses WHERE id = :id");
$stmt->execute([':id' => $id]);
$course = $stmt->fetch();
if (!$course) {
    die('Course not found');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token()) {
        $errors[] = 'Invalid form token.';
    } else {
        $stmt = $pdo->prepare("DELETE FROM courses WHERE id = :id");
        $stmt->execute([':id' => $id]);
        set_flash('success', 'Course deleted successfully.');
        header('Location: index.php');
        exit;
    }
}

$csrf = generate_csrf_token();
?>
<?php include '../includes/header.php'; ?>

<h2>Delete Course</h2>

<?php if ($errors): ?>
    <ul style="color:red;">
        <?php foreach ($errors as $err): ?>
            <li><?= e($err) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<p>Are you sure you want to delete course: <strong><?= e($course['title']) ?></strong>?</p>

<form method="post">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
    <button type="submit">Yes, delete</button>
    <a href="index.php">Cancel</a>
</form>

<?php include '../includes/footer.php'; ?>
