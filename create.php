
<?php
require_once 'config.php';

$errors = [];

$member_number = '';
$full_name = '';
$email = '';
$interest_group = '';
$membership_level = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $member_number = trim($_POST['member_number'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $interest_group = trim($_POST['interest_group'] ?? '');
    $membership_level = $_POST['membership_level'] ?? '';

    // Required fields
    if (
        $member_number === '' ||
        $full_name === '' ||
        $email === '' ||
        $interest_group === '' ||
        $membership_level === ''
    ) {
        $errors[] = "All fields are required.";
    }

    // Maximum character limits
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

    // Email validation
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    // Membership level validation
    $level = filter_var($membership_level, FILTER_VALIDATE_INT);

    if ($level === false || !in_array($level, [1, 2, 3, 4], true)) {
        $errors[] = "Membership level must be a whole number from 1 to 4.";
    }

    // Insert record
    if (empty($errors)) {

        $stmt = $db->prepare("
            INSERT INTO members
            (member_number, full_name, email, interest_group, membership_level)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $member_number,
            $full_name,
            $email,
            $interest_group,
            $level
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
    <title>Add New Member</title>
</head>
<body>

    <h1>Add New Member</h1>

    <?php foreach ($errors as $error): ?>
        <p style="color:red;"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form method="POST">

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

        <button type="submit">Add Member</button>

    </form>

    <br>
    <a href="index.php">Back to Member List</a>

</body>
</html>
