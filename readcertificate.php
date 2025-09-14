<?php
include("db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Certificate List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef2f3;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            margin: 40px auto;
            background-color: #fff;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ccc;
            text-align: left;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        a {
            color: #007bff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            color: #777;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 15px;
            padding: 8px 16px;
            background: #4CAF50;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
        }

        .back-btn:hover {
            background: #45a049;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Certificates</h2>

    <a class="back-btn" href="certificates.php">➕ Add New Certificate</a>

    <table>
        <tr>
            <th>Certificate ID</th>
            <th>Event ID</th>
            <th>Student ID</th>
            <th>Certificate</th>
            <th>Issued On</th>
            <th>Actions</th>
            
        </tr>

        <?php
        $sql = "SELECT * FROM certificates ORDER BY certificate_id DESC";
        $result = mysqli_query($con, $sql);

        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
        ?>
            <tr>
                <td><?= $row['certificate_id']; ?></td>
                <td><?= $row['event_id']; ?></td>
                <td><?= $row['student_id']; ?></td>
                <td><a href="<?= $row['certificate_url']; ?>" target="_blank">📄 View</a></td>
                <td><?= $row['issued_on']; ?></td>
              <td> <a href="edit.php?certificate_id=<?= $row['certificate_id']; ?>" class="btn btn-primary">✏ Edit</a>
        <a href="delete.php?certificate_id=<?= $row['certificate_id']; ?>" 
           class="btn btn-danger" 
           onclick="return confirm('Are you sure you want to delete this certificate?');">🗑 Delete</a>
            </td>   
        </tr>
        <?php
            endwhile;
        else:
        ?>
            <tr>
                <td colspan="5" class="no-data">No certificates found.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
