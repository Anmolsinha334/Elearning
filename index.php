<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eLearning Welcome</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4ff;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
            width: 330px;
        }

        h1 {
            color: #2a4dff;
            margin-bottom: 10px;
        }

        p {
            color: #444;
            margin-bottom: 25px;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
        }

        .login-btn {
            background: #2a4dff;
            color: white;
        }

        .register-btn {
            background: #ff6f3c;
            color: white;
        }

        .btn:hover {
            opacity: 0.9;
        }
        a{
            text-decoration:none;
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>Welcome to eLearning</h1>
        <p>Login to access the courses</p>

        <a href="login.php"><button class="btn login-btn">Login</button></a>
        <a href="register.php"><button class="btn register-btn">Register</button></a>
    </div>

</body>
</html>
