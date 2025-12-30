<?php 
    include 'dbConnection.php'; 
    if (isset($_GET['productID'])) { 
        $productID = $_GET['productID']; 

        // delete the product in the database 
        $deleteQuery = "DELETE FROM product WHERE ProductID = '$productID'"; 

        if (mysqli_query($databaseConnection, $deleteQuery)) { 
            echo "<script>alert('Product was Deleted successfully.')</script>"; 
            echo "<script>window.location.href = 'products.php';</script>"; 
            exit(); 
        } else { 
            echo "Error deleting a product: " . mysqli_error($databaseConnection); 
        }
    } else { 
        // Product not found, display an error message or redirect to an error page 
        echo "<script>alert('Product not found.')</script>"; 
        echo "<script>window.location.href = 'products.php';</script>"; 
        exit(); 
    }

mysqli_close($databaseConnection);
?>