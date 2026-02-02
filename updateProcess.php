<?php

if( isset($_POST['create-btn']) ){

    if( $nameStatus && $priceStatus && $descriptionStatus && $categoryStatus){
        
        if($_FILES['image']['name'] != ""){
            // delete old pic and then store new pics

            $oldPics =  $product['image'];
            unlink("../../image/$oldPics"); // delete old pics

            $imageName = uniqid() . $_FILES['image']['name'];
            $tmpName = $_FILES['image']['tmp_name'];
            $targetFile = "../../image/" . $imageName ;
            move_uploaded_file($tmpName , $targetFile); // store new photo in project 

            $update_query = "update product set name=? , price=? , image=? , description=? , category_id=? where id=?";
            $update_res = $pdo->prepare($update_query);
            $update_res->execute([$_POST['name'],$_POST['price'],$imageName,$_POST['description'],$_POST['categoryId'],$_GET['id']]);

        }else{
            $update_query = "update product set name=? , price=? , description=? , category_id=? where id=?";
            $update_res = $pdo->prepare($update_query);
            $update_res->execute([$_POST['name'],$_POST['price'],$_POST['description'],$_POST['categoryId'],$_GET['id']]);
        }

        header("Location:list.php");

    }
}