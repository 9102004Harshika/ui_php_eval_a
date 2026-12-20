


 <?php
session_start();
include "db.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $pass = $_POST["pass"];
    $sql = $conn->prepare("select name,password from user where email=?");
    $sql->bind_param('s', $email);
    $sql->execute();
    $sql->store_result();
    $sql->bind_result($username, $password);
    echo $password;
    if ($sql->fetch()) {
        header("Location:home.php");
        $_SESSION["username"] = $username;
    } else {
        echo "Invalid Credentials";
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
         <label for="email">Email</label>
         <input type="email" name="email" id="">
         <br>
     <label for="password">Password</label>
         <input type="password" name="pass" id="">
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
