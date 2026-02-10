<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar</title>
    <style>

        .navbar {
            position: fixed;
            margin: 0;
            top: 0;
            left: 0;
            height: 80px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 0 30px;
            box-sizing: border-box;
            z-index: 1000; 
        }

        .navbar a {
            margin-left: 100px;
            text-decoration: none;
            color: black;
            font-weight: bold;
            font-size: 18px;
        }

        .navbar a:hover {
            color: whitesmoke;
        }

 
        body {
            font-family: Arial, sans-serif;
        }

        
    </style>
</head>
<body>


    <div class="navbar">
        <a href="/register">Register</a>
        <a href="/login">Login</a>
    </div>


</body>
</html>
