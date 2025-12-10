<?php
require "db.php";
session_start();
 if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $sql = "select id from users where username = (?) and password = (?);"; 
        $stmt =$conn->prepare($sql);
        $stmt->bind_param('ss',$username,$password);

       if($stmt->execute()){
          $result = $stmt->get_result();
            if($result){
                    while($row = $result->fetch_assoc()){
                    $_SESSION['user_id'] = $row['id'];
                    header("Location: main.php");
                }
            }
                
         
       }else{
        echo "Eerror";
       }
     
    }


?>