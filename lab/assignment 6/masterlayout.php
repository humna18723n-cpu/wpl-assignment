<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Flower Shop</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .navbar {
            height: 60px;
            background-color: #f48fb1;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
        }
        .container {
            display: flex;
            height: calc(100vh - 60px);
        }
        .sidebar {
            width: 200px;
            background-color: #fce4ec;
            padding: 20px;
        }
        .sidebar a {
            display: block;
            text-decoration: none;
            color: #333;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .sidebar a:hover {
            color: #e91e63;
        }
        .content {
            flex: 1;
            padding: 20px;
        }
    </style>
</head>
<body>
<?php
    include('navbar.php');
?>
<div class="container">
    <?php
        include('sidebar.php');
    ?>
    <div class="content">
        <center>
        <h2>Welcome to Flower Shop</h2>
    </center>
    </div>
</div>
</body>
</html>
