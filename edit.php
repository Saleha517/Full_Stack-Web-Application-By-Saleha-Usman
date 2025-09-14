<?php
include ("db.php");

if (isset($_POST['submit'])) {
    $event_id   = $_POST['event_id'];
    $student_id = $_POST['student_id'];
    $issued_on  = $_POST['issued_on'];

    // File handling
    $image_name     = $_FILES['certificate_url']['name'];
    $image_tmp_name = $_FILES['certificate_url']['tmp_name'];
    $target_file    = "images/" . basename($image_name);

    if (move_uploaded_file($image_tmp_name, $target_file)) {
        $sql = "INSERT INTO certificates (event_id, student_id, certificate_url, issued_on) 
                VALUES ('$event_id', '$student_id', '$target_file', '$issued_on')";
if (mysqli_query($con, $sql)) {
        header("Location: readcertificate.php");}
        if (mysqli_query($con, $sql)) {
            echo " Certificate uploaded successfully!";
        } else {
            echo " Database Error: " . mysqli_error($con);
        }
    } else {
        echo "File upload failed!";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Certificates</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef2f3;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            margin: 40px auto;
            background-color: #fff;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        form {
            margin-bottom: 30px;
        }

        form input {
            padding: 10px;
            margin: 5px;
            width: calc(25% - 22px);
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        form button {
            padding: 10px 20px;
            background-color: #4CAF50;
            border: none;
            color: #fff;
            cursor: pointer;
            border-radius: 4px;
        }

        form button:hover {
            background-color: #45a049;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ccc;
            text-align: left;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        a {
            color: #007bff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            color: #777;
        }
    </style>
</head>
<body>
<?php
include("db.php");
$certificate_id = $_GET['certificate_id'];
echo $certificate_id;

$query = "SELECT * from certificates where certificate_id = $certificate_id";
$queryRun = mysqli_query($con , $query);
$fetch = mysqli_fetch_assoc($queryRun);?>
<div class="container">
    <h2>Add New Certificate</h2>
<form method="post" enctype="multipart/form-data">
        <input type="text" name="event_id" placeholder="Event ID" required>
        <input type="text" name="student_id" placeholder="Student ID" required>
        <input type="file" name="certificate_url" placeholder="Certificate URL" required>
        <input type="date" name="issued_on" required>
        <button type="submit" name ="submit">Add Certificate</button>
    </form>

    
</div>

</body>
</html>
