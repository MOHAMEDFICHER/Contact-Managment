<?php
require_once __DIR__ . '/../includes/functions.php';
if(!isset($_GET['id'])){
    die('Contact ID is missing.');
}
$id =(int) $_GET['id'];
deleteContact($id);
header ('Location: index.php');
exit;
?>