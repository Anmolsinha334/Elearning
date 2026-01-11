<?php
include 'connect.php';
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name       = $_POST['name'];
    $roll       = $_POST['roll'];
    $gmail      = $_POST['gmail'];
    $password   = $_POST['password'];
    $course     = $_POST['course'];
    $gender     = $_POST['gender'];
    $phone      = $_POST['phone'];
    $address    = $_POST['address'];
    $joining_date = date("Y-m-d");

    $check_sql = "SELECT gmail FROM students WHERE gmail = '$gmail' LIMIT 1";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>alert('Email already registered! Please login.'); window.location='login.php';</script>";
        exit();
    }
    else{
    $sql = "INSERT INTO students (name, roll, gmail, password, course, gender, phone, address, joining_date)
            VALUES ('$name', '$roll', '$gmail', '$password', '$course', '$gender', '$phone', '$address', '$joining_date')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Registration successful!'); window.location='login.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2ff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .register-box {
            background: white;
            padding: 35px;
            width: 360px;
            border-radius: 12px;
                margin-top: 215px;
            box-shadow: 0px 4px 18px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2a4dff;
        }

        .input-group {
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
            font-size: 14px;
            color: #333;
        }

        input {
            width: 95%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #aaa;
            font-size: 15px;
        }
        select{
           width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #aaa;
            font-size: 15px; 
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2a4dff;
            color: white;
            border: none;
            font-size: 16px;
            margin-top: 18px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            opacity: 0.9;
        }
        .center{
            text-align:center;
        }
    </style>
</head>

<body>

    <div class="register-box">
        <h2>Register</h2>

        <form action="" method="POST">

            <div class="input-group">
                <label>Name</label>
                <input type="text" name="name" placeholder="Enter your full name" required>
            </div>

            <div class="input-group">
                <label>Roll Number</label>
                <input type="text" name="roll" placeholder="Enter roll number" required>
            </div>

            <div class="input-group">
                <label>Gmail</label>
                <input type="email" name="gmail" placeholder="Enter your email" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Create a password" required>
            </div>

            <div class="input-group">
                <label>Course / Degree</label>
                <select name="course" required>
                    <option value="">Select your course</option>
                    <option value="BCA">BCA</option>
                    <option value="B.Tech">B.Tech</option>
                    <option value="B.Sc">B.Sc</option>
                    <option value="BA">BA</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="input-group">
                <label>Gender</label>
                <select name="gender" required>
                    <option value="">Select gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="input-group">
                <label>Phone Number</label>
                <input type="text" name="phone" placeholder="Enter phone number" required>
            </div>

            <div class="input-group">
                <label>Address</label>
                <input type="text" name="address" placeholder="Enter your address" required>
            </div>

            <button type="submit">Register</button>
<p class="center">Already have an account? <a href="login.php">Login now</a></p>
        </form>
    </div>

</body>
</html>
