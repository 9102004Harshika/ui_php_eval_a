<?php
session_start();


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
            <!-- place navbar here -->
        </header>
        <main>
       <nav
        class="navbar navbar-expand-sm navbar-light bg-light"
       >
        <div class="container">
            <a class="navbar-brand" href="#">Green Leaf</a>
            <button
                class="navbar-toggler d-lg-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#collapsibleNavId"
                aria-controls="collapsibleNavId"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="collapsibleNavId">
                <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="#" aria-current="page"
                            >

                            <span class="visually-hidden">(current)</span></a
                        >
                    </li>
                        <div
                            class="dropdown-menu"
                            aria-labelledby="dropdownId"
                        >
                            <a class="dropdown-item" href="#"
                                >Action 1</a
                            >
                            <a class="dropdown-item" href="#"
                                >Action 2</a
                            >
                        </div>
                    </li>
                </ul>
                <form class="d-flex my-2 my-lg-0">
                  <button  class="btn btn-outline-success my-2 my-sm-0" type="button">
                    Generate Pdf
                  </button>
                  <button class="btn btn-outline-success my-2 my-sm-0" type="button">
                    Generate Csv
                  </button>
                  <button class="btn btn-outline-success my-2 my-sm-0" type="button" >
                    <a href="addplant.php">Add plant</a>
                  </button>
                  <button class="btn btn-outline-success my-2 my-sm-0" type="button">
                    Logout
                  </button>
                </form>
            </div>
        </div>
        
       </nav>
        
      <div><h1>Hi, <?php echo $_SESSION["username"]?> Welcome to Green Leaf</h1></div>
      <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
        <ol class="carousel-indicators">
            <li
                data-bs-target="#carouselId"
                data-bs-slide-to="0"
                class="active"
                aria-current="true"
                aria-label="First slide"
            ></li>
            <li
                data-bs-target="#carouselId"
                data-bs-slide-to="1"
                aria-label="Second slide"
            ></li>
            <li
                data-bs-target="#carouselId"
                data-bs-slide-to="2"
                aria-label="Third slide"
            ></li>
        </ol>
        <div class="carousel-inner" role="listbox">
            <div class="carousel-item active">
                
            
           <div class="carousel-caption d-none d-md-block">
                            <h3>Indoor Plants</h3>
                           
                        </div>
            <img
                    src="pexels-daniel-frese-1055379.jpg"
                    class="w-100 d-block h-10"
                    alt="First slide"
                />
            </div>
            <div class="carousel-item">
                <img
                src="pexels-duy-le-duc-1257907900-24896551.jpg"
                class="w-100 d-block relative z-0 h-10"
                alt="Second slide"
                />
                <div class="carousel-caption d-none d-md-block">
                            <h3>Flowering Plants</h3>
                            
                        </div>
            </div>
            <div class="carousel-item">
               <div class="carousel-caption d-none d-md-block">
                            <h3>Outdoor Plants</h3>
                        
                        </div>
                <img
                    src="pexels-optical-chemist-340351297-31191509.jpg"
                    class="w-100 d-block h-10"
                    alt="Third slide"
                />
            </div>
        </div>
        <button
            class="carousel-control-prev"
            type="button"
            data-bs-target="#carouselId"
            data-bs-slide="prev"
        >
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button
            class="carousel-control-next"
            type="button"
            data-bs-target="#carouselId"
            data-bs-slide="next"
        >
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
      </div>

      <div>
     
      
           
        </div>
        

        </main>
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
