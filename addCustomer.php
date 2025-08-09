<?php
include 'auth.php';
redirectIfNotAdmin(); // Ensure only admin can access this page
include 'header.php';
?>

<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Add Customer</h1>
    <form action="saveCustomer.php" method="POST">
        <div class="form-group">
            <label for="name">Customer Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" class="form-control" id="phone" name="phone" required>
        </div>
        <div class="form-group">
            <label for="address">Address</label>
            <input type="text" class="form-control" id="address" name="address" required>
        </div>
        <div class="form-group">
            <label for="openingBalance">Opening Balance</label>
            <input type="number" class="form-control" id="openingBalance" name="openingBalance" value='0' required>
        </div>
        <button type="submit" class="btn btn-primary">Add Customer</button>
    </form>
</div>
<!-- /.container-fluid -->

<?php include 'footer.php'; ?>