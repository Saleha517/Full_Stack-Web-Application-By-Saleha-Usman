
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
    $venue_id = $_POST['venue_id'];
    $total_seats = $_POST['total_seats'];
    $seats_booked = $_POST['seats_booked'];
    $waitlist_enabled = isset($_POST['waitlist_enabled']) ? 1 : 0;

    // $sql = "INSERT INTO event_seating (event_id, venue_id, total_seats, seats_booked, waitlist_enabled) 
    //         VALUES ('$event_id', '$venue_id', '$total_seats', '$seats_booked', '$waitlist_enabled')";
$sql = "INSERT INTO event_seating (event_id, venue_id, total_seats, seats_booked, waitlist_enabled) 
        VALUES ('$event_id', '$venue_id', '$total_seats', '$seats_booked', '$waitlist_enabled')
        ON DUPLICATE KEY UPDATE 
            venue_id=VALUES(venue_id),
            total_seats=VALUES(total_seats),
            seats_booked=VALUES(seats_booked),
            waitlist_enabled=VALUES(waitlist_enabled)";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Seating Info Added Successfully!');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

$eventQuery = "SELECT event_id, title FROM events";
$eventResult = $conn->query($eventQuery);

$venueQuery = "SELECT venue_id, venue_name FROM venues";
$venueResult = $conn->query($venueQuery);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Event Seating</title>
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
    input, select {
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

<h2>Manage Event Seating</h2>

<button id="openFormBtn">Book Now</button>


<div id="seatingForm" class="modal">
  <div class="modal-content">
    <span id="closeBtn" style="float:right;cursor:pointer">&times;</span>
    <h3>Event Seating Details</h3>
    <form action="" method="POST">
      <label>Select Event</label>
      <select name="event_id" required>
        <option value="">-- Select Event --</option>
        <?php while($row = $eventResult->fetch_assoc()) { ?>
          <option value="<?= $row['event_id'] ?>"><?= $row['title'] ?> (ID: <?= $row['event_id'] ?>)</option>
        <?php } ?>
      </select><br>

      <label>Select Venue</label>
      <select name="venue_id" required>
        <option value="">-- Select Venue --</option>
        <?php while($row = $venueResult->fetch_assoc()) { ?>
          <option value="<?= $row['venue_id'] ?>"><?= $row['venue_name'] ?> (ID: <?= $row['venue_id'] ?>)</option>
        <?php } ?>
      </select><br>

      <input type="number" name="total_seats" placeholder="Total Seats" required><br>
      <input type="number" name="seats_booked" placeholder="Seats Booked" value="0"><br>
      <label><input type="checkbox" name="waitlist_enabled"> Enable Waitlist</label><br>
      
      <button type="submit">Save Seating</button>
    </form>
  </div>
</div>

<script>
  let modal = document.getElementById("seatingForm");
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
