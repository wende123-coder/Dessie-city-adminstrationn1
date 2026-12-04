<?php
// Connection to the "customer" database (vacancies, contact messages, scheduling)
$server = "localhost";
$user   = "root";
$pass   = "";

$con = new mysqli($server, $user, $pass, "customer");

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
