<?php
include "rabit.php";
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $dastor ="SELECT * FROM products WHERE id='$id'";
     $natija = $rabit->query($dastor);
     $row= $natija->fetch_assoc();

}
if($_SERVER['REQUEST_METHOD']==="POST"){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $amount = $_POST['amount'];
    $dastor ="UPDATE products SET id ='$id', name ='$name', price ='$price', amount='$amount' WHERE id='$id'";
   if( $rabit->query($dastor)===true){
    header("location:read.php");

   }
   else{
    header("location:read.php");
   }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../src/output.css">
</head>
<body>
       <div class ="w-full h-screen flex justify-center items-center">
        <form action = <?php echo $_SERVER["PHP_SELF"]; ?> method="post"  class = "w-1/2 p-4 border flex flex-col rounded-b-md shadow-2xl shadow-black gap-1.5">
            <H1 class="text-center font-bold text-3xl">Upadte </H1>
            <input value ="<?php echo $row['id'] ?>"  name ="id" placeholder ="ID" class =" py-4 border rounded-md focus:outline-0" type="number">
            <input value ="<?php echo $row['name'] ?>"  name ="name" placeholder ="NAME" class =" py-4 border rounded-md focus:outline-0" type="text">
            <input value ="<?php echo $row['price'] ?>" name ="price" placeholder ="PRICE" class =" py-4 border rounded-md focus:outline-0" type="number">
            <input name ="amount" placeholder ="AMOUNT" class =" py-4 border rounded-md focus:outline-0" type="number">
           <div value ="<?php echo $row['amount'] ?>" class=" text-center"> <button class = "px-5 py-2 bg-sky-700 rounded-md text-white hover:bg-green-700 transition-all duration-500 w-fit ">save</button></div>
        </form>
    </div>
</body>
</html>