<?php
include 'auth.php';
include 'header.php';
?>
<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-gray-800">Invoice List</h1>
        <?php if (isAdmin()): ?>
            <a href="addInvoice.php" class="btn btn-primary">Add Invoice</a>
        <?php endif; ?>
    </div>
    <!-- DataTable -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Invoice Data</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Invoice Number</th>
                            <th>Customer Name</th>
                            <th>Invoice Date</th>
                            <th>Minutes</th>
                            <th>Amount (Hours)</th>
                            <th>Total</th>
                            <?php if (isAdmin()): ?>
                                <th>Actions</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch invoice data from the database
                        $invoices = $database->select('invoice', [
                            'id',
                            'customer_id',
                            'customerName',
                            'invoiceNumber',
                            'invoiceDate',
                            'qty',
                            'amount',
                            'total'
                        ]);
                        foreach ($invoices as $invoice) {
                            echo "<tr>
                                <td>{$invoice['invoiceNumber']}</td>
                                <td>{$invoice['customerName']}</td>
                                <td>{$invoice['invoiceDate']}</td>
                                <td>{$invoice['qty']}</td>
                                <td>{$invoice['amount']}</td>
                                <td>{$invoice['total']}</td>";
                            if (isAdmin()) {
                                echo "<td>
                                    <a href='editInvoice.php?id={$invoice['id']}' class='btn btn-warning btn-sm'>Edit</a>
                                    <a href='deleteInvoice.php?id={$invoice['id']}' class='btn btn-danger btn-sm delete-confirm'>Delete</a>
                                </td>";
                            }
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->
</div>
<!-- End of Main Content -->
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            dom: '<"d-flex justify-content-between"lfB>rtip', // Custom DOM layout
            buttons: [
                'excel'
            ],
            lengthMenu: [10, 25, 50, 75, 100],
            searching: true
        });

        // Confirmation dialog for delete
        $('.delete-confirm').on('click', function(e) {
            e.preventDefault();
            if (confirm('Are you sure you want to delete this invoice?')) {
                window.location.href = $(this).attr('href');
            }
        });
    });
</script>
<?php include 'footer.php'; ?>
