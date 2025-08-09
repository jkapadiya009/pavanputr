<?php
include 'auth.php';
redirectIfNotAdmin(); // Ensure only admin can access this page

$id = $_GET['id'];

$database->delete('user', ['id' => $id]);

header('Location: userList.php');
?>
