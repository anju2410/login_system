<?php
$host="localhost";
$user="root";
$pass="";
$db="login_system";

$conn= new mysqli($host,$user,$pass,$db);
if(!$conn)
{
    die("Connection failed:". $conn->connect->error);
}

?>