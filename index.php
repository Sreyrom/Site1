<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My PHP Website</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="bg-light">

<header class="bg-primary text-white text-center p-3">
    <h2>My First PHP Website</h2>
</header>

<nav class="p-3 bg-white shadow-sm">
    <?php 
        include_once("pages/menu.php");
        include_once("pages/functions.php");
    ?>
</nav>

<section class="container mt-4">
    <?php
        if(isset($_GET['page'])) $page = $_GET['page']; else $page = 1;
        switch($page) {
            case 1: include_once("pages/home.php"); break;
            case 2: include_once("pages/upload.php"); break;
            case 3: include_once("pages/gallery.php"); break;
            case 4: include_once("pages/registration.php"); break;
            default: include_once("pages/home.php");
        }
    ?>
</section>

<footer class="text-center p-3 mt-4 bg-dark text-white">
    &copy; 2025 My PHP Site
</footer>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>