<!DOCTYPE html>
<html lang="en">

<head>
    <title>Contact us</title>

    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <!-- FontAwesome CSS -->
    <link rel="stylesheet" href="css/font-awesome.min.css">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="css/swiper.min.css">

    
    <link rel="stylesheet" href="style.css">

    <style>
        
    :root {
      --primary: rgb(163, 74, 193);
      --primary-light: rgba(163, 74, 193, 0.7);
      --bg-dark: #0d0d0d;
      --card-bg: rgba(255, 255, 255, 0.05);
      --text-light: black;
    }

    body {
      font-family: "Segoe UI", sans-serif;
      /* background: var(--bg-dark); */
      color: #black;
      margin: 0;
      padding: 0;
    }

    h2 {
      text-align: center;
      margin-top: 40px;
      font-size: 28px;
    }

    .container {
      max-width: 1200px;
      margin: auto;
      padding: 40px 20px;
    }

    .tabs {
      display: flex;
      justify-content: center;
      margin-bottom: 30px;
      flex-wrap: wrap;
      gap: 12px;
    }

    .tab {
      padding: 12px 28px;
      background: var(--card-bg);
      border: 1px solid var(--primary-light);
      border-radius: 25px;
      cursor: pointer;
      font-weight: 600;
      transition: all 0.3s ease;
      backdrop-filter: blur(8px);
      color: black;
    }

    .tab.active, .tab:hover {
      background: var(--primary);
      box-shadow: 0 0 15px var(--primary);
      transform: translateY(-3px);
    }

    .tab-content {
      display: none;
      animation: fadeIn 0.6s ease-in-out;
    }

    .tab-content.active {
      display: block;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(10px);}
      to {opacity: 1; transform: translateY(0);}
    }

    .event-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 25px;
    }

    .event-card {
      background: var(--card-bg);
      border: 1px solid rgba(255,255,255,0.1);
      padding: 25px;
      border-radius: 16px;
      backdrop-filter: blur(10px);
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(0,0,0,0.4);
    }

    .event-card:hover {
      transform: translateY(-8px) scale(1.02);
      border-color: var(--primary);
      box-shadow: 0 0 20px var(--primary-light);
    }

    .event-card h3 {
      color: var(--primary);
      margin-bottom: 10px;
      font-size: 20px;
    }


    </style>
</head>
<link href = "style.css" rell = "stylesheet">

<body class="contact-page">
    <header class="site-header">
        <div class="header-bar">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-10 col-lg-2 order-lg-1">
                        <div class="site-branding">
                            <div class="site-title">
                                <a href="#"><img src="images/logo.png" alt="logo"></a>
                            </div><!-- .site-title -->
                        </div><!-- .site-branding -->
                    </div><!-- .col -->

                    <div class="col-2 col-lg-7 order-3 order-lg-2">
                        <nav class="site-navigation">
                            <div class="hamburger-menu d-lg-none">
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div><!-- .hamburger-menu -->

                            <ul class="ulist">
                            <li><a href="index.php">Home</a></li>
                            <li><a href="about.php">About us</a></li>
                            <li><a href="calandar.php">Event Calender</a></li>
                            <li><a href="eventsdetail.php">Event Details</a></li>
                            <li><a href="registration.php">Registration</a></li>
                            <li><a href="gallery.php">Gallery</a></li>
                            <li><a href="contact.php">Contact</a></li>
                            
                        </ul>
                        </nav><!-- .site-navigation -->
                    </div><!-- .col -->

                    <div class="col-lg-3 d-none d-lg-block order-2 order-lg-3">
                        <div class="buy-tickets">
                            <a class="btn gradient-bg" href="feedback.php">Feedback</a>
                        </div><!-- .buy-tickets -->
                    </div><!-- .col -->
                </div><!-- .row -->
            </div><!-- .container-fluid -->
        </div><!-- .header-bar -->

        <div class="page-header contact-page-header">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <header class="entry-header">
                            <h1 class="entry-title"> Event Calendar.</h1>
                        </header>
                    </div>
                </div>
            </div>
        </div>
    </header><!-- .site-header -->


<h2>📅 EventSphere - Event Calendar</h2>

