<?php
include 'auth.php';
redirectIfNotAdmin(); // Ensure only admin can access this page

$id = $_POST['id'];
$customer_id = $_POST['customer_id'];
$customerName = $_POST['customerName'];
$invoiceNumber = $_POST['invoiceNumber'];
$invoiceDate = $_POST['invoiceDate'];
$quantity = $_POST['quantity'];
$amount = $_POST['amount'];
$total =  $quantity * $amount / 60;

// Get the old invoice amount
$oldInvoice = $database->get('invoice', 'total', ['id' => $id]);

$database->update('invoice', [
    'customer_id' => $customer_id,
    'customerName' => $customerName,
    'invoiceNumber' => $invoiceNumber,
    'invoiceDate' => $invoiceDate,
    'qty' => $quantity,
    'amount' => $amount,
    'total' => $total
], ['id' => $id]);

// Update customer balance
$balanceDifference = $total - $oldInvoice;
$database->update('customer', [
    'balance[+]' => $balanceDifference
], ['id' => $customer_id]);

header('Location: invoiceList.php');
