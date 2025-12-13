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
    $stmt = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    // Get a contact by ID
function getContactById($id)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT *FROM contacts WHERE id =?");
    $stmt->execute([$id]);
    return $stmt-> fetch(PDO::FETCH_ASSOC);
}
    // Add a new contact
function addContact ($firstName, $lasteName, $email,$phone ){
    global $pdo;
    $stmt = $pdo->prepare(
        "INSERT INTO contacts (first_name, last_name, email, phone)
        VALUES(?,?,?,?)"
    );
    return $stmt->execute ([$firstName, $lasteName,$email, $phone]);
}
    // Update an existing contact
function updateContact ($id, $firstName, $lasteName, $email, $phone){
    global $pdo;
    $stmt=$pdo-> prepare(
        "UPDATE contacts SET first_name =? , last_name =?, email =?, phone =? WHERE id =?"
    );
    return $stmt-> execute ([$firstName, $lasteName, $email, $phone, $id]);
}
    // DELETE A CONTACT
function deleteContact ($id){
    global $pdo;
    $stmt =$pdo->prepare("DELETE FROM contacts WHERE id =?");
    return $stmt->execute([$id]);
}
