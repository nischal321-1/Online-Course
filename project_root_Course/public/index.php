<?php
require_once '../includes/init.php';

$stmt = $pdo->query("SELECT c.*, i.name AS instructor_name
                     FROM courses c
                     LEFT JOIN instructors i ON c.instructor_id = i.id
                     ORDER BY c.created_at DESC");
$courses = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<h2>All Courses</h2>

<div>
    <label for="course-search">Live search:</label>
    <input type="text" id="course-search" placeholder="Type to search courses...">
    <ul id="course-results"></ul>
</div>

<table border="1" cellpadding="5">
    <thead>
    <tr>
        <th>Title</th>
        <th>Category</th>
        <th>Level</th>
        <th>Instructor</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($courses as $course): ?>
        <tr>
            <td><?= e($course['title']) ?></td>
            <td><?= e($course['category']) ?></td>
            <td><?= e($course['level']) ?></td>
            <td><?= e($course['instructor_name'] ?? 'Unassigned') ?></td>
            <td>
                <a href="edit_course.php?id=<?= (int)$course['id'] ?>">Edit</a> |
                <a href="delete_course.php?id=<?= (int)$course['id'] ?>">Delete</a> |
                <a href="enroll_student.php?course_id=<?= (int)$course['id'] ?>">Enroll</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>
