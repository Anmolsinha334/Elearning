<?php

session_start();
include 'connect.php';
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();

}
$student_id = $_SESSION['student_id'];

$query = mysqli_query($conn, "SELECT * FROM students WHERE id='$student_id'");
$student = mysqli_fetch_assoc($query);

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2ff;
            margin: 0;
            padding: 0;
        }

        .profile-box {
            max-width: 450px;
            background: white;
            margin: 60px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #2a4dff;
            margin-bottom: 20px;
        }

        .detail {
            margin-bottom: 15px;
        }

        .detail label {
            display: block;
            font-weight: bold;
            color: #333;
        }

        .value {
            background: #f4f6ff;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ddd;
            margin-top: 5px;
        }
         .logout-btn {
            display: inline-block;
            margin-top: 20px;
            background: #d9534f;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 6px;
            transition: 0.3s;
            border:0;
            font-size:15px;
        }

        .logout-btn:hover {
            background: #c9302c;
        }
        .center{
            text-align:center;
        }
        .btnn{
            display: flex;
            gap:15px;
        }
    </style>
</head>

<body>

    <div class="profile-box">
       
        <h2>Welcome, <?= $student['name']; ?> </h2>

        <div class="detail">
            Name: <?= $student['name']; ?>
        </div>

        <div class="detail">
            Roll Number: <?= $student['roll']; ?>
        </div>

        <div class="detail">
            Email: <?= $student['gmail']; ?>
        </div>

        <div class="detail">
           Course: <?= $student['course']; ?>
        </div>

        <div class="detail">
            Gender: <?= $student['gender']; ?>
        </div>

        <div class="detail">
            Phone: <?= $student['phone']; ?>
        </div>

        <div class="detail">
            Address: <?= $student['address']; ?>
        </div>

        <div class="detail">
            Joining Date: <?= $student['joining_date']; ?>
        </div>
        <div class="btnn"><a href="home.php" class="logout-btn center">Return to courses</a>
         <form method="POST" >
            <button type="submit" name="logout" class="logout-btn center">Log Out</button>
        </form></div>
    </div>

</body>
</html>
