<?php
 $host ="localhost";
 $account = "root";
 $pass = "";
 $dbname = "Imala_website";

 $connect = mysqli_connect($host,$account,$pass,$dbname);
 if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}
// echo "Connected successfully";
?>