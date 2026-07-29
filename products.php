<?php

session_start();

if(!isset($_SESSION["email"])){
    header("Location: account.php");
    exit();
}

$products = [

    "Laptop" => [
        "price" => 35000,
        "image" => "img/1 (2).jpg",
        "description" => "HP Laptop"
    ],

    "Phone" => [
        "price" => 66000,
        "image" => "img/Iphone.jpg",
        "description" => "iPhone 15 pro"
    ],

    "Watch" => [
        "price" => 4000,
        "image" => "img/1 (6).jpg",
        "description" => "Smart Watch"
    ],

    "Camera" => [
        "price" => 25000,
        "image" => "img/1 (3).jpg",
        "description" => "Digital Camera"
    ],

    "Headphones" => [
        "price" => 1500,
        "image" => "img/1 (4).jpg",
        "description" => "Wireless Headphones"
    ],

    "Speaker" => [
        "price" => 900,
        "image" => "img/1(5).jpg",
        "description" => "Bluetooth Speaker"
    ]

];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Products</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="index.php">My Store</a>

<div>

<a class="btn btn-outline-light me-2" href="account.php">
Account
</a>

<a class="btn btn-danger" href="logout.php">
Logout
</a>

</div>

</div>

</nav>

<div class="container mt-4">

<!-- <h3 class="mb-4">
Welcome
]// echo isset($_SESSION["username"]) ? $_SESSION["username"] : $_SESSION["email"];
</h3> -->

<div class="row">

<?php foreach($products as $name => $product){ ?>

<div class="col-md-4 mb-4">

<div class="card h-100 shadow">

<img src="<?php echo $product["image"]; ?>" class="card-img-top" height="250">

<div class="card-body">

<h4><?php echo $name; ?></h4>

<p><?php echo $product["description"]; ?></p>

<h5 class="text-success">
<?php echo $product["price"]; ?> EGP
</h5>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>