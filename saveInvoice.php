<?php
include 'auth.php';
redirectIfNotAdmin(); // Ensure only admin can access this page

$customer_id = $_POST['customer_id'];
$customerName = $_POST['customerName'];
$invoiceNumber = $_POST['invoiceNumber'];
$invoiceDate = $_POST['invoiceDate'];
$quantity = $_POST['quantity'];
$amount = $_POST['amount'];
$total =  $quantity * $amount / 60;
$database->insert('invoice', [
    'customer_id' => $customer_id,
    'customerName' => $customerName,
    'invoiceNumber' => $invoiceNumber,
    'invoiceDate' => $invoiceDate,
    'qty' => $quantity,
    'amount' => $amount,
    'total' => $total
]);

// Update customer balance
$database->update('customer', [
    'balance[+]' => $total
], ['id' => $customer_id]);

header('Location: invoiceList.php');
