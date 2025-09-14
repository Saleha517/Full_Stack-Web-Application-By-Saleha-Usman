

<?php
$conn = new mysqli('localhost', 'root', '', 'contactus');

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Form submission handling
if (isset($_POST['submit'])) {
  $student_id = $_POST['student_id'];
  $event_id = $_POST['event_id'];
  $rating = $_POST['rating'];
  $comments = $_POST['comments'];

  // Simple validation (optional)
  if ($student_id && $event_id && $rating) {
    $stmt = $conn->prepare("INSERT INTO feedback (event_id, student_id, rating, comments) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
      die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
    }
    $stmt->bind_param("iiis", $event_id, $student_id, $rating, $comments);

    if ($stmt->execute()) {
      echo "<div class='alert alert-success'>Feedback submitted successfully!</div>";
    } else {
      // Show detailed error
      echo "<div class='alert alert-danger'>Error submitting feedback: (" . $stmt->errno . ") " . $stmt->error . "</div>";
    }

    $stmt->close();
  } else {
    echo "<div class='alert alert-warning'>Please fill all required fields.</div>";
  }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Feedback Page</title>
  
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Swiper CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css"/>

  <!-- Custom CSS -->
  <link href="style.css" rel="stylesheet">
</head>
<body class="bg-light">

<header class="site-header">
  <div class="header-bar">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-10 col-lg-2 order-lg-1">
          <div class="site-branding">
            <div class="site-title">
              <a href="#"><img src="images/logoo.png" alt="EventSphere Logo" class="logo-img"></a>
            </div>
          </div>
        </div>

        <div class="col-2 col-lg-7 order-3 order-lg-2">
          <nav class="site-navigation">
            <div class="hamburger-menu d-lg-none">
              <span></span><span></span><span></span><span></span>
            </div>
            <ul class="ulist">
              <li><a href="index.php">Home</a></li>
              <li><a href="about.php">About us</a></li>
              <li><a href="calendar.php">Event Calendar</a></li>
              <li><a href="eventsdetail.php">Event Details</a></li>
              <li><a href="event.php">Registration</a></li>
              <li><a href="gallery.php">Gallery</a></li>
              <li><a href="contact.php">Contact</a></li>
              <li><a href="feedback.php">Feedback</a></li>
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <!-- Swiper Slider -->
  <div class="swiper-container hero-slider">
    <div class="swiper-wrapper">
      <div class="swiper-slide" style="background: url('images/header-bg.jpg') no-repeat center/cover">
        <div class="hero-content text-white text-center">
          <h2>We have the best events. <br>Book your seat now!</h2>
          <a class="btn btn-primary mt-3" href="event-seating.php">Book Now</a>
        </div>
      </div>

      <div class="swiper-slide" style="background: url('images/header-bg.jpg') no-repeat center/cover">
        <div class="hero-content text-white text-center">
          <h2>We have the best events. <br>Get participate now!</h2>
          <a class="btn btn-success mt-3" href="#">See Here</a>
        </div>
      </div>

      <div class="swiper-slide" style="background: url('images/header-bg.jpg') no-repeat center/cover">
        <div class="hero-content text-white text-center">
          <h2>We have the best events. <br>Don’t miss out!</h2>
          <a class="btn btn-warning mt-3" href="#">Join Now</a>
        </div>
      </div>
    </div>

    <!-- Pagination & Arrows -->
    <div class="swiper-pagination"></div>
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
  </div>
</header>


<form method="post" action="feedback.php" class="container my-5 p-4 bg-white shadow rounded" style="max-width: 700px;">
  <h3 class="mb-4 text-center text-primary">Event Feedback Form</h3>

  <!-- Student Name -->
  <div class="mb-3">
    <label for="student_id" class="form-label">Your Name</label>
    <select id="student_id" name="student_id" class="form-select" required>
      <option value="" disabled selected>Select your name</option>
      <option value="100">Ali Khan</option>
      <!-- Add more options dynamically -->
    </select>
  </div>

  <!-- Event -->
  <div class="mb-3">
    <label for="event_id" class="form-label">Event Attended</label>
    <select id="event_id" name="event_id" class="form-select" required>
      <option value="" disabled selected>Select event</option>
      <option value="1">Tech Conference 2025</option>
      <!-- Add more options dynamically -->
    </select>
  </div>

  <!-- Rating -->
  <div class="mb-3">
    <label for="rating" class="form-label">Rating</label>
    <select id="rating" name="rating" class="form-select" required>
      <option value="" disabled selected>Choose rating</option>
      <option value="1">1 - Poor</option>
      <option value="2">2 - Fair</option>
      <option value="3">3 - Good</option>
      <option value="4">4 - Very Good</option>
      <option value="5">5 - Excellent</option>
    </select>
  </div>

  <!-- Comments -->
  <div class="mb-3">
    <label for="comments" class="form-label">Comments</label>
    <textarea id="comments" name="comments" class="form-control" rows="4" placeholder="Write your feedback..."></textarea>
  </div>

  <!-- Submit Button -->
  <button type="submit" name="submit" class="btn btn-primary w-100">Submit Feedback</button>
</form>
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
 

<!-- Bootstrap & Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
<script>
  var swiper = new Swiper(".swiper-container", {
    loop: true,
    pagination: { el: ".swiper-pagination", clickable: true },
    navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" }
  });
</script>
</body>
</html>