<?php
include 'auth.php';
redirectIfNotAdmin(); // Ensure only admin can access this page

$id = $_POST['id'];
$name = $_POST['name'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$openingBalance = $_POST['openingBalance'];

// Get the old opening balance
$customer = $database->get('customer', ['balance','openingBalance'], ['id' => $id]);

$oldOpeningBalance = $customer['openingBalance'];
$balance = $customer['balance'];

// Calculate the new balance
$newBalance = $balance + ($openingBalance - $oldOpeningBalance);

$database->update('customer', [
    'name' => $name,
    'phone' => $phone,
    'address' => $address,
    'balance' => $newBalance,
    'openingBalance' => $openingBalance
], ['id' => $id]);

header('Location: customerList.php');
?>
