<?php
 include 'dbConnection.php';
 // Handle the form submission for updating the product details
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 $newProductName = $_POST['productName'];
 $newProductPrice = $_POST['productPrice'];
 $productID = $_POST['productID'];
 // Update the product details in the database
 $updateQuery = "UPDATE product SET
ProductName = '$newProductName',
ProductPrice = '$newProductPrice'
WHERE ProductID = '$productID'";
 if (mysqli_query($databaseConnection, $updateQuery)) {
 echo "<script>alert('Product updated successfully.')</script>";
 echo "<script>window.location.href = 'products.php';</script>";
 exit();
 } else {
 echo "Error updating product: " . mysqli_error($databaseConnection);
 }
 } else {
 // Product not found, display an error message or redirect to an error page
 echo "<script>alert('Product not found.')</script>";
 echo "<script>window.location.href = 'products.php';</script>";
 exit();
}
mysqli_close($databaseConnection);
?>