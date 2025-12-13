<?php
require_once __DIR__ . '\..\includes\functions.php';
if (!isset($_GET['id'])) {
    die('Contact ID is missing.');
}
$id = (int) $_GET['id'];
$contact = getContactById($id);
if (!$contact) {
    die('Contact no found.');
}
// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $_POST["first_name"] ?? '';
    $last_name = $_POST["last_name"] ?? '';
    $email = $_POST["email"] ?? '';
    $phone = $_POST["phone"] ?? '';
    updateContact($id, $first_name, $last_name, $email, $phone);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDIT_CONTACT</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1>Edit Contact</h1>
    <form method="post">
        <label>
            First Name:
            <input type="text" name="first-name" value="<?= htmlspecialchars($contact['first_name']) ?>" required>
        </label>
        <br><br>
        <label>
            Last Name:
            <input type="text" name="last-name" value="<?= htmlspecialchars($contact['last_name']) ?>" required>
        </label>
        <br><br>
        <label>
            Email:
            <input type="email" name="email" value="<?= htmlspecialchars($contact['email']) ?>" required>
        </label>
        <br><br>
        <label>
            Phone:
            <input type="text" name="phone" value="<?= htmlspecialchars($contact['phone']) ?>" required>
        </label>
        <br><br>
        <button type="submit">Update Contact </button>

    </form>
    <br>
    <a href="index.php">⬅ Back to list</a>
</body>

</html>