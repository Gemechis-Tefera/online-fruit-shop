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

<center><h1 style ="color:Green;font-size:45px;background-color: pink;">Welcome to our shop</h1></center>

 <!--include navbar.php-->
 <?php
  include 'navbar.php'; 
  ?><br><br>
  <a class="add-link" href="home.php"> Visit our website</a>
  <br><br>
 <table >
<tr> <!-- star of a single row -->
<td> <img src="orange.jpg" height="310" width="600px";></td> <!-- column 1 -->
<td> <img src="orange.jpg" height="170" width="700px";></td> <!-- column 2 -->

</tr> <!-- end of a single row-->


</table>

</body>
</html>