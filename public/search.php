<?php
require_once '../includes/init.php';

$keyword = trim($_GET['keyword'] ?? '');
$category = trim($_GET['category'] ?? '');
$level = $_GET['level'] ?? '';
$instructorId = $_GET['instructor_id'] ?? '';

$sql = "SELECT c.*, i.name AS instructor_name
        FROM courses c
        LEFT JOIN instructors i ON c.instructor_id = i.id
        WHERE 1=1";
$params = [];

if ($keyword !== '') {
    $sql .= " AND c.title LIKE :keyword";
    $params[':keyword'] = "%$keyword%";
}
if ($category !== '') {
    $sql .= " AND c.category = :category";
    $params[':category'] = $category;
}
if ($level !== '') {
    $sql .= " AND c.level = :level";
    $params[':level'] = $level;
}
if ($instructorId !== '') {
    $sql .= " AND c.instructor_id = :instructor_id";
    $params[':instructor_id'] = $instructorId;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$courses = $stmt->fetchAll();

$instStmt = $pdo->query("SELECT id, name FROM instructors ORDER BY name ASC");
$instructors = $instStmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<h2>Search Courses</h2>

<form method="get">
    <label>Keyword:
        <input type="text" name="keyword" value="<?= e($keyword) ?>">
    </label><br>
    <label>Category:
        <input type="text" name="category" value="<?= e($category) ?>">
    </label><br>
    <label>Level:
        <select name="level">
            <option value="">Any</option>
            <option value="Beginner" <?= $level==='Beginner'?'selected':''; ?>>Beginner</option>
            <option value="Intermediate" <?= $level==='Intermediate'?'selected':''; ?>>Intermediate</option>
            <option value="Advanced" <?= $level==='Advanced'?'selected':''; ?>>Advanced</option>
        </select>
    </label><br>
    <label>Instructor:
        <select name="instructor_id">
            <option value="">Any</option>
            <?php foreach ($instructors as $inst): ?>
                <option value="<?= (int)$inst['id'] ?>" <?= $instructorId==$inst['id']?'selected':''; ?>>
                    <?= e($inst['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label><br>
    <button type="submit">Search</button>
</form>

<?php if ($courses): ?>
    <h3>Results</h3>
    <table border="1" cellpadding="5">
        <thead>
        <tr>
            <th>Title</th>
            <th>Category</th>
            <th>Level</th>
            <th>Instructor</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($courses as $course): ?>
            <tr>
                <td><?= e($course['title']) ?></td>
                <td><?= e($course['category']) ?></td>
                <td><?= e($course['level']) ?></td>
                <td><?= e($course['instructor_name'] ?? 'Unassigned') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No courses found.</p>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
