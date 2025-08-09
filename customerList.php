<?php
include 'auth.php';
include 'header.php';
?>
<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-gray-800">Customer List</h1>
        <?php if (isAdmin()): ?>
            <a href="addCustomer.php" class="btn btn-primary">Add Customer</a>
        <?php endif; ?>
    </div>
    <!-- DataTable -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Customer Data</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Opening Balance</th>
                            <th>Balance</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch customer data from the database
                        $customers = $database->select('customer', [
                            'id',
                            'name',
                            'phone',
                            'address',
                            'openingBalance',
                            'balance'
                        ]);
                        foreach ($customers as $customer) {
                            echo "<tr>
                                <td>{$customer['name']}</td>
                                <td>{$customer['phone']}</td>
                                <td>{$customer['address']}</td>
                                <td>{$customer['openingBalance']}</td>
                                <td>{$customer['balance']}</td>
                                <td>";
                                echo "<a href='customerLedger.php?id={$customer['id']}' class='btn btn-info btn-sm'>Ledger</a> ";
                            if (isAdmin()) {
                                echo "<a href='editCustomer.php?id={$customer['id']}' class='btn btn-warning btn-sm'>Edit</a>
                                      <a href='deleteCustomer.php?id={$customer['id']}' class='btn btn-danger btn-sm delete-confirm'>Delete</a>";
                            }
                            echo "</td>
                            </tr>";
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
            if (confirm('Are you sure you want to delete this customer?')) {
                window.location.href = $(this).attr('href');
            }
        });
    });
</script>
<?php include 'footer.php'; ?>