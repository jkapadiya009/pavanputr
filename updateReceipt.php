<?php
include 'auth.php';
redirectIfNotAdmin(); // Ensure only admin can access this page

$id = $_POST['id'];
$customer_id = $_POST['customer_id'];
$customerName = $_POST['customerName'];
$receiptNumber = $_POST['receiptNumber'];
$receiptDate = $_POST['receiptDate'];
$amount = $_POST['amount'];

// Get the old receipt amount
$oldReceipt = $database->get('receipt', 'amount', ['id' => $id]);

$database->update('receipt', [
    'customer_id' => $customer_id,
    'customerName' => $customerName,
    'receiptNumber' => $receiptNumber,
    'receiptDate' => $receiptDate,
    'amount' => $amount
], ['id' => $id]);

// Update customer balance
$balanceDifference = $oldReceipt - $amount;
$database->update('customer', [
    'balance[+]' => $balanceDifference
], ['id' => $customer_id]);

header('Location: receiptList.php');
?>
