<?php

session_start();

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // الحالة الأولى (Login)
    if (isset($_POST["login"])) {

        $email = trim($_POST["email"]);
        $password = trim($_POST["password"]);

        // Validation

        if (empty($email)) {
            $errors["email"] = "Email is required";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Invalid email";
        }

        if (empty($password)) {
            $errors["password"] = "Password is required";
        } elseif (strlen($password) < 6) {
            $errors["password"] = "Password must be at least 6 characters";
        }

        // لو مفيش Errors

        if (empty($errors)) {

            $_SESSION["email"] = $email;
            $_SESSION["password"] = $password;

            header("Location: products.php");
            exit();

        }

    }

    // الحالة الثانية (Profile)

    if (isset($_POST["profile"])) {

        $username = trim($_POST["username"]);
        $password = trim($_POST["password"]);
        $email = trim($_POST["email"]);
        $phone = trim($_POST["phone"]);
        $facebook = trim($_POST["facebook"]);
        $twitter = trim($_POST["twitter"]);
        $instagram = trim($_POST["instagram"]);

        // Username

        if (empty($username)) {
            $errors["username"] = "Username is required";
        }

        // Password

        if (empty($password)) {
            $errors["password"] = "Password is required";
        } elseif (strlen($password) < 6) {
            $errors["password"] = "Password must be at least 6 characters";
        }

        // Email

        if (empty($email)) {
            $errors["email"] = "Email is required";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Invalid Email";
        }

        // Phone

        if (empty($phone)) {
            $errors["phone"] = "Phone is required";
        } elseif (!preg_match("/^01[0-9]{9}$/", $phone)) {
            $errors["phone"] = "Invalid phone number";
        }

        // Facebook

        if (empty($facebook)) {
            $errors["facebook"] = "Facebook URL is required";
        } elseif (!filter_var($facebook, FILTER_VALIDATE_URL)) {
            $errors["facebook"] = "Invalid Facebook URL";
        }

        // Twitter

        if (empty($twitter)) {
            $errors["twitter"] = "Twitter URL is required";
        } elseif (!filter_var($twitter, FILTER_VALIDATE_URL)) {
            $errors["twitter"] = "Invalid Twitter URL";
        }

        // Instagram

        if (empty($instagram)) {
            $errors["instagram"] = "Instagram URL is required";
        } elseif (!filter_var($instagram, FILTER_VALIDATE_URL)) {
            $errors["instagram"] = "Invalid Instagram URL";
        }

        // تخزين البيانات في Session

        if (empty($errors)) {

            $_SESSION["username"] = $username;
            $_SESSION["password"] = $password;
            $_SESSION["email"] = $email;
            $_SESSION["phone"] = $phone;
            $_SESSION["facebook"] = $facebook;
            $_SESSION["twitter"] = $twitter;
            $_SESSION["instagram"] = $instagram;

            header("Location: index.php");
            exit();

        }

    }

}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">

        <a class="navbar-brand" href="index.php">My Store</a>

        <ul class="navbar-nav ms-auto">

            <li class="nav-item">
                <a class="nav-link" href="index.php">Home</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="products.php">All Products</a>
            </li>

            <li class="nav-item">
                <a class="nav-link active" href="account.php">Account</a>
            </li>

        </ul>

    </div>

</nav>

<div class="container mt-5">

<?php if(!isset($_SESSION["email"])) { ?>

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card">

<div class="card-header">
<h3>Login</h3>
</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>Email</label>

<input type="email" name="email" class="form-control">

<small class="text-danger">
<?php echo $errors["email"] ?? ""; ?>
</small>

</div>

<div class="mb-3">

<label>Password</label>

<input type="password" name="password" class="form-control">

<small class="text-danger">
<?php echo $errors["password"] ?? ""; ?>
</small>

</div>

<button class="btn btn-primary w-100" name="login">

Login

</button>

</form>

</div>

</div>

</div>

</div>

<?php } else { ?>

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card">

<div class="card-header">

<h3>Complete Your Profile</h3>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>Username</label>

<input type="text" name="username" class="form-control">

<small class="text-danger">
<?= $errors["username"] ?? "" ?>
</small>

</div>

<div class="mb-3">

<label>Password</label>

<input type="password" name="password" class="form-control">

<small class="text-danger">
<?= $errors["password"] ?? "" ?>
</small>

</div>

<div class="mb-3">

<label>Email</label>

<input type="email" name="email" class="form-control" value="<?php echo $_SESSION["email"]; ?>">

<small class="text-danger">
<?= $errors["email"] ?? "" ?>
</small>

</div>

<div class="mb-3">

<label>Phone Number</label>

<input type="text" name="phone" class="form-control">

<small class="text-danger">
<?= $errors["phone"] ?? "" ?>
</small>

</div>

<div class="mb-3">

<label>Facebook URL</label>

<input type="text" name="facebook" class="form-control">

<small class="text-danger">
<?= $errors["facebook"] ?? "" ?>
</small>

</div>

<div class="mb-3">

<label>Twitter URL</label>

<input type="text" name="twitter" class="form-control">

<small class="text-danger">
<?= $errors["twitter"] ?? "" ?>
</small>

</div>

<div class="mb-3">

<label>Instagram URL</label>

<input type="text" name="instagram" class="form-control">

<small class="text-danger">
<?= $errors["instagram"] ?? "" ?>
</small>

</div>

<button class="btn btn-success w-100" name="profile">

Save Profile

</button>

</form>

</div>

</div>

</div>

</div>

<?php } ?>

</div>

</body>

</html>