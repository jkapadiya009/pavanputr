<?php
include 'auth.php';
redirectIfNotAdmin(); // Ensure only admin can access this page
include 'header.php';
$id = $_GET['id'];
$customer = $database->get('customer', '*', ['id' => $id]);
?>

<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Edit Customer</h1>
    <form action="updateCustomer.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $customer['id']; ?>">
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" class="form-control" id="name" name="name" value="<?php echo $customer['name']; ?>" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" class="form-control" id="phone" name="phone" value="<?php echo $customer['phone']; ?>" required>
        </div>
        <div class="form-group">
            <label for="address">Address</label>
            <input type="text" class="form-control" id="address" name="address" value="<?php echo $customer['address']; ?>" required>
        </div>
        <div class="form-group">
            <label for="openingBalance">Opening Balance</label>
            <input type="number" class="form-control" id="openingBalance" name="openingBalance" value="<?php echo $customer['openingBalance']; ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Customer</button>
    </form>
</div>
<!-- /.container-fluid -->

<?php include 'footer.php'; ?>
