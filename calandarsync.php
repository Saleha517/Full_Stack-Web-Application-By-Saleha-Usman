<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "contactus"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];
    $event_id = $_POST['event_id'];
    $calendar_type = $_POST['calendar_type'];
    $calendar_url = $_POST['calendar_url'];

    $sql = "INSERT INTO calendar_sync (user_id, event_id, calendar_type, calendar_url) 
            VALUES ('$user_id', '$event_id', '$calendar_type', '$calendar_url')";

    // if ($conn->query($sql) === TRUE) {
    //     echo "<script>alert('Calendar Sync Added Successfully!');</script>";
    // } else {
    //     echo "Error: " . $conn->error;
    // }
}

// Fetch users
$userQuery = "SELECT user_id FROM users";
$userResult = $conn->query($userQuery);

// Fetch events
$eventQuery = "SELECT event_id, title FROM events";
$eventResult = $conn->query($eventQuery);

// Fetch sync records
$syncQuery = "SELECT cs.sync_id, u.full_name, e.title, cs.calendar_type, cs.sync_timestamp, cs.calendar_url
              FROM calendar_sync cs
              JOIN users u ON cs.user_id = u.user_id
              JOIN events e ON cs.event_id = e.event_id
              ORDER BY cs.sync_timestamp DESC";
// $syncResult = $conn->query($syncQuery);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Calendar Sync</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      text-align: center;
      background: #f4f4f9;
      padding: 20px;
    }
    .form-container {
      background: #fff;
      width: 45%;
      margin: auto;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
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
    table {
      width: 90%;
      margin: 20px auto;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 12px;
      border: 1px solid #ddd;
    }
    th {
      background: rgb(163, 74, 193);
      color: white;
    }
    tr:nth-child(even) {
      background: #f9f9f9;
    }
  </style>
</head>
<body>

<h2>Calendar Sync Management</h2>

<div class="form-container">
  <form action="" method="POST">
    <label>Select User</label>
    <select name="user_id" required>
      <option value="">-- Select User --</option>
      <?php while($row = $userResult->fetch_assoc()) { ?>
        <option value="<?= $row['user_id'] ?>"><?= $row['full_name'] ?> (ID: <?= $row['user_id'] ?>)</option>


      <?php } ?>
    </select><br>

    <label>Select Event</label>
    <select name="event_id" required>
      <option value="">-- Select Event --</option>
      <?php while($row = $eventResult->fetch_assoc()) { ?>
        <option value="<?= $row['event_id'] ?>"><?= $row['title'] ?> (ID: <?= $row['event_id'] ?>)</option>
      <?php } ?>
    </select><br>

    <label>Calendar Type</label>
    <select name="calendar_type" required>
      <option value="">-- Select Calendar --</option>
      <option value="Google">Google</option>
      <option value="Outlook">Outlook</option>
      <option value="Apple">Apple</option>
      <option value="Other">Other</option>
    </select><br>

    <input type="text" name="calendar_url" placeholder="Calendar URL (.ics or link)" required><br>
    <button type="submit">Save Sync</button>
  </form>
</div>



</body>
</html>
