<DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <link rel="stylesheet" href="navbar.css">
<link rel="stylesheet" href="styles.css">
<link rel="stylesheet" href="style.css">

<!-- using navbar.css -->
 <link rel="stylesheet" href="navbar.css">
 <title>Shop</title>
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
<body>
 <?php 
 include 'navbar.php';
 include 'deleteScript.js';
 ?>

 <a class="add-link" href="addProduct.php">Add New Product</a>
 <form action="searchproduct.php" method="POST">
 <label for="search">Search Product:</label>
 <input type="text" id="search" name="search">
 <button type="submit">Search</button>
 </form>
 </body>
</html>
<?php
echo"<br>";
include 'dbconnection.php';
include 'deleteScript.js';
//includ 'deleteScript.js';
// Check if the search form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
 // Get the search query from the form
 $searchQuery = $_POST["search"];
 // Construct the SQL query with a WHERE clause for searching the products
 $query = "SELECT * FROM product WHERE ProductName LIKE '%$searchQuery%'";
 // Execute the query
 $result = mysqli_query($databaseConnection, $query);
if(mysqli_num_rows($result) > 0){
 //table headers
 echo "<table>";
 echo "<tr>
<th>Product ID</th>
<th>Product Name</th>
<th>Price</th>
<th>Action</th>
 </tr>";
 
 // Loop through each product
 while($row = mysqli_fetch_assoc($result)){
 $productID = $row['ProductID'];
 $productName = $row['ProductName'];
 $productPrice = $row['ProductPrice'];
 // table row
 echo "<tr>";
 echo "<td>" . $productID . "</td>";
 echo "<td>" . $productName . "</td>";
 echo "<td>" . $productPrice . "</td>";
 echo "<td>
 <a href='editProduct.php?productID=$productID'>Edit</a> |
      <button onclick='confirmDelete($productID);'>Delete</button> 
 </td>";
 echo "</tr>";
 }
 // end of table
 // end of table
 echo "</table>";
 }
}
?>