<?php
include "rabit.php";


if(isset($_GET['id'])){
    $id= $_GET['id'];
    $dastor ="DELETE FROM products WHERE id=".$id;

    if($rabit->query($dastor)===true){
        header("location:read.php");
    }
    else{
        header("location:read.php");
    }
}


?>