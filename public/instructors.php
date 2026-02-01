<?php
require_once '../includes/init.php';

$errors = [];
$name = $email = $expertise = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token()) {
        $errors[] = 'Invalid form token.';
    }

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $expertise = trim($_POST['expertise'] ?? '');

    if ($name === '') $errors[] = 'Name is required';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required';

    if (!$errors) {
        $stmt = $pdo->prepare(
            "INSERT INTO instructors (name, email, expertise)
             VALUES (:name, :email, :expertise)"
        );
        try {
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':expertise' => $expertise,
            ]);
            set_flash('success', 'Instructor added.');
            $name = $email = $expertise = '';
        } catch (PDOException $e) {
            $errors[] = 'Email must be unique';
        }
    }
}

$stmt = $pdo->query("SELECT * FROM instructors ORDER BY name ASC");
$instructors = $stmt->fetchAll();

$csrf = generate_csrf_token();
?>
<?php include '../includes/header.php'; ?>

<h2>Instructors</h2>

<?php if ($errors): ?>
    <ul style="color:red;">
        <?php foreach ($errors as $err): ?>
            <li><?= e($err) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<h3>Add Instructor</h3>
<form method="post">
    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
    <label>Name:
        <input type="text" name="name" value="<?= e($name) ?>">
    </label><br>
    <label>Email:
        <input type="email" name="email" value="<?= e($email) ?>">
    </label><br>
    <label>Expertise:
        <input type="text" name="expertise" value="<?= e($expertise) ?>">
    </label><br>
    <button type="submit">Save</button>
</form>

<h3>Instructor List</h3>
<table border="1" cellpadding="5">
    <thead>
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Expertise</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($instructors as $inst): ?>
        <tr>
            <td><?= e($inst['name']) ?></td>
            <td><?= e($inst['email']) ?></td>
            <td><?= e($inst['expertise']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>
