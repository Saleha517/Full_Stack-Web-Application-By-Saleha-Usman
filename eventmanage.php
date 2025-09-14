<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "contactus"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
$userQuery = "SELECT user_id FROM users";
$userResult = $conn->query($userQuery);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $venue = $_POST['venue'];
    $organizer_id = $_POST['organizer_id'];

    $sql = "INSERT INTO events (title, description, category, date, time, venue, organizer_id) 
            VALUES ('$title', '$description', '$category', '$date', '$time', '$venue', '$organizer_id')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert(' Event Added Successfully!');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Event</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      text-align: center;
      background: #f4f4f9;
    }
   .modal {
  display: none;  
  position: fixed;
  z-index: 1;
  left: 0; top: 0;
  width: 100%; height: 100%;
  background-color: rgba(0,0,0,0.6);
  align-items: center;
  justify-content: center;
}

.modal-content {
  background: #fff;
  margin: auto;
  padding: 20px;
  border-radius: 12px;
  width: 40%;
  max-height: 90vh;    
  overflow-y: auto;     
  box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}
input, textarea, select {
      width: 95%;      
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

<h2> Manage Events </h2>

<button id="openFormBtn">Add Event</button>


<div id="eventForm" class="modal">
  <div class="modal-content">
    <span id="closeBtn" style="float:right;cursor:pointer">&times;</span>
    <h3>Create New Event</h3>
    <form action="eventmanage.php" method="POST">
      <input type="text" name="title" placeholder="Event Title" required><br>
      <textarea name="description" placeholder="Event Description" rows="4" required></textarea><br>
      <select name="category" required>
        <option value="Technical">Technical</option>
        <option value="Cultural">Cultural</option>
        <option value="Sports">Sports</option>
        <option value="Other">Other</option>
      </select><br>
      <input type="date" name="date" required><br>
      <input type="time" name="time" required><br>
      <input type="text" name="venue" placeholder="Venue" required><br>
      <input type="number" name="organizer_id" placeholder="Organizer (User ID)" required><br>
      
      <button type="submit">Save Event</button>
    </form>
  </div>
</div>

<script>
  let modal = document.getElementById("eventForm");
  let btn = document.getElementById("openFormBtn");
  let span = document.getElementById("closeBtn");

  btn.onclick = function() {
    modal.style.display = "flex";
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
