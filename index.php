
<?php
require_once 'config.php';

$stmt = $db->query("SELECT * FROM members ORDER BY id ASC");
$members = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
   
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Club Member Information System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            padding: 40px 20px;
        }

        h1 {
            color: #142d4e;
            margin-bottom: 10px;
            font-size: 30px;
        }

        h2 {
            color: #334155;
            margin: 20px 0;
        }

        p {
            margin: 15px 0;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: #1d4ed8;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        body > h1,
        body > h2,
        body > p,
        body > a,
        body > form,
        body > table {
            max-width: 1100px;
        }

        body > form {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-top: 20px;
            max-width: 650px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        label {
            display: inline-block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #334155;
        }

        input[type="text"],
        input[type="email"],
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 15px;
            outline: none;
            background: white;
        }

        input:focus,
        select:focus {
            border-color: #1e40af;
            box-shadow: 0 0 0 3px rgba(30,64,175,0.1);
        }

        button,
        input[type="submit"] {
            background: #142d4e;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        button:hover,
        input[type="submit"]:hover {
            background: #1e40af;
        }

        body > table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        th {
            background: #142d4e;
            color: white;
            padding: 15px 12px;
            text-align: left;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        tr:hover td {
            background: #f8fafc;
        }

        td a {
            margin-right: 8px;
        }

        body > a {
            display: inline-block;
            margin-top: 15px;
        }

        @media (max-width: 768px) {
            body {
                padding: 20px 12px;
            }

            body > table {
                display: block;
                overflow-x: auto;
            }

            h1 {
                font-size: 24px;
            }

            body > form {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <h1>Club Member Information System</h1>
    <h2>Member List</h2>

    <a href="create.php">Add New Member</a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Member Number</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Interest Group</th>
            <th>Membership Level</th>
            <th>Actions</th>
        </tr>

        <?php if ($members): ?>
            <?php foreach ($members as $member): ?>
                <tr>
                    <td><?= e($member['id']) ?></td>
                    <td><?= e($member['member_number']) ?></td>
                    <td><?= e($member['full_name']) ?></td>
                    <td><?= e($member['email']) ?></td>
                    <td><?= e($member['interest_group']) ?></td>
                    <td><?= e($member['membership_level']) ?></td>
                    <td>
                        <a href="view.php?id=<?= e($member['id']) ?>">View</a> |
                        <a href="edit.php?id=<?= e($member['id']) ?>">Edit</a> |
                        <a href="delete.php?id=<?= e($member['id']) ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7">No members found.</td>
            </tr>
        <?php endif; ?>
    </table>

</body>
</html>
