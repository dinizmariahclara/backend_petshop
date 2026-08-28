<?php

$host="localhost";
$dbname="petshop"; //A ÚNICA VARIÁVEL A SER TROCADA
$user="root";
$pass="";

try{
    $con = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
    http_response_code(500);
    echo_json_encode(["erro" => "Falha na conexão: ". $e->getMessage()]);
    exit;
}
?>