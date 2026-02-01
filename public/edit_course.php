<?php
require_once '../includes/init.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = :id");
$stmt->execute([':id' => $id]);
$course = $stmt->fetch();
if (!$course) {
    die('Course not found');
}

$instStmt = $pdo->query("SELECT id, name FROM instructors ORDER BY name ASC");
$instructors = $instStmt->fetchAll();

$errors = [];
$title = $course['title'];
$category = $course['category'];
$level = $course['level'];
$description = $course['description'];
$instructor_id = $course['instructor_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token()) {
        $errors[] = 'Invalid form token.';
    }

    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $level = $_POST['level'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $instructor_id = (int)($_POST['instructor_id'] ?? 0);

    if ($title === '') $errors[] = 'Title is required';
    if ($category === '') $errors[] = 'Category is required';
    if (!in_array($level, ['Beginner', 'Intermediate', 'Advanced'], true)) {
        $errors[] = 'Invalid level';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            "UPDATE courses
             SET title = :title, category = :category, level = :level, description = :description,
                 instructor_id = :instructor_id
             WHERE id = :id"
        );
        $stmt->execute([
            ':title' => $title,
            ':category' => $category,
            ':level' => $level,
            ':description' => $description,
            ':instructor_id' => $instructor_id ?: null,
            ':id' => $id,
        ]);
        set_flash('success', 'Course updated successfully.');
        header('Location: index.php');
        exit;
    }
}

$csrf = generate_csrf_token();
?>
<?php include '../includes/header.php'; ?>

<h2>Edit Course</h2>

<?php if ($errors): ?>
    <ul style="color:red;">
        <?php foreach ($errors as $err): ?>
            <li><?= e($err) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

    <label>Title:
        <input type="text" name="title" value="<?= e($title) ?>">
    </label><br>

    <label>Category:
        <input type="text" name="category" value="<?= e($category) ?>">
    </label><br>

    <label>Level:
        <select name="level">
            <option value="">Select level</option>
            <option value="Beginner" <?= $level==='Beginner'?'selected':''; ?>>Beginner</option>
            <option value="Intermediate" <?= $level==='Intermediate'?'selected':''; ?>>Intermediate</option>
            <option value="Advanced" <?= $level==='Advanced'?'selected':''; ?>>Advanced</option>
        </select>
    </label><br>

    <label>Description:<br>
        <textarea name="description" rows="4" cols="40"><?= e($description) ?></textarea>
    </label><br>

    <label>Instructor:
        <select name="instructor_id" id="instructor-select">
            <option value="">None</option>
            <?php foreach ($instructors as $inst): ?>
                <option value="<?= (int)$inst['id'] ?>" <?= $instructor_id==$inst['id']?'selected':''; ?>>
                    <?= e($inst['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label><br>

    <label>Instructor Email:
        <input type="text" id="inst-email" readonly>
    </label><br>
    <label>Instructor Expertise:
        <input type="text" id="inst-expertise" readonly>
    </label><br>

    <button type="submit">Update</button>
</form>

<?php include '../includes/footer.php'; ?>
