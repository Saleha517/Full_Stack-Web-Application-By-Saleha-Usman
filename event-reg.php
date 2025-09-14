<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Event Registration</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      text-align: center;
      background: #f9f9f9;
    }
    .modal {
      display: none;
      position: fixed;
      z-index: 1;
      left: 0; top: 0;
      width: 100%; height: 100%;
      background-color: rgba(0,0,0,0.6);
      padding-top: 60px;
    }
    .modal-content {
      background: #fff;
      margin: auto;
      padding: 20px;
      border-radius: 12px;
      width: 35%;
      box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }
    input, select {
      width: 90%;
      padding: 10px;
      margin: 10px 0;
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    button {
      padding: 10px 20px;
      border: none;
      background: rgb(163, 74, 193);
      color: white;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
    }
    button:hover {
      background: rgb(140, 60, 170);
    }
  </style>
</head>
<body>

<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "contactus"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $event_id = $_POST['event_id'];
    $student_id = $_POST['student_id'];
    $status = $_POST['status'];
    $registered_on = date("Y-m-d H:i:s");

    $sql = "INSERT INTO registrations (event_id, student_id, registered_on, status) 
            VALUES ('$event_id', '$student_id', '$registered_on', '$status')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert(' Registration Successful!');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>

 <button id="openFormBtn">Regisation</button>


 <div id="registrationForm" class="modal">
   <div class="modal-content">
     <span id="closeBtn" style="float:right;cursor:pointer">&times;</span>
          <h3>Register for Event</h3>
     <form action="event-reg.php" method="POST">
       <input type="number" name="event_id" placeholder="Enter Event ID" required><br>
      <input type="number" name="student_id" placeholder="Enter Student ID" required><br>
      <select name="status" required>
        <option value="confirmed">Confirmed</option>
        <option value="waitlist">Waitlist</option>
       <option value="cancelled">Cancelled<option>
    </select><br>
      <button type="submit">Submit Registration</button>
    </form>
</div>

</div>

<script>
  let modal = document.getElementById("registrationForm");
  let btn = document.getElementById("openFormBtn");
  let span = document.getElementById("closeBtn");

  btn.onclick = function() {
    modal.style.display = "block";
  }
  span.onclick = function() {
    modal.style.display = "none";
  }
  window.onclick = function(event) {
    if (event.target == modal) {
      modal.style.display = "none";
    }
  } 
</script>

</body>
</html>