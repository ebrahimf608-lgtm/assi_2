<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        header{
            height:90vh;
            background:url("img/header (1).png") no-repeat center center/cover;
            background-size:cover;
            background-position:center;
            background-repeat:no-repeat;
        }

        .overlay{
            width:100%;
            height:100%;
            background:rgba(0,0,0,.5);
            display:flex;
            justify-content:center;
            align-items:center;
            flex-direction:column;
        }

        .overlay h1{
            color:white;
            font-size:60px;
            font-weight:bold;
        }

        .overlay p{
            color:white;
            font-size:22px;
        }

    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">

        <a class="navbar-brand" href="index.php">My Store</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="products.php">All Products</a>
                </li>

                <li class="nav-item">

                    <?php
                    if(isset($_SESSION["email"])){
                        echo '<a class="nav-link" href="logout.php">Logout</a>';
                    }else{
                        echo '<a class="nav-link" href="account.php">Account</a>';
                    }
                    ?>

                </li>

            </ul>

        </div>

    </div>

</nav>

<header>

    <div class="overlay">

        <h1>Welcome To Our Store</h1>

        <?php
        if(isset($_SESSION["username"])){
            echo "<p>Hello, ".$_SESSION["username"]."</p>";
        }elseif(isset($_SESSION["email"])){
            echo "<p>Hello, ".$_SESSION["email"]."</p>";
        }
        ?>

    </div>

</header>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>