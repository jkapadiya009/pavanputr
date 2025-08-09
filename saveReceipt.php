<?php
include 'auth.php';
redirectIfNotAdmin(); // Ensure only admin can access this page

$customer_id = $_POST['customer_id'];
$customerName = $_POST['customerName'];
$receiptNumber = $_POST['receiptNumber'];
$receiptDate = $_POST['receiptDate'];
$amount = $_POST['amount'];

$database->insert('receipt', [
    'customer_id' => $customer_id,
    'customerName' => $customerName,
    'receiptNumber' => $receiptNumber,
    'receiptDate' => $receiptDate,
    'amount' => $amount
]);

// Update customer balance
$database->update('customer', [
    'balance[-]' => $amount
], ['id' => $customer_id]);

header('Location: receiptList.php');
?>
