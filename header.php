<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aviation Academy</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="icon" href="images/favicon.png">
    <link rel="stylesheet" href="style.css">
  </head>

  <body>

    <header class="site-header">
      <div class="brand">
        <a href="index.php" class="logo">Aviation <span>Academy</span></a>
        <p class="tagline">Explore the science and art of flight.</p>
      </div>

      <nav>
        <ul class="nav-links">
          <li><a href="index.php#courses">Courses</a></li>
          <li><a href="add.php">Add Course</a></li>
          <li><a href="index.php#materials">Materials</a></li>
          <li><a href="index.php#media">Media</a></li>
          <li><a href="index.php#news">News</a></li>
          <li><a href="#contact">Contact</a></li>
          <?php if (isset($_SESSION['user_id'])): ?>
            <li>Hi, <?= htmlspecialchars($_SESSION['username']) ?></li>
            <li><a href="logout.php">Logout</a></li>
          <?php else: ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Register</a></li>
          <?php endif; ?>
        </ul>
      </nav>
    </header>