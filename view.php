
<?php
require_once 'config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: index.php");
    exit();
}

$stmt = $db->prepare("SELECT * FROM members WHERE id = ?");
$stmt->execute([$id]);

$member = $stmt->fetch();

if (!$member) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Member</title>
</head>
<body>

    <h1>Member Details</h1>

    <p><strong>ID:</strong> <?= e($member['id']) ?></p>
    <p><strong>Member Number:</strong> <?= e($member['member_number']) ?></p>
    <p><strong>Full Name:</strong> <?= e($member['full_name']) ?></p>
    <p><strong>Email:</strong> <?= e($member['email']) ?></p>
    <p><strong>Interest Group:</strong> <?= e($member['interest_group']) ?></p>
    <p><strong>Membership Level:</strong> <?= e($member['membership_level']) ?></p>

    <a href="index.php">Back to Member List</a>

</body>
</html>
