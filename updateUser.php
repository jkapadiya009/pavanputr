<?php
include 'auth.php';
redirectIfNotAdmin(); // Ensure only admin can access this page

$id = $_POST['id'];
$username = $_POST['username'];
$name = $_POST['name'];
$mobile = $_POST['mobile'];

$updateData = [
    'username' => $username,
    'name' => $name,
    'mobile' => $mobile,
];

if (!empty($_POST['password'])) {
    $updateData['password'] = password_hash($_POST['password'], PASSWORD_BCRYPT);
}

$database->update('user', $updateData, ['id' => $id]);

header('Location: userList.php');
?>
