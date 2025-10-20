<?php
include "rabit.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../src/output.css">
</head>
<body>
  <H1 class ="h-24 w-full p-4 bg-cyan-400 text-white text-center font-bold flex items-center justify-center text-3xl"> PRODUCT LIST</H1>
  <?php 
  $dastor = "SELECT * FROM products";
  $natija = $rabit->query($dastor);
  if($natija->num_rows >0){
    echo "<table class='w-[80%] border bg-gray-200 text-center ml-24 mt-14' >";
    echo "<tr class=''>";
    echo "<th class='border'>ID</th>";
    echo "<th class='border'>NAME</th>";
    echo "<th class='border'>PRICE</th>";
    echo "<th class='border'>AMOUNT</th>";
    echo "<th class='border'>Delete</th>";
    echo "<th class='border'>Update</th>";
    echo "</tr>";
    while ($radif = $natija->fetch_assoc()){
       echo "<tr>";
        echo "<td class='border'>". $radif['id']."</td>";
        echo "<td class='border'>". $radif['name']."</td>";
        echo "<td class='border'>". $radif['price']."</td>";
        echo "<td class='border'>". $radif['amount']."</td>";
        echo "<td class='border'> <a href='Delete.php?id=".$radif['id']."'>Delete</a></td>";
        echo "<td class='border'> <a href='Update.php?id=".$radif['id']."'>Update</a></td>";
        echo "</tr>";

    }
    echo "</table>";
  } 




  ?>
    
</body>
</html>