<?php
require_once __DIR__ . '\..\includes\functions.php';
$contacts = getAllContacts();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Managment</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Contact Managment</h1>
    <a href="create.php">➕ Add New Contact</a>
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($contacts)): ?>
                <tr>
                    <td colspan="5">No contacts found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($contacts as $contact): ?>
                    <tr>
                        <td><?= htmlspecialchars($contact['first_name']) ?></td>
                        <td><?= htmlspecialchars($contact['last_name']) ?></td>
                        <td><?= htmlspecialchars($contact['email']) ?></td>
                        <td><?= htmlspecialchars($contact['phone']) ?></td>
                        <td>
                            <a href="edit.php?id=<?= $contact['id'] ?>">✏ Edit</a> |
                            <a href="delete.php?id=<?= $contact['id'] ?>"
                                onclick="return confirm('Are you serious?')">❌ Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>

</html>