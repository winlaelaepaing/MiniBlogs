<?php

    require_once("../../db/connection.php");

    $product_id = $_GET['id'];

    // $query = "select image from product where id=?";
    // $res = $pdo->prepare($query);
    // $res->execute([$product_id]);

    // $imageName = $res->fetch(PDO::FETCH_ASSOC);
    // $imageName = $imageName['image'];


    $imageName = $_GET['oldImageName'];

    $deleteQuery = "delete from product where id=?";
    $deleteRes = $pdo->prepare($deleteQuery);
    $deleteRes->execute([$product_id]); // table delete

    unlink("../../image/$imageName"); // delete old image from project 

    header("Location:list.php");

