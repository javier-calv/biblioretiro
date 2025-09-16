<?php
$conn= new mysqli("127.0.0.1", "root" , "" , "biblioretiro");

if ($conn->connect_errno){
    echo "Fallo al conectar:)".  $conn->connect_errno . ")" . $conn->connect_error;
}

?>