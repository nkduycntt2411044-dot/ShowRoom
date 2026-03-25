
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/users.css">
</head>
<body>
    <?php
$sql = "SELECT * FROM users";
$result = mysqli_query($conn,$sql);
?>
<div class="users-header">
    <h2>User Management</h2>
</div>
<table class="users-table">
<tr>
    <th>ID</th>
    <th>Username</th>
    <th>Email</th>
    <th>Role</th>
    <th>Action</th>
</tr>
<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['username']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['role']; ?></td>
<td>
<a class="btn-delete" onclick="openDeleteModal(<?php echo $row['id']; ?>)">
Delete
</a>
<?php if($row['role'] != 'admin'){ ?>
<a class="btn-admin" href="action/make_admin_action.php?id=<?php echo $row['id']; ?>">
Make Admin
</a>
<?php } ?>
</td>
</tr>
<?php } ?>
</table>

<!-- form canh bao -->
<div id="deleteModal" class="modal">
    <div class="modal-box">
        <h3>Delete User</h3>
        <p>Are you sure you want to delete this user?</p>
        <form action="action/delete_user_action.php">
            <input type="hidden" name="id" id="delete_id">
            <button type="summit" class="btn-delete" >Yes, Delete</button>
            <button type="button" onclick="closeModal()">Cancel</button>
        </form>
    </div>
</div>
<script>
    function openDeleteModal(id) {
        document.getElementById("deleteModal").style.display="flex";
        document.getElementById("delete_id").value=id;
    }
    function closeModal(){
    document.getElementById("deleteModal").style.display = "none";

}
</script>
</body>
</html>