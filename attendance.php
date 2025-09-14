<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Mark Attendance</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>

<div class="container mt-5">
  <h2>Mark Attendance</h2>
  <form method="POST">
    <!-- Event ID Input -->
    <div class="mb-3">
      <label for="event_id" class="form-label">Event ID</label>
      <input type="number" class="form-control" id="event_id" name="event_id" placeholder="Enter Event ID" required />
    </div>

    <!-- Student ID Input -->
    <div class="mb-3">
      <label for="student_id" class="form-label">Student ID</label>
      <input type="number" class="form-control" id="student_id" name="student_id" placeholder="Enter Student ID" required />
    </div>

    <!-- Attended Radio Buttons -->
    <div class="mb-3">
      <label class="form-label d-block">Attended</label>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="attended" id="attended_yes" value="1" required />
        <label class="form-check-label" for="attended_yes">Yes</label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="attended" id="attended_no" value="0" />
        <label class="form-check-label" for="attended_no">No</label>
      </div>
    </div>

    <!-- Marked On Input -->
    <div class="mb-3">
      <label for="marked_on" class="form-label">Marked On</label>
      <input type="datetime-local" class="form-control" id="marked_on" name="marked_on" required />
    </div>

    <button type="submit" class="btn btn-primary" name ="btn_submit">Mark Attendance</button>
  </form>
</div>



<?php

include('db.php');


if(isset($_POST['btn_submit'])){
    
    $event_id = $_POST['event_id'];
    $student_id = $_POST['student_id'];
    $attended = $_POST['attended'];
    $marked_on = $_POST['marked_on'];
$event_id = $_POST['event_id'];

    $query = "INSERT into attendance(event_id,student_id , attended , marked_on) values ('$event_id' , $student_id , '$attended' , '$marked_on')";

    $queryRun = mysqli_query($con , $query);

    if($queryRun){
        echo "<script>alert('Submited')</script>";
    }

}



?>

</body>
</html>