<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
       <link rel="stylesheet" href="assets/css/cars.css">
</head>
<body>
    <?php
$sql = "SELECT * FROM cars";
$result = mysqli_query($conn,$sql);
?>

<div class="cars-header">
    <div>
        <h2>Cars Management</h2>
        <p>Manage all cars in the showroom</p>
    </div>
    <a href="index.php?page=admin&admin_page=add_car" class="btn-add">
        + Add New Car
    </a>
</div>
<table class="cars-table">
<tr>
    <th>Image</th>
    <th>Name</th>
    <th>Year</th>
    <th>Seats</th>
    <th>Fuel</th>
    <th>Price</th>
    <th>Featured</th>
    <th>Action</th>
</tr>
<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
<td>
<img src="assets/images/featuredcars/<?php echo $row['image']; ?>" width="70">
</td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['year']; ?></td>
<td><?php echo $row['seats']; ?></td>
<td><?php echo $row['fuel']; ?></td>
<td>$<?php echo $row['price']; ?></td>
<td>
<?php 
if($row['featured']==1){
    echo "Yes";
}else{
    echo "No";
}
?>
</td>
<td>
<a href="index.php?page=admin&admin_page=edit_car&id=<?php echo $row['id']; ?>" class="btn-edit">
Edit
</a>
<button class="btn-delete" onclick="openDeleteModal(<?php echo $row['id']; ?>)">
Delete
</button>
</td>
</tr>
<?php } ?>
</table>


<div id="deleteModal" class="modal">
    <div class="modal-box">
        <h3>Delete Car</h3>
        <p>Are you sure about that??</p>
        <form action="action/delete_car_action.php">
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