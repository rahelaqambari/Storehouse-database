<?php
include "rabit.php";
$order = "CREATE TABLE products(id INT PRIMARY KEY,name VARCHAR(50),price INT NOT NULL,amount INT)";
$rabit->query($order)
?>