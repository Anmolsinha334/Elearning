<?php
include 'nav.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6ff;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            padding: 25px;
            color: #2a4dff;
        }

        .course-container {
            max-width: 1100px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
            padding: 20px;
        }

        .course-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
            text-align: center;
        }

        .course-card h3 {
            color: #333;
            margin-bottom: 10px;
        }

        .course-card p {
            color: #555;
            font-size: 15px;
            margin-bottom: 15px;
        }

        .btn {
            background: #2a4dff;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            font-weight: bold;
        }

        .btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

    <h1>Available Courses</h1>

    <div class="course-container">

        <div class="course-card">
            <h3>HTML & CSS Basics</h3>
            <p>Learn the foundation of web design with simple, clean lessons.</p>
            <a href="#" class="btn">View Course</a>
        </div>

        <div class="course-card">
            <h3>Introduction to Python</h3>
            <p>Begin your coding journey with Python programming.</p>
            <a href="#" class="btn">View Course</a>
        </div>

        <div class="course-card">
            <h3>Computer Fundamentals</h3>
            <p>Understand basic computer concepts and operations.</p>
            <a href="#" class="btn">View Course</a>
        </div>

        <div class="course-card">
            <h3>JavaScript for Beginners</h3>
            <p>Start creating dynamic, interactive web pages.</p>
            <a href="#" class="btn">View Course</a>
        </div>

        <div class="course-card">
            <h3>Data Structures</h3>
            <p>Learn arrays, stacks, queues, linked lists and more.</p>
            <a href="#" class="btn">View Course</a>
        </div>

        <div class="course-card">
            <h3>Database Management</h3>
            <p>Master SQL and learn how databases work.</p>
            <a href="#" class="btn">View Course</a>
        </div>

    </div>

</body>
</html>
