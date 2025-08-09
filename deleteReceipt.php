<?php
include 'auth.php';
redirectIfNotAdmin(); // Ensure only admin can access this page

$id = $_GET['id'];

// Get the receipt amount and customer ID
$receipt = $database->get('receipt', ['customer_id', 'amount'], ['id' => $id]);

$database->delete('receipt', ['id' => $id]);

// Update customer balance
$database->update('customer', [
    'balance[+]' => $receipt['amount']
], ['id' => $receipt['customer_id']]);

header('Location: receiptList.php');
?>
