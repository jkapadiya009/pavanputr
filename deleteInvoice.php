<?php
include 'auth.php';
redirectIfNotAdmin(); // Ensure only admin can access this page

$id = $_GET['id'];

// Get the invoice amount and customer ID
$invoice = $database->get('invoice', ['customer_id', 'amount'], ['id' => $id]);

$database->delete('invoice', ['id' => $id]);

// Update customer balance
$database->update('customer', [
    'balance[-]' => $invoice['amount']
], ['id' => $invoice['customer_id']]);

header('Location: invoiceList.php');
?>
