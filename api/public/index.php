<?php
/*
* index.php
* -----------
* 
*/

# Backend dependancies
require __DIR__ ."/../../src/auth.php";
require __DIR__ ."/../../src/db.php";

header("Content-Type: application/json");

$method = $_SERVER["REQUEST_METHOD"];
$input = json_decode(get_file_contents("php://input"), true);

?>