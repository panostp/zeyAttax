<?php
$host='localhost';
$username = "iee2019088";
$password = "kodikos23";

$conn = new mysqli($host, $username, $password, $dbname,null, '/home/student/iee/2019/iee2019088/mysql/run/mysql.sock');
if ($conn->connect_error)
   {
      die("Connection failed: " . $conn->connect_error);
   }
?>



