<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Logout - EventSphere Admin</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #610e76ff, #a760d6ff);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .logout-box {
      background: white;
      border-radius: 15px;
      padding: 40px;
      width: 400px;
      text-align: center;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }

    .logout-box h1 {
      margin: 0 0 20px;
      color: #610e76;
      font-size: 26px;
    }

    .logout-box p {
      font-size: 16px;
      color: #555;
      margin-bottom: 30px;
    }

    .buttons {
      display: flex;
      justify-content: center;
      gap: 20px;
    }

    .btn {
      padding: 12px 25px;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn-logout {
      background: #610e76;
      color: white;
    }

    .btn-logout:hover {
      background: #4b0a5d;
    }

    .btn-cancel {
      background: #eee;
      color: #333;
    }

    .btn-cancel:hover {
      background: #ddd;
    }
  </style>
</head>
<body>

  <div class="logout-box">
    <h1>Logout</h1>
    <p>Are you sure you want to logout from <strong>EventSphere Admin Panel</strong>?</p>
    <div class="buttons">
      <a href="login.php"><button class="btn btn-logout">Yes, Logout</button></a>
      <a href="dashboard.php"><button class="btn btn-cancel">Cancel</button></a>
    </div>
  </div>

</body>
</html>
