<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>EventSphere Admin Panel</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: #f4f7fb;
    }

    /* Sidebar */
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 250px;
      height: 100vh;
      background: linear-gradient(135deg, #610e76ff, #a760d6ff);
      color: white;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding-top: 40px;
      overflow: hidden;
    }

    .sidebar::after {
      content: "";
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 150px;
      background: url('https://svgshare.com/i/uM_.svg') no-repeat center;
      background-size: cover;
    }

    .logo {
      font-size: 28px;
      font-weight: bold;
      margin-bottom: 40px;
    }

    .menu {
      list-style: none;
      padding: 0;
      width: 100%;
    }

    .menu li {
      width: 100%;
    }

    .menu a {
      display: block;
      padding: 15px 20px;
      text-decoration: none;
      color: white;
      transition: 0.3s;
    }

    .menu a:hover {
      background: rgba(255, 255, 255, 0.2);
      border-radius: 8px;
      margin-left: 5px;
    }

    /* Content */
    .content {
      margin-left: 250px;
      padding: 40px;
    }

    .content h1 {
      color: #333;
      margin-bottom: 20px;
    }

    /* Cards Grid */
    .dashboard {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }

    .card {
      background: white;
      border-radius: 15px;
      padding: 25px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card h3 {
      margin: 0;
      font-size: 18px;
      color: #6d2ba3ff;
    }

    .card p {
      font-size: 28px;
      margin: 10px 0 0;
      font-weight: bold;
      color: #333;
    }

    /* Sections */
    .sections {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 20px;
      margin-top: 30px;
    }

    .section-box {
      background: white;
      border-radius: 15px;
      padding: 20px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .section-box h2 {
      margin-top: 0;
      font-size: 20px;
      color: #672a9dff;
    }

    .activities ul {
      list-style: none;
      padding: 0;
    }

    .activities li {
      padding: 10px 0;
      border-bottom: 1px solid #eee;
      font-size: 14px;
      color: #555;
    }

    .activities li:last-child {
      border-bottom: none;
    }
  </style>
</head>
<body>

  <div class="sidebar">
    <div class="logo">EventSphere</div>
    <ul class="menu">
  <li><a href="contact.php">Contact Messages</a></li>
  <li><a href="attendance.php">Manage Attendence</a></li>
  <li><a href="eventmanage.php">Manage Events</a></li>
  <li><a href="registration.php">Registrations</a></li>
  <li><a href="CERTIFICATES.PHP">Certificates</a></li>
  <li><a href="feedback.php">Feedback</a></li>
  <li><a href="logout.php">Logout</a></li>
  
  
</ul>

  </div>

  <div class="content">
    <h1>Welcome to EventSphere's Admin Panel</h1>

    <!-- Quick Stats -->
    <div class="dashboard">
      <div class="card">
        <h3>Total Events</h3>
        <p>12</p>
      </div>
      <div class="card">
        <h3>Registrations</h3>
        <p>245</p>
      </div>
      <div class="card">
        <h3>Gallery Items</h3>
        <p>38</p>
      </div>
      <div class="card">
        <h3>Messages</h3>
        <p>17</p>
      </div>
      <div class="card">
        <h3>Feedbacks</h3>
        <p>10</p>
      </div>
      <div class="card">
        <h3>Users</h3>
        <p>3</p>
      </div>
    </div>

    <!-- Extra Sections -->
    <div class="sections">
      <!-- Recent Activities -->
      <div class="section-box activities">
        <h2>Recent Activities</h2>
        <ul>
          <li>✔ New Event "Tech Summit 2025" Added</li>
          <li>✔ 15 New Registrations Today</li>
          <li>✔ Gallery Updated with 5 Photos</li>
          <li>✔ Contact Message Received from Sarah</li>
          <li>✔ Feedback added by Ali</li>
        </ul>
      </div>

      <!-- Upcoming Events -->
      <div class="section-box">
        <h2>Upcoming Event</h2>
        <p><strong>Business Meetup</strong></p>
        <p>📅 Date: 20 Sept 2025</p>
        <p>📍 Location: Karachi Expo Center</p>
      </div>
    </div>
  </div>

</body>
</html>
