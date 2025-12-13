<?php
require_once __DIR__ . './db.php';
//Validate contact data
function validateContact($firstName, $lasteName, $email, $phone)
{
    $errors = [];
    if (empty($firstName) || empty($lasteName) || empty($email) || empty($phone)) {
        $errors[] = "All fields are required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    if (!preg_match('/^[0-9+\-\s]{6,20}$/', $phone)) {
        $errors[] = "Invalid phone number.";
    }
    return $errors;
}
// Get all contacts
function getAllContacts()
{
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM db_contact_app ORDER BY created_at DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