<div class="container">
  <div class="tabs">
    <div class="tab active" onclick="showTab('upcoming', this)">Upcoming Events</div>
    <div class="tab" onclick="showTab('past', this)">Past Events</div>
    <div class="tab" onclick="showTab('other', this)">Other Activities</div>
  </div>

  <!-- Upcoming Events -->
  <div id="upcoming" class="tab-content active">
    <div class="event-grid">
      <div class="event-card">
        <h3>Tech Conference 2025</h3>
        <span class="event-date">Oct 20, 2025</span>
        <p>Latest innovations in AI, Cloud, and Development.</p>
      </div>
      <div class="event-card">
        <h3>Cultural Fest</h3>
        <span class="event-date">Nov 10, 2025</span>
        <p>Dance, Music, and Art from around the world.</p>
      </div>
      <div class="event-card">
        <h3>Talent Hunt</h3>
        <span class="event-date">Oct 25, 2025</span>
        <p>A talent hunt is an event designed to discover emerging talent.</p>
      </div>
      <div class="event-card">
        <h3>Cricket Tournament</h3>
        <span class="event-date">Nov 20, 2025</span>
        <p>Inter-department cricket competition.</p>
      </div>
    </div>
  </div>

  <!-- Past Events -->
  <div id="past" class="tab-content">
    <div class="event-grid">
      <div class="event-card">
        <h3>Startup Expo</h3>
        <span class="event-date">Aug 15, 2025</span>
        <p>Young entrepreneurs showcased their startups.</p>
      </div>
      <div class="event-card">
        <h3>Sports Week</h3>
        <span class="event-date">Sep 12, 2024</span>
        <p>Cricket, Football & Athletics events were held.</p>
      </div>
      <div class="event-card">
        <h3>Professional Development</h3>
        <span class="event-date">Jan 12, 2025</span>
        <p>Improving professional skills for future growth.</p>
      </div>
      <div class="event-card">
        <h3>DIY Crafts</h3>
        <span class="event-date">Aug 31, 2025</span>
        <p>Fun and creativity through handmade crafts.</p>
      </div>
    </div>
  </div>

  <!-- Other Activities -->
  <div id="other" class="tab-content">
    <div class="event-grid">
      <div class="event-card">
        <h3>Photography Contest</h3>
        <span class="event-date">Ongoing</span>
        <p>Submit your best shots & win prizes.</p>
      </div>
      <div class="event-card">
        <h3>Food Carnival</h3>
        <span class="event-date">Ongoing</span>
        <p>Delicious food stalls with a mix of cultures.</p>
      </div>
      <div class="event-card">
        <h3>Culinary Workshop</h3>
        <span class="event-date">Ongoing</span>
        <p>Learn new cooking techniques and recipes.</p>
      </div>
      <div class="event-card">
        <h3>Campus Campout</h3>
        <span class="event-date">Ongoing</span>
        <p>Outdoor camping experience on campus.</p>
      </div>
    </div>
  </div>
</div>





<script>
  function showTab(tabId, element) {
    // Remove active class from all tabs
    document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
    // Remove active class from all tab-contents
    document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
    // Add active to clicked tab and matching content
    element.classList.add('active');
    document.getElementById(tabId).classList.add('active');
  }
</script>

    <div class="newsletter-subscribe">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <header class="entry-header">
                        <h2 class="entry-title">Subscribe to our newsletter to get the latest trends & news</h2>
                        <p>Join our database NOW!</p>
                    </header>

                    <div class="newsletter-form">
                        <form class="flex flex-wrap justify-content-center align-items-center">
                            <div class="col-md-12 col-lg-3">
                                <input type="text" placeholder="Name">
                            </div>

                            <div class="col-md-12 col-lg-6">
                                <input type="email" placeholder="Your e-mail">
                            </div>

                            <div class="col-md-12 col-lg-3">
                                <input class="btn gradient-bg" type="submit" value="Subscribe">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="site-footer">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <figure class="footer-logo">
                        <a href="#"><img src="images/logo.png" alt="logo"></a>
                    </figure>

                    <nav class="footer-navigation">
                        
                        <ul class="flex flex-wrap justify-content-center align-items-center">
                            <li><a href="index.php">Home</a></li>
                            <li><a href="about.php">About us</a></li>
                            <li><a href="calandar.php">Event Calender</a></li>
                            <li><a href="eventsdetail.php">Event Details</a></li>
                            <li><a href="event.php">Registration</a></li>
                            <li><a href="gallery.php">Gallery</a></li>
                            <li><a href="contact.php">Contact</a></li>
                            
                        </ul>
                    </nav><!-- .site-navigation -->
                </div>
                
                <div class="col-lg-3 d-none d-lg-block order-2 order-lg-3">
                        <div class="buy-tickets">
                            <a class="btn gradient-bg" href="feedback.php">Feedback</a>
                        </div>
                    </div>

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



    <div class="back-to-top flex justify-content-center align-items-center">
        <span><svg viewBox="0 0 1792 1792" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M1395 1184q0 13-10 23l-50 50q-10 10-23 10t-23-10l-393-393-393 393q-10 10-23 10t-23-10l-50-50q-10-10-10-23t10-23l466-466q10-10 23-10t23 10l466 466q10 10 10 23z" />
            </svg></span>
    </div>

    <script type='text/javascript' src='js/jquery.js'></script>
    <script type='text/javascript' src='js/masonry.pkgd.min.js'></script>
    <script type='text/javascript' src='js/jquery.collapsible.min.js'></script>
    <script type='text/javascript' src='js/swiper.min.js'></script>
    <script type='text/javascript' src='js/jquery.countdown.min.js'></script>
    <script type='text/javascript' src='js/circle-progress.min.js'></script>
    <script type='text/javascript' src='js/jquery.countTo.min.js'></script>
    <script type='text/javascript' src='js/custom.js'></script>

</body>

</html>