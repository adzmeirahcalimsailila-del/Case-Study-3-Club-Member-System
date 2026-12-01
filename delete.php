
<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
} else {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
}

if (!$id || $id < 1) {
    header("Location: index.php");
    exit();
}

// Find member
$stmt = $db->prepare("SELECT * FROM members WHERE id = ?");
$stmt->execute([$id]);
$member = $stmt->fetch();

if (!$member) {
    header("Location: index.php");
    exit();
}

// Delete only after POST confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $db->prepare("DELETE FROM members WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Member</title>
</head>
<body>

    <h1>Delete Member</h1>

    <p>Are you sure you want to delete this member?</p>

    <p>
        <strong>Member Number:</strong>
        <?= e($member['member_number']) ?>
    </p>

    <p>
        <strong>Full Name:</strong>
        <?= e($member['full_name']) ?>
    </p>

    <form method="POST">
        <input type="hidden" name="id" value="<?= e($member['id']) ?>">

        <button type="submit">Confirm Deletion</button>
    </form>

    <br>

    <a href="index.php">Cancel</a>

</body>
</html>
