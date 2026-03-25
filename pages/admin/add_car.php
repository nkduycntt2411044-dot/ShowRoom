<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Car</title>
 <link rel="stylesheet" href="assets/css/add_car.css">
<style>
</style>
</head>
<body>
<div class="container">
<h2>Add New Car</h2>
<form action="action/add_car_action.php" method="POST" enctype="multipart/form-data">
<label>Car Name</label>
<input type="text" name="name">
<label>Year</label>
<input type="number" name="year">
<label>Seats</label>
<input type="number" name="seats">
<label>Fuel</label>
<select name="fuel">
<option value="Gasoline">Gasoline</option>
<option value="Hybrid">Hybrid</option>
<option value="Electric">Electric</option>
<option value="Diesel">Diesel</option>
</select>
<label>Price</label>
<input type="number" name="price">
<label>Engine</label>
<input type="text" name="engine">
<label>Horsepower</label>
<input type="number" name="horsepower">
<label>Transmission</label>
<select name="transmission">
<option value="Automatic">Automatic</option>
<option value="Manual">Manual</option>
</select>
<label>Mileage</label>
<input type="text" name="mileage">
<label>Color</label>
<input type="text" name="color">
<label>Featured</label>
<select name="featured">
<option value="0">No</option>
<option value="1">Yes</option>
</select>
<label>Car Image</label>
<input type="file" name="image">
<label>Description</label>
<textarea name="description"></textarea>
<button type="submit">Add Car</button>
</form>
</div>



</script>
</body>
</html>