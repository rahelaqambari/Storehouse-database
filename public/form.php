<?php 
include "rabit.php";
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
            <H1 class="text-center font-bold text-3xl"> Products Intery</H1>
            <input name ="id" placeholder ="ID" class =" py-4 border rounded-md focus:outline-0" type="number">
            <input name ="name" placeholder ="NAME" class =" py-4 border rounded-md focus:outline-0" type="text">
            <input name ="price" placeholder ="PRICE" class =" py-4 border rounded-md focus:outline-0" type="number">
            <input name ="amount" placeholder ="AMOUNT" class =" py-4 border rounded-md focus:outline-0" type="number">
           <div class=" text-center"> <button class = "px-5 py-2 bg-sky-700 rounded-md text-white hover:bg-green-700 transition-all duration-500 w-fit ">save</button></div>
        </form>
    </div>
    <?php 
    if($_SERVER["REQUEST_METHOD"]=== "POST"){
        $id = $_POST["id"];
        $name = $_POST["name"];
        $price = $_POST["price"];
        $amount = $_POST["amount"];

       $dastor ="INSERT INTO products (id,name,price,amount) values('$id','$name','$price','$amount')";
      
       if( $rabit->query($dastor)===true){
        echo "date entered";

       }
       else{
        echo "some thing went wrong"; 
       }
    
    }

    

    ?>
    
</body>
</html>