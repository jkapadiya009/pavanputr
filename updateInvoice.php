<?php
include 'auth.php';
redirectIfNotAdmin(); // Ensure only admin can access this page

$id = $_POST['id'];
$customer_id = $_POST['customer_id'];
$customerName = $_POST['customerName'];
$invoiceNumber = $_POST['invoiceNumber'];
$invoiceDate = $_POST['invoiceDate'];
$amount = $_POST['amount'];

// Get the old invoice amount
$oldInvoice = $database->get('invoice', 'amount', ['id' => $id]);

$database->update('invoice', [
    'customer_id' => $customer_id,
    'customerName' => $customerName,
    'invoiceNumber' => $invoiceNumber,
    'invoiceDate' => $invoiceDate,
    'amount' => $amount
], ['id' => $id]);

// Update customer balance
$balanceDifference = $amount - $oldInvoice;
$database->update('customer', [
    'balance[+]' => $balanceDifference
], ['id' => $customer_id]);

header('Location: invoiceList.php');
?>
