<?php
require_once '../includes/init.php';

$sql = "SELECT e.id,
               e.student_name,
               e.student_email,
               e.enrolled_at,
               c.title AS course_title
        FROM enrollments e
        JOIN courses c ON e.course_id = c.id
        ORDER BY e.enrolled_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$enrollments = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<h2>Enrollments</h2>

<?php if ($enrollments): ?>
<table border="1" cellpadding="5">
    <thead>
    <tr>
        <th>Course</th>
        <th>Student Name</th>
        <th>Student Email</th>
        <th>Enrolled At</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($enrollments as $en): ?>
        <tr>
            <td><?= e($en['course_title']) ?></td>
            <td><?= e($en['student_name']) ?></td>
            <td><?= e($en['student_email']) ?></td>
            <td><?= e($en['enrolled_at']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
    <p>No enrollments yet.</p>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
