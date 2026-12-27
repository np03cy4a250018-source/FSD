<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
  header('Location: index.php');
  exit;
}

$stmt = $pdo->prepare('SELECT course_id, title, level_id, image FROM Courses WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
  exit('Record not found.');
}

$levels  = $pdo->query('SELECT level_id, level_name FROM Levels ORDER BY level_id')->fetchAll();
$title   = $record['title'];
$levelId = $record['level_id'];
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title   = trim($_POST['title'] ?? '');
  $levelId = filter_var($_POST['level_id'] ?? '', FILTER_VALIDATE_INT);

  if ($title === '' || mb_strlen($title) > 200) {
    $errors[] = 'Title is required and must be 200 characters or fewer.';
  }
  if ($levelId === false || !in_array($levelId, array_column($levels, 'level_id'))) {
    $errors[] = 'Please choose a valid level.';
  }

  //upload code
  $maxSize = 2 * 1024 * 1024; // 2 MB
  $allowed = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
  ];
  $imageFile = null;
  $imagePath = null;
  $mime = null;
  $file = $_FILES['file'] ?? null;

  if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
      $errors[] = 'The upload failed. Please try again.';
    } elseif ($file['size'] > $maxSize) {
      $errors[] = 'File is too large (maximum 2 MB).';
    } else {
      $finfo = new finfo(FILEINFO_MIME_TYPE);
      $mime = $finfo->file($file['tmp_name']);
      if (!isset($allowed[$mime])) {
        $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        $mime = null;
      }
    }
  }

  if (!$errors && $mime !== null) {
    $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $imagePath = __DIR__ . '/uploads/' . $imageFile;
    if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
      $errors[] = 'The image could not be saved.';
      $imageFile = null;
      $imagePath = null;
    }
  }

  if (!$errors) {
    try {
      //save, keep the current image when no new file was uploaded
      $stmt = $pdo->prepare(
        'UPDATE Courses
         SET title = :title,
             level_id = :level_id,
             image = COALESCE(:image, image)
         WHERE course_id = :id'
      );
      $stmt->execute([
        'title'    => $title,
        'level_id' => $levelId,
        'image'    => $imageFile, // NULL keeps the current image
        'id'       => $id,
      ]);

      // Remove the old image after the new one is saved
      if ($imageFile !== null && !empty($record['image'])) {
        $oldPath = __DIR__ . '/uploads/' . basename($record['image']);
        if (is_file($oldPath)) {
          unlink($oldPath);
        }
      }

      header('Location: index.php');
      exit;
    } catch (PDOException $e) {
      if ($imagePath !== null && is_file($imagePath)) {
        unlink($imagePath);
      }
      error_log($e->getMessage());
      $errors[] = 'The record could not be saved. Please try again.';
    }
  }
}

$pageTitle  = 'Edit Course';
$buttonText = 'Save changes';
require __DIR__ . '/header.php';
?>

    <main class="single">
      <div class="content">
        <h1>Edit Course</h1>
        <?php if ($errors): ?>
  <ul class="errors">
    <?php foreach ($errors as $error): ?>
      <li><?= htmlspecialchars($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="course-form">
  <label for="title">Title</label>
  <input type="text" id="title" name="title"
         value="<?= htmlspecialchars($title) ?>">

  <label for="level_id">Level</label>
  <select id="level_id" name="level_id">
    <option value="">Choose a level</option>
    <?php foreach ($levels as $l): ?>
      <option value="<?= (int) $l['level_id'] ?>" <?= (int) $levelId === (int) $l['level_id'] ? 'selected' : '' ?>>
        <?= htmlspecialchars($l['level_name']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file"
         accept="image/jpeg,image/png,image/webp">

  <button type="submit"><?= htmlspecialchars($buttonText) ?></button>
  <a href="index.php">Cancel</a>
</form>
      </div>
    </main>

<?php require __DIR__ . '/footer.php'; ?>