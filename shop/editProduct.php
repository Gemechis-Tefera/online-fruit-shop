<DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Shop</title>
 <link rel="stylesheet" href="navbar.css">
 <link rel="stylesheet" href="styles.css">
 <link rel="stylesheet" href="style.css">

<!-- using navbar.css -->
 <link rel="stylesheet" href="navbar.css">
 
<style>
       table, td, th {
       border: 0px solid white;
       border-collapse: collapse;
       background-color: greenyellow;
}
</style>
</head>
<body bgcolor="skyblue">

<MARQUEE><center><h1 style ="color:Green;font-size:35px;background-color: pink;">ORDER THE PRODUCT YOU WANT TO BUY. WE BRING IT NEAR YOUR HOME.</h1>
</center></MARQUEE>
 
 <center><h1>Edit Product</h1></center>
 <?php
 include 'dbConnection.php';
 include 'navbar.php'; 
 // Check if the product ID is provided in the URL
 if (isset($_GET['productID'])) {
 $productID = $_GET['productID'];
 // Retrieve the product details from the database
 // based on the provided product ID
 $query = "SELECT * FROM product WHERE ProductID = '$productID'";
 $result = mysqli_query($databaseConnection, $query);
 $row = mysqli_fetch_assoc($result);
 // Check if the product exists
 if ($row) {
 $productName = $row['ProductName'];
 $productPrice = $row['ProductPrice'];
 }else{
 echo "<script>alert('No Product Found.')</script>";
 echo "<script>window.location.href = 'products.php';</script>";
 exit();
 }
 }
 ?>
 <form action="updateProduct.php" method="POST">
 <label for="productName">Product Name:</label>
 <input type="text" id="productName" name="productName"
value="<?php echo $productName; ?>"
 required>
 
 <label for="productPrice">Price:</label>
 <input type="number" id="productPrice" name="productPrice"
value="<?php echo $productPrice; ?>" required>
 <input type="hidden" name="productID"
value="<?php echo $productID;?>"
 >
<!--the productID will be submitted as part of the form, but it is hidden -->
 <button type="submit">Update Product</button>
 </form>
</body>
</html>