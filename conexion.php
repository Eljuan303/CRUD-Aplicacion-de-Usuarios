<?php

$server = "localhost";
$database = "aplicacion303_samir";
$user = "root";
$password = "";

$dsn = "mysql:host=$server;dbname=$database";

try{
$conn = new PDO($dsn, $user, $password );



}catch(PDOException $error) {

echo $error;

}


?>