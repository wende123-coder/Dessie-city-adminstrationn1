<?php
// Public site database connection
// This connects to the customer database
$server="localhost";
$user="root";
$pass ="";
$con= new mysqli($server, $user, $pass, "customer");
if($con->connect_error){
    die("Connection Error: " . htmlspecialchars($con->connect_error));
}
?>
