<?php
include 'auth.php';
include 'header.php';

use Medoo\Medoo;

$customer_id = $_GET['id'];
$customer = $database->get('customer', '*', ['id' => $customer_id]);

$invoices = $database->query('SELECT id, invoiceNumber as `number`, invoiceDate as `date`, amount AS credit, 0 as debit FROM invoice WHERE customer_id = :customer_id', ['customer_id' => $customer_id])->fetchAll();

$receipts = $database->query('SELECT id, receiptNumber as `number`, receiptDate as `date`, amount AS debit, 0 as credit FROM receipt WHERE customer_id = :customer_id', ['customer_id' => $customer_id])->fetchAll();

// Merge and sort by date
$ledger = array_merge(
    array_map(function ($invoice) {
        $invoice['type'] = 'Invoice';
        $invoice['debit'] = 0;
        return $invoice;
    }, $invoices),
    array_map(function ($receipt) {
        $receipt['type'] = 'Receipt';
        $receipt['credit'] = 0;
        return $receipt;
    }, $receipts)
);

// Calculate total credit and debit
$totalCredit = array_sum(array_column($ledger, 'credit'));
$totalDebit = array_sum(array_column($ledger, 'debit'));
?>

<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Customer Ledger: <?php echo $customer['name']; ?></h1>
    
    <!-- Totals -->
    <div class="row">
        <div class="col-xl-3 col-md-3 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Opening Balance</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $customer['openingBalance']; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-rupee-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-3 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Credit</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalCredit; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-rupee-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-3 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Total Debit</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalDebit; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-rupee-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-3 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Balance</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $customer['balance']; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-rupee-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ledger Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Ledger</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="ledgerTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Type</th>
                            <th>Number</th>
                            <th>Date</th>
                            <th>Credit</th>
                            <th>Debit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($ledger as $entry) {
                            echo "<tr>
                                <td>{$entry['id']}</td>
                                <td>{$entry['type']}</td>
                                <td>{$entry['number']}</td>
                                <td>{$entry['date']}</td>
                                <td>{$entry['credit']}</td>
                                <td>{$entry['debit']}</td>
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

<script>
    $(document).ready(function() {
        $('#ledgerTable').DataTable({
            dom: '<"d-flex justify-content-between"lfB>rtip', // Custom DOM layout
            buttons: [
                'excel'
            ],
            lengthMenu: [10, 25, 50, 75, 100],
            searching: true,
            order: [
                [3, 'desc']
            ] // Sort by the date column (index 3) in ascending order
        });
    });
</script>

<?php include 'footer.php'; ?>