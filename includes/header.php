<?php if (!isset($pageTitle)) { $pageTitle = "Neha — Art & Creative Work"; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?> | Neha — Art & Creative Work</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;1,500;1,600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="announcement">A space for art, ideas & creative connections</div>
<header class="site-header">
  <a class="brand" href="index.php">neha<span>.</span><small>ART & CREATIVE WORK</small></a>
  <button class="menu-toggle" aria-label="Toggle navigation">☰</button>
  <nav class="main-nav">
    <a href="index.php">Home</a><a href="gallery.php">Gallery</a><a href="about.php">About</a><a href="profile.php">Profile</a><a href="collaborate.php">Collaborate</a>
  </nav>
</header>