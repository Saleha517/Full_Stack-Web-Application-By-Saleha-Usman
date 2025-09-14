<?php
include "db.php";
echo "$_GET users['certificate_id']";

$user_id = $_GET['certificate_id'];
$query = "DELETE from certificates where certificate_id = $certificate_id";
$queryRun = mysqli_query($con,$query);

header("Location:readcertifictes.php");

?>