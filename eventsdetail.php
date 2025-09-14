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

    <!-- Styles -->
    <link rel="stylesheet" href="style.css">

    <style>



  .de-event{
    font-family: Arial, sans-serif;
    color: black;
} 

    
.de-head{
    padding: 50px;
    text-align: center;
    font-size: 60px;
    font-weight: bold;
    padding: 18px 46px;
    border: 0;
    color: black;
}

.de-events{
    padding: 40px;
    max-width: 1100px;
    margin: auto;
}
.h2{
    color:black;
    margin-top: 30px;
    border-bottom: 2px solid rgb(214, 156, 231);
    display: inline-block;
    padding-bottom: 5px;
}
 .event-list {
      margin-top: 20px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
}
.card {
      background: #1a1a1a;
      border: 1px solid #333;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.4);
      transition: transform 0.3s ease;
}
.card:hover{
    transform: translate(-5px);
    border-color: rgb(163, 74, 193);
}   

.card h3{
    color:  rgba(171,0,229,1);
    margin-bottom:10px ;
}
.card p {
      font-size: 14px;
      line-height: 1.6;
      color: #fff;
}


    </style>
</head>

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
                            <li><a href="event.php">Event Calender</a></li>
                            <li><a href="registartion.php">Event Details</a></li>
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

        

        <div class="page-header elements-page-header">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <header class="entry-header">
                            <h1 class="entry-title">Events Details</h1>
                        </header>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="container-fluid de-event">
        <h2 class="de-head">Events Details</h2>
        <h2 class="h2">Technical events</h2>
        <div class="row event-list">
            <div class=" card">
                <h3> coding Marathon </h3>
                <p>Compete with the best coders and solve real-world problems in limited time.</p>
                
            </div>
            <div class=" card">
               <h3>Robotics Challenge</h3>
               <p>Showcase your innovative robots and automation skills.</p>
            </div>
</div>

        <h2 class="h2">Cultural Events</h2>
      <div class="event-list">
      <div class="card">
        <h3>Music Night</h3>
        <p>Enjoy a night full of melodies, bands, and performances.</p>
        
      </div>
      <div class="card">
        <h3>Drama & Theatre</h3>
        <p>Witness creativity on stage with exciting drama performances.</p>
      </div>
    </div>
    <h2 class="h2">Sports</h2>
    <div class="event-list">
      <div class="card">
        <h3>Cricket Tournament</h3>
        <p>Join the battle on the pitch – teamwork, energy, and passion.</p>
      </div>
      <div class="card">
        <h3>Football League</h3>
        <p>Kick off with your team and showcase your skills on the field.</p>
       
      </div>
    </div>
     <h2 class="h2">Other Activities</h2>
    <div class="event-list">
      <div class="card">
        <h3>Food Festival</h3>
        <p>Delicious food stalls and exciting culinary experiences.</p>
      </div>
      <div class="card">
        <h3>Photography Contest</h3>
        <p>Capture moments and showcase your creativity behind the lens.</p>
      </div>
    </div>

    </section>

    <div class="newsletter-subscribe mt-5">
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