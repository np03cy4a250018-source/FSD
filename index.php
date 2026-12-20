<?php
require __DIR__ . '/connect.php';

$levels  = $pdo->query('SELECT level_id, level_name FROM Levels ORDER BY level_id')->fetchAll();
$search  = trim($_GET['q'] ?? '');
$filter  = trim($_GET['filter'] ?? '');
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where  = [];
$params = [];

if ($search !== '') {
  $where[] = 'c.title LIKE :search';
  $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
  $where[] = 'c.level_id = :filter';
  $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM Courses c JOIN Levels l ON c.level_id = l.level_id';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page         = min($page, $totalPages);
$offset       = ($page - 1) * $perPage;

$sql = 'SELECT c.course_id, c.title, c.description, c.image, l.level_name'
     . $fromSql . $whereSql
     . ' ORDER BY c.course_id DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
  $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

$pageTitle = 'Aviation Academy';
require __DIR__ . '/header.php';
?>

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

          <form method="get" action="index.php" class="search-form">
            <input type="search" name="q" placeholder="Search"
                   value="<?= htmlspecialchars($search) ?>">
            <select name="filter">
              <option value="">All levels</option>
              <?php foreach ($levels as $l): ?>
                <option value="<?= (int) $l['level_id'] ?>" <?= $filter === (string) $l['level_id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($l['level_name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <button type="submit">Search</button>
            <a href="index.php">Reset</a>
          </form>

          <div class="cards">
            <?php if (!$rows): ?>
              <p>No records found.</p>
            <?php endif; ?>

            <?php foreach ($rows as $row): ?>
              <article class="card">
                <?php if (!empty($row['image'])): ?>
                  <img src="<?= htmlspecialchars(str_contains($row['image'], '/') ? $row['image'] : 'uploads/' . rawurlencode($row['image'])) ?>"
                       alt="<?= htmlspecialchars($row['title']) ?>">
                <?php endif; ?>
                <h3><?= htmlspecialchars($row['title']) ?></h3>
                <p><?= htmlspecialchars($row['level_name']) ?></p>
                <p><?= htmlspecialchars($row['description'] ?? '') ?></p>
                <a href="edit.php?id=<?= (int) $row['course_id'] ?>">Edit</a>
                <a href="delete.php?id=<?= (int) $row['course_id'] ?>">Delete</a>
              </article>
            <?php endforeach; ?>
          </div>

          <p class="pagination">
            <?php
            for ($i = 1; $i <= $totalPages; $i++) {
              $linkParams = ['page' => $i];
              if ($search !== '') {
                $linkParams['q'] = $search;
              }
              if ($filter !== '') {
                $linkParams['filter'] = $filter;
              }
              $url = 'index.php?' . http_build_query($linkParams);
              $class = $i === $page ? ' class="current"' : '';
              echo '<a href="' . htmlspecialchars($url) . '"' . $class . '>' . $i . '</a> ';
            }
            ?>
          </p>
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

<?php require __DIR__ . '/footer.php'; ?>
