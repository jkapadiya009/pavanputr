<?php
include 'auth.php';
redirectIfNotAdmin(); // Ensure only admin can access this page
include 'header.php';
$id = $_GET['id'];
$receipt = $database->get('receipt', '*', ['id' => $id]);
?>

<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Edit Receipt</h1>
    <form action="updateReceipt.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $receipt['id']; ?>">
        <div class="form-group" hidden>
            <label for="customer_id">Customer ID</label>
            <input type="number" class="form-control" id="customer_id" name="customer_id" value="<?php echo $receipt['customer_id']; ?>" required>
        </div>
        <div class="form-group">
            <label for="customerName">Customer Name</label>
            <input type="text" class="form-control" id="customerName" name="customerName" value="<?php echo $receipt['customerName']; ?>" required>
        </div>
        <div class="form-group">
            <label for="receiptNumber">Receipt Number</label>
            <input type="text" class="form-control" id="receiptNumber" name="receiptNumber" value="<?php echo $receipt['receiptNumber']; ?>" required>
        </div>
        <div class="form-group">
            <label for="receiptDate">Receipt Date</label>
            <input type="date" class="form-control" id="receiptDate" name="receiptDate" value="<?php echo $receipt['receiptDate']; ?>" required>
        </div>
        <div class="form-group">
            <label for="amount">Amount</label>
            <input type="number" class="form-control" id="amount" name="amount" value="<?php echo $receipt['amount']; ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Receipt</button>
    </form>
</div>
<!-- /.container-fluid -->

<?php include 'footer.php'; ?>
