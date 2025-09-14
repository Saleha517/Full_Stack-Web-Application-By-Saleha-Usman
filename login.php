<?php
session_start();
include('db.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Secure App</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-5">
            <div class="card shadow p-4">
                <h2 class="text-center mb-4">ADMIN LOGIN</h2>

                <form method="post" id="loginForm" novalidate>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" required minlength="6">
                    </div>

                    <button type="submit" name="btn_login" class="btn btn-primary w-100">LOGIN</button>
                </form>

                <?php
                if (isset($_POST['btn_login'])) {
                    $email = $_POST['email'];
                    $password = $_POST['password'];

                    // sirf admin user check karega
                    $query = "SELECT * FROM users 
                    inner join userdetails ON userdetails.user_id = users.user_id 
                    WHERE email='$email' AND password = '$password' AND Role = 'admin'";
                    $result = mysqli_query($con, $query);

                    if ($result) {
                        $user = mysqli_fetch_assoc($result);

                        if (mysqli_num_rows($result) > 0) {
                            $_SESSION['user'] = $user['full_name'];
                            $_SESSION['role'] = $user['Role'];

                            echo "<div class='alert alert-success mt-3'>Login successful! Welcome Admin, " . htmlspecialchars($user['full_name']) . ".</div>";
                            // redirect to dashboard
                            // header("Refresh:1; url=dashboard.php");
                        } else {
                            echo "<div class='alert alert-danger mt-3'>Invalid password.</div>";
                        }
                    } else {
                        echo "<div class='alert alert-danger mt-3'>Only admin can login or Email not found.</div>";
                    }
                }
                ?>

            </div>
        </div>
    </div>
</div>

</body>
</html>