<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("location: /myshop/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css'>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/myshop/dashboard.php">My Shop</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/myshop/index.php">Clients</a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link">Welcome, <?php echo $_SESSION["user_first_name"] . " " . $_SESSION["user_last_name"]; ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/myshop/logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <h2>Welcome to My Shop Dashboard</h2>
                <p>Hello, <?php echo $_SESSION["user_first_name"] . " " . $_SESSION["user_last_name"]; ?>!</p>
                <p>Email: <?php echo $_SESSION["user_email"]; ?></p>
                <hr>
                <div class="alert alert-info">
                    You are logged in. Use the navigation menu to access the client management system.
                </div>
                <a href="/myshop/index.php" class="btn btn-primary">Go to Clients</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>