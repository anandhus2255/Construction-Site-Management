<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }

        /* Navbar */
        nav {
            background-color: #0077b6;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        nav .logo {
            font-size: 20px;
            font-weight: bold;
        }
        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
        }
        nav ul li {
            margin: 0 10px;
        }
        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }
        nav ul li a:hover {
            text-decoration: underline;
        }

        /* About section */
        .about-container {
            max-width: 900px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .about-container h1 {
            color: #0077b6;
            margin-bottom: 20px;
        }
        .about-container p {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <nav>
        <div class="logo">MyWebsite</div>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="aboutus.html">About Us</a></li>
            <li><a href="login.php">Login</a></li>
        </ul>
    </nav>

    <div class="about-container">
        <h1>About Us</h1>
        <p>Welcome to MyWebsite! We are a dedicated team passionate about delivering quality services and solutions for our clients. Our mission is to create user-friendly, efficient, and impactful digital experiences.</p>
        <p>Founded in 2025, we have worked on multiple projects that bring innovation and value to our users. Our team consists of experienced developers, designers, and strategists who believe in excellence and continuous improvement.</p>
        <p>We value transparency, collaboration, and customer satisfaction. Your success is our success, and we are committed to helping you achieve your goals.</p>
    </div>
</body>
</html>
