
<?php
require_once 'config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
}

if (!$id || $id < 1) {
    header("Location: index.php");
    exit();
}

// Load existing member
$stmt = $db->prepare("SELECT * FROM members WHERE id = ?");
$stmt->execute([$id]);
$member = $stmt->fetch();

if (!$member) {
    header("Location: index.php");
    exit();
}

$errors = [];

$member_number = $member['member_number'];
$full_name = $member['full_name'];
$email = $member['email'];
$interest_group = $member['interest_group'];
$membership_level = (string)$member['membership_level'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $member_number = trim($_POST['member_number'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $interest_group = trim($_POST['interest_group'] ?? '');
    $membership_level = $_POST['membership_level'] ?? '';

    if (
        $member_number === '' ||
        $full_name === '' ||
        $email === '' ||
        $interest_group === '' ||
        $membership_level === ''
    ) {
        $errors[] = "All fields are required.";
    }

    if (strlen($member_number) > 30) {
        $errors[] = "Member number must not exceed 30 characters.";
    }

    if (strlen($full_name) > 100) {
        $errors[] = "Full name must not exceed 100 characters.";
    }

    if (strlen($email) > 100) {
        $errors[] = "Email must not exceed 100 characters.";
    }

    if (strlen($interest_group) > 100) {
        $errors[] = "Interest group must not exceed 100 characters.";
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    $level = filter_var($membership_level, FILTER_VALIDATE_INT);

    if ($level === false || !in_array($level, [1, 2, 3, 4], true)) {
        $errors[] = "Membership level must be a whole number from 1 to 4.";
    }

    if (empty($errors)) {

        $stmt = $db->prepare("
            UPDATE members
            SET member_number = ?,
                full_name = ?,
                email = ?,
                interest_group = ?,
                membership_level = ?
            WHERE id = ?
        ");

        $stmt->execute([
            $member_number,
            $full_name,
            $email,
            $interest_group,
            $level,
            $id
        ]);

        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Member</title>
</head>
<body>

    <h1>Edit Member</h1>

    <?php foreach ($errors as $error): ?>
        <p style="color:red;"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form method="POST">

        <input type="hidden" name="id" value="<?= e($id) ?>">

        <label>Member Number:</label><br>
        <input type="text" name="member_number"
               maxlength="30" required
               value="<?= e($member_number) ?>">
        <br><br>

        <label>Full Name:</label><br>
        <input type="text" name="full_name"
               maxlength="100" required
               value="<?= e($full_name) ?>">
        <br><br>

        <label>Email:</label><br>
        <input type="email" name="email"
               maxlength="100" required
               value="<?= e($email) ?>">
        <br><br>

        <label>Interest Group:</label><br>
        <input type="text" name="interest_group"
               maxlength="100" required
               value="<?= e($interest_group) ?>">
        <br><br>

        <label>Membership Level:</label><br>
        <select name="membership_level" required>
            <option value="">Select Level</option>

            <?php for ($i = 1; $i <= 4; $i++): ?>
                <option value="<?= $i ?>"
                    <?= (string)$membership_level === (string)$i ? 'selected' : '' ?>>
                    <?= $i ?>
                </option>
            <?php endfor; ?>
        </select>

        <br><br>

        <button type="submit">Update Member</button>

    </form>

    <br>
    <a href="index.php">Cancel</a>

</body>
</html>
