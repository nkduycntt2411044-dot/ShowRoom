<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="assets/css/reviews.css">
</head>
<body>
    <?php 
$sql="SELECT r.*,u.username FROM
reviews r
JOIN users u ON r.user_id=u.id
ORDER BY r.created_at DESC";
$result = mysqli_query($conn,$sql);
?>
<div class="admin-reviews">
<?php if ($result && mysqli_num_rows($result)) { 
    while ($r = mysqli_fetch_assoc($result)) { ?>
        <div class="review-item">
            <div class="review-header">
                <strong><?php echo $r['username']; ?></strong>
                <span><?php echo date("d/m/Y H:i", strtotime($r['created_at'])); ?></span>
            </div>
            <div class="review-content">
                <?php echo $r['comment']; ?>
            </div>
            <div class="review-actions">
                <button onclick="openDeleteModal(<?php echo $r['id']; ?>)">
                    Xóa
                </button>
            </div>
        </div>
<?php } } else { ?>
    <p>Chưa có review</p>
<?php } ?>
</div>



<div id="deleteModal" class="modal">
    <div class="modal-box">
        <h3>Delete Review</h3>
        <p>Are you sure you want to delete this review?</p>
        <form action="action/delete_review_action.php">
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