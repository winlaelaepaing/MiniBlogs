<?php

try{
    $pdo=new PDO("mysql:host=localhost;dbname=blogs","root","");

}catch(PDOException $e){ 
    echo "PDO Errors -> ".$e;

}