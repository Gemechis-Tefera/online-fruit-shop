 <?php 
 include 'dbconnection.php';
 // Check if the product ID is provided in the URL
 if (isset($_GET['productID']))
        {
          $productID = $_GET['productID'];
 // Retrieve the product details from the database
 // based on the provided product ID
 $query = "SELECT * FROM product WHERE product_ID = '$productID'";
 $result = mysqli_query($databaseConnection, $query);
 $row = mysqli_fetch_assoc($result);
 // Check if the product exists
 if ($row) {
 $productName = $row['product_name'];
 $productPrice = $row['Product_price'];
 }else{
 echo "<script>alert('No Product Found.')</script>";
 echo "<script>window.location.href = 'products.php';</script>";
 exit();
 }
 }
 ?>