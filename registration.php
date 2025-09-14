<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="style.css" rel = "stylesheet">
</head>
<body>
    <?php
    include('header.php');?>
<section class="container">
    <div class="row justify-content-center">
        <div class="col-6">
            <form method="post">
                <h1>Registration </h1>
                <input type="email" placeholder="Enter your email" class="form-control mb-3" name="email" required>
                 <span><?php if(isset($error['email'])) { echo $error['email'];}?></span>
                <input type="password" placeholder="Enter your Password" class="form-control mb-3" name="password" required>
                <select input type="text" requiredd placeholder="Enter your Role" class="form-control mb-3" name="role" required> 
                <option value="">Enter your Role</option>
                <option value="admin">admin</option>
                <option value="participant"> participant</option>   
                <option value="organizer">organizer</option>      
                </select>
                <input type="text" placeholder="Full Name" class="form-control mb-3" name="name">
                <input type="text" placeholder="Department" class="form-control mb-3" name="department">
                <input type="text" placeholder="Enrollment Number" class="form-control mb-3" name="enroll">
                <input type="number" placeholder="phone" class="form-control mb-3" name="phone">
                
                <button class="btn btn-info w-100" name="btn_create">Register</button>
            </form>
        </div>
    </div>
</section>
</body>
</html>

<?php

$host = "localhost";
$dbname = "contactus";
$username = "root";
$password = "";

$con=mysqli_connect('localhost','root','','contactus');


if(isset($_POST['btn_create'])){
     $error = array();
 
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $name = $_POST['name'];
    $enroll = $_POST['enroll'];
    $department = $_POST['department'];
    $phone = $_POST['phone'];



    if (empty($email)) {
    $error['email'] = "please enter your email"; 
        
    }

if(!empty($email)){

    $query = "INSERT into users(email,password ,role ) values ('$email' , '$password' , '$role')";

    $queryRun = mysqli_query($con , $query); 

    $user_id = mysqli_insert_id($con);
    $queryUser = "INSERT INTO userdetails(user_id,	full_name	,mobile	,department,enrollment_no) values 
    ($user_id, '$name' ,'$enroll' ,'$department','$phone')";

    $queryRun = mysqli_query($con, $queryUser);
    if($queryRun){
        echo "<script>alert('User Register Successfully')</script>";
    }

}}

echo "<br>";
echo "<br>";

//SELECT * FROM `users` inner join userdetails ON userdetails.user_id = users.user_id;

?>

<footer class="site-footer">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <figure class="footer-logo">
                        <a href="#"><img src="images/logo.png" alt="logo"></a>
                    </figure>

                    <nav class="footer-navigation">
                        <ul class="flex flex-wrap justify-content-center align-items-center">
                            <li><a href="#">Home</a></li>
                            <li><a href="#">About us</a></li>
                            <li><a href="#">Events</a></li>
                            <li><a href="#">News</a></li>
                            <li><a href="#">Contact</a></li>
                        </ul>
                    </nav>

                    <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                    Copyright &copy;
                    <script>document.write(new Date().getFullYear());</script> All rights reserved | This template is
                    made with <i class="fa fa-heart-o" aria-hidden="true"></i> by <a href="https://colorlib.com"
                        target="_blank">Colorlib</a>
                    <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->

                    <div class="footer-social">
                        <ul class="flex flex-wrap justify-content-center align-items-center">
                            <li><a href="https://www.pinterest.com/"><i class="fa fa-pinterest"></i></a></li>
                            <li><a href="https://pk.linkedin.com/"><i class="fa fa-linkedin"></i></a></li>
                            <li><a href="https://www.instagram.com/"><i class="fa fa-instagram"></i></a></li>
                            <li><a href="https://www.facebook.com/"><i class="fa fa-facebook"></i></a></li>
                            <li><a href="https://x.com/"><i class="fa fa-twitter"></i></a></li>
                        </ul>
                    </div>

                    
                </div>
            </div>
        </div>
    </footer>