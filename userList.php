<?php
include 'auth.php';
redirectIfNotAdmin(); // Ensure only admin can access this page
include 'header.php';
?>
<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-gray-800">User List</h1>
        <a href="addUser.php" class="btn btn-primary">Add User</a>
    </div>
    <!-- DataTable -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">User Data</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Name</th>
                            <th>Mobile</th>
                            <th>Permission</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch user data from the database
                        $users = $database->select('user', [
                            'id',
                            'username',
                            'name',
                            'mobile',
                            'permission'
                        ]);
                        foreach ($users as $user) {
                            echo "<tr>
                                <td>{$user['username']}</td>
                                <td>{$user['name']}</td>
                                <td>{$user['mobile']}</td>
                                <td>" . ($user['permission'] ? 'Admin' : 'Operator') . "</td>
                                <td>
                                    <a href='editUser.php?id={$user['id']}' class='btn btn-warning btn-sm'>Edit</a>
                                    <a href='deleteUser.php?id={$user['id']}' class='btn btn-danger btn-sm delete-confirm'>Delete</a>
                                </td>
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
            if (confirm('Are you sure you want to delete this user?')) {
                window.location.href = $(this).attr('href');
            }
        });
    });
</script>

<?php include 'footer.php'; ?>
