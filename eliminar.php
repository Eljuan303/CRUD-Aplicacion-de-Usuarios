<?php


require_once('conexion.php');

$ID = $_GET['ID'];

if($ID) {

$query = $conn->prepare("DELETE FROM usuarios WHERE ID = :ID");

$query->bindParam(':ID', $ID);
$query->execute ();

header ('Location: index.php');

exit;

}

?>