<?php
include 'auth.php';
redirectIfNotAdmin(); // Ensure only admin can access this page

$name = $_POST['name'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$openingBalance = $_POST['openingBalance'];
$balance = $_POST['openingBalance'];

$database->insert('customer', [
    'name' => $name,
    'phone' => $phone,
    'address' => $address,
    'openingBalance' => $openingBalance,
    'balance' => $balance
]);

header('Location: customerList.php');
?>
