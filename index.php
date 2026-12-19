<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$search  = trim($_GET['q'] ?? '');
$levelId = filter_var($_GET['level'] ?? '', FILTER_VALIDATE_INT);
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 3; // change to 10 once you have more courses

$where  = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.Title LIKE :search';
    // escape % and _ so they are searched as normal characters
    $params['search'] = '%' . addcslashes($search, '%_\\') . '%';
}
if ($levelId !== false && $levelId > 0) {
    $where[] = 'c.LevelID = :level';
    $params['level'] = $levelId;
}

// $where holds only fixed SQL text; every user value is bound below.
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM Course c
              INNER JOIN Level l ON c.LevelID = l.LevelID';

// Count with the SAME FROM, JOIN and WHERE.
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));

// Fix an out-of-range page before working out the offset.
$page   = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT c.CourseID, c.Title, c.Description, c.LengthWeeks,
               c.ImagePath, c.ThumbnailFile, l.LevelName'
     . $fromSql . $whereSql
     . ' ORDER BY c.CourseID DESC'
     . ' LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();

// The levels for the filter dropdown
$levels = $pdo->query('SELECT LevelID, LevelName FROM Level ORDER BY LevelID')->fetchAll();

// Total study time of all courses (SUM in SQL)
$totalWeeks = (int) $pdo->query('SELECT COALESCE(SUM(LengthWeeks), 0) FROM Course')->fetchColumn();

$pageTitle = 'AbhiEdu';
require __DIR__ . '/header.php';
?>

<div class="layout">
  <main>

    <section id="courses">
      <h2>Courses</h2>
      <p>Choose a subject and start learning today.</p>

      <form method="get" action="index.php" class="search-bar">
        <input type="search" name="q" placeholder="Search courses"
               value="<?= h($search) ?>">
        <select name="level">
          <option value="">All levels</option>
          <?php foreach ($levels as $l): ?>
            <option value="<?= (int) $l['LevelID'] ?>"
              <?= (int) $l['LevelID'] === $levelId ? 'selected' : '' ?>>
              <?= h($l['LevelName']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <button type="submit">Search</button>
        <a href="index.php">Reset</a>
      </form>

      <?php if (!$courses): ?>
        <p>No records found.</p>
      <?php endif; ?>

      <div class="cards">
        <?php foreach ($courses as $row): ?>
        <article class="card">
          <img src="<?= h(courseImageSrc($row)) ?>" alt="<?= h($row['Title']) ?>">
          <h3><?= h($row['Title']) ?></h3>
          <p><?= h($row['Description']) ?></p>
          <span class="tag"><?= h($row['LevelName']) ?> &middot; <?= h(formatDuration((int) $row['LengthWeeks'])) ?></span>
          <div class="actions">
            <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
            <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
          </div>
        </article>
        <?php endforeach; ?>
      </div>

      <?php if ($totalPages > 1): ?>
      <div class="pagination" role="navigation" aria-label="Course pages">
        <?php
          // Keep the search and filter values in every page link.
          for ($i = 1; $i <= $totalPages; $i++) {
              $linkParams = ['page' => $i];
              if ($search !== '') {
                  $linkParams['q'] = $search;
              }
              if ($levelId !== false && $levelId > 0) {
                  $linkParams['level'] = $levelId;
              }
              $url   = 'index.php?' . http_build_query($linkParams);
              $class = $i === $page ? 'page-link current' : 'page-link';
              echo '<a class="' . $class . '" href="' . h($url) . '">' . $i . '</a> ';
          }
        ?>
      </div>
      <?php endif; ?>

      <p class="total">Total study time (all courses): <?= h(formatDuration($totalWeeks)) ?></p>
    </section>

    <section id="resources">
      <h2>Study Resources</h2>
      <div class="resources">
        <article class="wide">
          <h3>Exam Revision Guide</h3>
          <p>Summary notes and practice questions for all subjects.</p>
          <a href="#">Open guide</a>
        </article>
        <article>
          <h3>Formula Sheet</h3>
          <a href="#">Download</a>
        </article>
        <article>
          <h3>Essay Tutorial</h3>
          <a href="#">Read</a>
        </article>
        <article>
          <h3>Practice Quiz</h3>
          <a href="#">Start</a>
        </article>
        <article>
          <h3>Lab Template</h3>
          <a href="#">Download</a>
        </article>
      </div>
    </section>

    <section id="media">
      <h2>Videos &amp; Audio</h2>
      <figure>
        <video controls>
          <source src="image/17132288_640_360_30fps.mp4" type="video/mp4">
          Your browser does not support video.
        </video>
        <figcaption>Video lesson: how to write a story (English).</figcaption>
      </figure>
      <h3>Audio Lesson</h3>
      <audio controls>
        <source src="image/abhedu_audio_2_seconds.mp3" type="audio/mpeg">
        Your browser does not support audio.
      </audio>
    </section>

  </main>

  <aside>
    <article>
      <h2>Announcements</h2>
      <ul>
        <li>Dec 1: New science modules</li>
        <li>Dec 10: Live revision class</li>
        <li>Dec 20: Term-end quiz</li>
      </ul>
    </article>
    <article>
      <h2>Quick Links</h2>
      <ul>
        <li><a href="#courses">Courses</a></li>
        <li><a href="add.php">Add course</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="https://www.abhiacademy.org" target="_blank" rel="noopener">Abhi Academy</a></li>
      </ul>
    </article>
  </aside>
</div>

<?php require __DIR__ . '/footer.php'; ?>
