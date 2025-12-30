<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Add Product</title>
 <link rel="stylesheet" href="styles.css">
<!-- using navbar.css -->
 <link rel="stylesheet" href="navbar.css">

 <link rel="stylesheet" href="style.css"><style>
       table, td, th {
       border: 0px solid white;
       border-collapse: collapse;
       background-color: greenyellow;
}
</style>
</head>
<body bgcolor="skyblue">
	<?php include 'navbar.php'; ?>

 
 <form action="addProduct.php" method="POST">
 <label for="productName">Product Name:</label>
 <input type="text" id="productName" name="productName" required>
 
 <label for="productPrice">Price:</label>
 <input type="number" id="productPrice" name="productPrice" required>
 <button type="submit">Add Product</button>
 </form> 
 <br><br>
 <table >
<tr> <!-- star of a single row -->
<td> <img src="orange.jpg" height="350" width="600px";></td> <!-- column 1 -->
<td> <img src="orange.jpg" height="170" width="700px";></td> <!-- column 2 -->

</tr> <!-- end of a single row-->


</table>
</body>
</html>
<?php
include 'dbConnection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
 // Get the product details from the form request
 $productName = $_POST["productName"];
 $productPrice = $_POST["productPrice"];
 // Prepare the SQL query to insert a new product
 $query = "INSERT INTO product (ProductName, ProductPrice)
VALUES ('$productName', '$productPrice')";
 // Execute the query
 if (mysqli_query($databaseConnection, $query)) {
 echo "<script>alert('". $productName ." added successfully.')</script>";
 echo "<script>window.location.href = 'products.php';</script>";
 exit();
 } else {
 echo "Error adding product: " . mysqli_error($databaseConnection);
 }
}
mysqli_close($databaseConnection);
?>