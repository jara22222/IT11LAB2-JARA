<?php
require "db.php";
 if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $sql = "insert into users(username,password) values (?,?);"; 
        $stmt =$conn->prepare($sql);
        $stmt->bind_param('ss',$username,$password);

       if($stmt->execute()){
            
            header("Location: index.php");
       }else{
        echo "Eerror";
       }
     
    }


?>