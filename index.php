<?php
  require_once 'functions.php';
  require_once 'functions.php';

  $featuredCourses = [
    [
      "title" => "Introduction to Aviation",
      "description" => "Discover how aircraft work, explore different types of planes, and learn the fundamentals of aviation.",
      "image" => "images/card-1.webp",
      "alt" => "Commercial aircraft cockpit",
      "category" => ["Type" => "Fundamentals", "Level" => "Beginner", "Length" => 4]
    ],
    [
      "title" => "Principles of Flight",
      "description" => "Understand lift, drag, thrust, and weight, the four fundamental forces that make flight possible.",
      "image" => "images/card-2.jpg",
      "alt" => "Aircraft flying through the sky",
      "category" => ["Type" => "Aerodynamics", "Level" => "Beginner", "Length" => 6]
    ],
    [
      "title" => "Aircraft Systems",
      "description" => "Explore the engines, landing gear, navigation systems, and instruments that keep aircraft operational.",
      "image" => "images/card-3.webp",
      "alt" => "Airplane cockpit instruments",
      "category" => ["Type" => "Technical", "Level" => "Intermediate", "Length" => 8]
    ],
    [
      "title" => "Air Traffic Control",
      "description" => "Learn how air traffic controllers coordinate aircraft movements and maintain safe distances between flights.",
      "image" => "images/card-4.jpg",
      "alt" => "Air traffic control tower",
      "category" => ["Type" => "Operations", "Level" => "Intermediate", "Length" => 1]
    ],
    [
      "title" => "Flight Training 101",
      "description" => "Explore the basics of pilot training, flight procedures, communication, and aircraft handling.",
      "image" => "images/card-5.webp",
      "alt" => "Pilot inside an aircraft cockpit",
      "category" => ["Type" => "Practical", "Level" => "Advanced", "Length" => 10]
    ],
    [
      "title" => "Aviation Safety",
      "description" => "Understand aviation safety procedures, emergency protocols, risk management, and accident prevention.",
      "image" => "images/card-6.webp",
      "alt" => "Passenger aircraft preparing for takeoff",
      "category" => ["Type" => "Safety", "Level" => "Beginner", "Length" => 5]
    ]
  ];

  // Filter to keep only some items
  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

  // Map to change every item into something new
  $courseSummaries = getCourseSummaries($featuredCourses);

  //Reduce to combines all the items into one result
  $totalWeeks      = getTotalWeeks($featuredCourses);

?>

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
        <a href="#" class="logo">Aviation <span>Academy</span></a>
        <p class="tagline">Explore the science and art of flight.</p>
      </div>

      <nav>
        <ul class="nav-links">
          <li><a href="#courses">Courses</a></li>
          <li><a href="#materials">Materials</a></li>
          <li><a href="#media">Media</a></li>
          <li><a href="#news">News</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </nav>
    </header>

    <main>
      <div class="content">

        <section class="intro">
          <img src="images/image1.jpg" alt="Commercial aircraft flying above the clouds">
          <div class="intro-text">
            <h1>Welcome, Future Aviators</h1>
            <p>"The sky is not the limit. It is just the beginning of your journey."
              <br>
              <span class="author">- Aviation Academy</span>
            </p>
            <a href="#courses" class="button">Explore courses</a>
          </div>
        </section>

        <section id="courses">
          <h2>Courses</h2>
          <div class="cards">
            <?php foreach ($featuredCourses as $course): ?>
              <article class="card">
                <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                <h3><?= $course["title"] ?></h3>
                <p><?= $course["category"]["Type"] ?> . <?= $course["category"]["Level"]?></p>
                <p><?= $course["description"] ?></p>
                <a href="#"> View module</a>
              </article>
            <?php endforeach; ?>
          </div>
            <section id="beginner">
              <h2>Beginner Courses</h2>
              <div class="cards">
                <?php foreach ($beginnerCourses as $course): ?>
                  <article class="card">
                    <img src= "<?= $course["image"] ?>" alt= "<?= $course["alt"] ?>">
                    <h3><?= $course["title"] ?></h3>
                    <p><?= $course["category"]["Type"] ?> · <?= $course["category"]["Level"] ?></p>
                    <p><?= $course["description"] ?></p>
                    <a href="#">View module</a>
                  </article>
                <?php endforeach; ?>
              </div>
            </section>

            <section id="glance">
              <h2>Courses at a Glance</h2>
              <ul>
                <?php foreach ($courseSummaries as $summary): ?>
                  <li><?= $summary ?></li>
                <?php  endforeach; ?>
              </ul>
              <p>Total Study time: <?= formatDuration($totalWeeks) ?></p>
            </section>
            
        <section id="materials">
          <h2>Study Materials</h2>
          <ul class="materials">
            <li><a href="#">Study guide: The four forces of flight</a></li>
            <li><a href="#">Reading list: Introduction to aircraft engines</a></li>
            <li><a href="#">Practice paper: Aviation terminology and abbreviations</a></li>
            <li><a href="#">Worksheet: Understanding aircraft instruments</a></li>
          </ul>
          <p>Not sure where to start? Visit the
            <a href="https://en.wikipedia.org/wiki/Aviation" target="_blank">aviation</a>
            article to learn more about the industry.
          </p>
        </section>

        <section id="media">
          <h2>Lecture Media</h2>

          <div class="media-row">
            <figure>
              <video controls width="640" poster="images/hero.webp">
                <source src="media/Vsauce.mp4" type="video/mp4">
                Your browser does not support the video tag.
              </video>
              <figcaption>Lecture 1: How Do Airplanes Actually Fly?</figcaption>
            </figure>

            <div class="audio-box">
              <h3>Podcast: Inside Aviation</h3>
              <audio controls>
                <source src="media/Vsauce.mp3" type="audio/mpeg">
                Your browser does not support the audio tag.
              </audio>
              <p>Audio: Discovering the world of aviation.</p>
            </div>
          </div>
        </section>

      </div>

      <aside id="news">
        <h2>News</h2>

        <h3>Announcements</h3>
        <ul>
          <li>New course available: Introduction to Commercial Aviation.</li>
          <li>Upcoming workshop: Understanding Aircraft Engines.</li>
          <li>Flight simulation training sessions are now open for registration.</li>
        </ul>

        <h3>Did You Know?</h3>
        <p>Commercial aircraft can cruise at altitudes of approximately 35,000 feet above sea level.</p>
      </aside>
    </main>

    <footer id="contact">
      <div class="footer-col">
        <h3>Aviation Academy</h3>
        <p>Kathmandu, Nepal</p>
      </div>

      <div class="footer-col">
        <h3>Contact</h3>
        <p><a href="mailto:info@aviationacademy.com">info@aviationacademy.com</a></p>
      </div>

      <div class="footer-col">
        <h3>Quick Links</h3>
        <p>
          <a href="#courses">Courses</a>
          <a href="#materials">Materials</a>
        </p>
      </div>

      <small>Built for 5CS045 Full Stack Web Development, Week 2.</small>
    </footer>

  </body>
</html>