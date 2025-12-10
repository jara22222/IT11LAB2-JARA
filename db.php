<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "jarait11";

// Create connection
$conn = new mysqli($servername, $username, $password,$dbname);

// Check connection
if ($conn) {
   echo "Connected successfully";
}else{
   
    die("Connection failed: " . $conn->connect_error);
}

?>