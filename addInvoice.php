<?php
include 'auth.php';
redirectIfNotAdmin(); // Ensure only admin can access this page
include 'header.php';
?>

<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Add Invoice</h1>
    <form action="saveInvoice.php" method="POST">
        <div class="form-group">
            <label for="customer_id">Customer</label>
            <select class="form-control" id="customer_id" name="customer_id" required>
                <option value="">Select Customer</option>
                <?php
                // Fetch customer data from the database
                $customers = $database->select('customer', ['id', 'name']);
                foreach ($customers as $customer) {
                    echo "<option value='{$customer['id']}' data-name='{$customer['name']}'>{$customer['name']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group" style="display:none;">
            <label for="customerName">Customer Name</label>
            <input type="text" class="form-control" id="customerName" name="customerName" required>
        </div>
        <div class="form-group">
            <label for="invoiceNumber">Invoice Number</label>
            <input type="text" class="form-control" id="invoiceNumber" name="invoiceNumber" required>
        </div>
        <div class="form-group">
            <label for="invoiceDate">Invoice Date</label>
            <input type="date" class="form-control" id="invoiceDate" name="invoiceDate" required>
        </div>
        <div class="form-group">
            <label for="quantity">Quantity In Minutes</label>
            <input type="number" class="form-control" id="quantity" name="quantity" min="1" value="60" required>
        </div>
        <div class="form-group">
            <label for="amount">Amount In Hours</label>
            <input type="number" class="form-control" id="amount" name="amount" required>
        </div>
        <div class="form-group">
            <label for="total">Total</label>
            <input type="number" class="form-control" id="total" name="total" readonly>
        </div>
        <button type="submit" class="btn btn-primary">Add Invoice</button>
    </form>
</div>
<!-- /.container-fluid -->

<script>
    $(document).ready(function() {
        $('#customer_id').select2(); // Initialize Select2 on the customer dropdown

        // Automatically fill the customerName field based on the selected customer
        $('#customer_id').on('change', function() {
            console.log('change');
            var selectedCustomerName = $(this).find('option:selected').data('name');
            $('#customerName').val(selectedCustomerName);
        });

        // Set the invoice date to today's date by default
        var today = new Date().toISOString().split('T')[0];
        $('#invoiceDate').val(today);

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