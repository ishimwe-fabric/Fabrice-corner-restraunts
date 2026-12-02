<?php
if (!isset($pageTitle)) { $pageTitle = 'Welcome'; }
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Fabrice Corner Restaurant — fresh food, warm hospitality and memorable meals.">
  <title><?= htmlspecialchars($pageTitle) ?> | Fabrice Corner Restaurant</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="index.php"><span class="brand-mark">F</span><span>FABRICE <small>CORNER RESTAURANT</small></span></a>
  <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>
  <nav class="main-nav" id="mainNav">
    <a class="<?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Home</a>
    <a class="<?= $currentPage === 'menu.php' ? 'active' : '' ?>" href="menu.php">Our Menu</a>
    <a class="<?= $currentPage === 'about.php' ? 'active' : '' ?>" href="about.php">About Us</a>
    <a class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>" href="contact.php">Contact</a>
    <a class="nav-book <?= $currentPage === 'reservation.php' ? 'active' : '' ?>" href="reservation.php">Reservations <span>↗</span></a>
  </nav>
</header>
<main>
