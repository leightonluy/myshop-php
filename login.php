<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$database = "myshop";

$connection = new mysqli($servername, $username, $password, $database);

if ($connection->connect_error) {
    die('Connection failed: ' . $connection->connect_error);
}

$email = "";
$errorMessage = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST["email"];
    $password = $_POST["password"];

    do {
        if (empty($email) || empty($password)) {
            $errorMessage = "Email and password are required";
            break;
        }

        $stmt = $connection->prepare("SELECT id, first_name, last_name,email, password FROM users where email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 0) {
            $errorMessage = "Invalid email or password";
            break;
        }

        $row = $result->fetch_assoc();

        if (!password_verify($password, $row["password"])) {
            $errorMessage = "Invalid email or password";
            break;
        }

        $_SESSION["user_id"] = $row["id"];
        $_SESSION["user_first_name"] = $row["first_name"];
        $_SESSION["user_last_name"] = $row["last_name"];
        $_SESSION["user_email"] = $row["email"];

        header("location: /myshop/dashboard.php");
        exit;
    } while (false);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css'>
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3>Login</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        if (!empty($errorMessage)) {
                            echo "
                            <div class='alert alert-warning alert-dismissible fade show' role='alert'>
                                <strong>$errorMessage</strong>
                                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                            </div>
                            ";
                        }
                        ?>
                        <form method="post">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo $email; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        Don't have an account? <a href="/myshop/register.php">Register here</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>