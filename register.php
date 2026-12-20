 <?php
 include "db.php";
 if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name=$_POST["name"];
    $email=$_POST["email"];
    $pass=password_hash($_POST["pass"],PASSWORD_DEFAULT);
    $phone=$_POST["phone"];
    $date=$_POST["date"];
    $address=$_POST["address"];
    $city=$_POST["city"];
    $account="customer";
    $contact="phone";
    $sql=$conn->prepare("insert into user values(?,?,?,?,?,?,?,?,?)");
    $sql->bind_param("ssssdssss",$name,$email,$pass,$phone,$date,$address,$city,$account,$contact);
    if($sql->execute()){
        header("location:login.php",true,303);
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
         <h1 align="center">Registration Page</h1>
        <div
            class="container"
        >
        <form method="post">
        <label for="name">Name</label>
         <input type="text" name="name" id="">
         <br>
         <label for="email">Email</label>
         <input type="email" name="email" id="">
         <br>
     <label for="password">Password</label>
         <input type="password" name="pass" id="">
         <br>
         <label for="phone">Phone</label>
         <input type="tel" name="phone" id="">
         <br>
         <label for="date">Date of Birth</label>
         <input type="date" name="date" id="">
         <br>
         <label for ="address">Address</label>
         <textarea name="address" id=""></textarea>
         <br>
          <label for ="city">city</label>
         <textarea name="city" id=""></textarea>
         <br>
         <label for="account">Account</label>
         <div class="dropdown" name="account[]" >
                 <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false" >
                 Choose Account Type
                 </button>
         
                 <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                     <li><a href="#" class="dropdown-item">Customer</a></li>
                     <li><a href="#" class="dropdown-item">Staff</a></li>
                 </ul>
             </div>
           <br>
        
            <label for="account">Contact</label>
         <div class="dropdown" name="contact[]" >
                 <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false" >
                 Choose Contact Type
                 </button>
         
                 <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                     <li><a href="#" class="dropdown-item" >Email</a></li>
                     <li><a href="#" class="dropdown-item">Phone</a></li>
                      <li><a href="#" class="dropdown-item">Sms</a></li>
                 </ul>
             </div>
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
