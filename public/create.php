<?php
require_once __DIR__ . '/../includes/functions.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    if ($first_name === '' || $last_name === '' || $email === '' || $phone === '') {
        $errors[] = 'All fields are required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    if (empty($errors)) {
        addContact($first_name, $last_name, $email, $phone);
        header('Location: index.php');
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Contact</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1>Add New Contact </h1>
    <?php if ($errors): ?>
        <ul style="color: red;">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <form method="post">
        <label>
            First Name:
            <input type="text" name="first_name" required>
        </label><br><br>

        <label>
            Last Name:
            <input type="text" name="last_name" required>
        </label><br><br>

        <label>
            Email:
            <input type="email" name="email" required>
        </label><br><br>

        <label>
            Phone:
            <input type="text" name="phone" required>
        </label><br><br>

        <button type="submit">Save Contact</button>
    </form>
    <br>
    <a href="index.php">⬅ Back to list</a>
</body>

</html>