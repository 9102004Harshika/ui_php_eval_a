 <?php
 include "db.php";
 if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name=$_POST["name"];
    $plant=$_POST["plant"];
    $category=$_POST["category"];
    $date=$_POST["date"];
    $price=$_POST["price"];
    $quantity=$_POST["quantity"];
    $sunlight=$_POST["sunlight"];
    $watering=$_POST["watering"];
    $email=$_POST["email"];
    $sql=$conn->prepare("insert into plants values(?,?,?,?,?,?,?,?,?)");
    $sql->bind_param("sssdsssss",$name,$plant,$category,$date,$price,$quantity,$sunlight,$watering,$email);
    if($sql->execute()){
        echo "Plan Created";
        header("location:home.php",true,303);
        exit;
    }else{
        echo "Invalid Field Variables";
    }
 }


?>




<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
         <h1 align="center">ADD PLANT Page</h1>
        <div
            class="container"
        >
        <form method="post">
        <label for="name">NAME</label>
         <input type="text" name="name" id="">
         <br>
         <label for="email">PLANT NAME</label>
         <input type="text" name="plant" id="">
         <br>
         <label for="phone">Category</label>
         <input type="text" name="category" id="">
         <br>
         <label for="date">Added</label>
         <input type="date" name="date" id="">
         <br>
         <label for ="address">Selling price</label>
         <input type="text" name="price" id="">
         <br>
          <label for ="city">Quantity</label>
         <input type="text" name="quantity" id="">
         <br>
          <label for ="city">Sunlight Requriement</label>
         <input type="text" name="sunlight" id="">
         <br>
          <label for ="address">Watering Requirements</label>
         <input type="text" name="watering" id="">
    <br>
          <label for ="city">Email</label>
         <input type="email" name="email" id="">
         <br>

        
        

           <button type="submit">Submit</button>
        </form> 
        
        </div>
        
        </header>
        <main></main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
