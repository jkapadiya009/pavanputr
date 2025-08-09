<?php
include 'auth.php';
redirectIfNotAdmin(); // Ensure only admin can access this page

$username = $_POST['username'];
$name = $_POST['name'];
$mobile = $_POST['mobile'];
$password = password_hash($_POST['password'], PASSWORD_BCRYPT);
$permission = $_POST['permission'];

$database->insert('user', [
    'username' => $username,
    'name' => $name,
    'mobile' => $mobile,
    'password' => $password,
    'permission' => $permission
]);

header('Location: userList.php');
?>
