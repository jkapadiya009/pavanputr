<?php
include 'auth.php';
redirectIfNotAdmin(); // Ensure only admin can access this page
include 'header.php';
$id = $_GET['id'];
$invoice = $database->get('invoice', '*', ['id' => $id]);
?>

<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Edit Invoice</h1>
    <form action="updateInvoice.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $invoice['id']; ?>">
        <div class="form-group" hidden>
            <label for="customer_id">Customer ID</label>
            <input type="number" class="form-control" id="customer_id" name="customer_id" value="<?php echo $invoice['customer_id']; ?>" required>
        </div>
        <div class="form-group">
            <label for="customerName">Customer Name</label>
            <input type="text" class="form-control" id="customerName" name="customerName" value="<?php echo $invoice['customerName']; ?>" required>
        </div>
        <div class="form-group">
            <label for="invoiceNumber">Invoice Number</label>
            <input type="text" class="form-control" id="invoiceNumber" name="invoiceNumber" value="<?php echo $invoice['invoiceNumber']; ?>" required>
        </div>
        <div class="form-group">
            <label for="invoiceDate">Invoice Date</label>
            <input type="date" class="form-control" id="invoiceDate" name="invoiceDate" value="<?php echo $invoice['invoiceDate']; ?>" required>
        </div>
         <div class="form-group">
            <label for="quantity">Quantity In Minutes</label>
            <input type="number" class="form-control" id="quantity" name="quantity" min="1" value="<?php echo $invoice['qty']; ?>" required>
        </div>
        <div class="form-group">
            <label for="amount">Amount In Hours</label>
            <input type="number" class="form-control" id="amount" name="amount" value="<?php echo $invoice['amount']; ?>" required>
        </div>
        <div class="form-group">
            <label for="total">Total</label>
            <input type="number" class="form-control" id="total" name="total" readonly>
        </div>
        <button type="submit" class="btn btn-primary">Update Invoice</button>
    </form>
</div>
<!-- /.container-fluid -->
<script>
    $(document).ready(function() {
        // Calculate total when quantity or amount changes
        function calculateTotal() {
            var qty = parseFloat($('#quantity').val()) || 0;
            var amt = parseFloat($('#amount').val()) / 60 || 0;
            $('#total').val((qty * amt).toFixed(2));
        }
        $('#quantity, #amount').on('input', calculateTotal);
        calculateTotal();
    });
</script>

<?php include 'footer.php'; ?>
