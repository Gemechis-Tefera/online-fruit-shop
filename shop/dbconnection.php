<?php
 $databaseServer = 'localhost';
 $databaseUserName = 'root';
 $databasePassword = '';
 $database = 'shop';
 
 $databaseConnection = mysqli_connect(
 $databaseServer,
 $databaseUserName,
 $databasePassword,
 $database
 );
 if( ! $databaseConnection ){ // if failed to connect 
 die("Connection failed " . mysqli_connect_error());
 }
?>