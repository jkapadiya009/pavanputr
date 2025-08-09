<?php
include 'auth.php';
redirectIfNotAdmin(); // Ensure only admin can access this page

$id = $_GET['id'];

// Delete related invoices
$database->delete('invoice', ['customer_id' => $id]);

// Delete related receipts
$database->delete('receipt', ['customer_id' => $id]);

// Delete the customer
$database->delete('customer', ['id' => $id]);

header('Location: customerList.php');
?>
