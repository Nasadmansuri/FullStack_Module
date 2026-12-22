<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
require __DIR__ . '/images.php';
require __DIR__ . '/folders.php';

$search = field($_GET, 'q');
$filter = field($_GET, 'filter');
$page = max(1, (int) field($_GET, 'page'));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    // Treat typed % and _ as literal characters.
    $where[] = "(m.title LIKE :titleSearch ESCAPE '!' OR m.module_code LIKE :codeSearch ESCAPE '!' OR m.short_name LIKE :shortSearch ESCAPE '!')";
    $term = '%' . strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
    $params['titleSearch'] = $term;
    $params['codeSearch'] = $term;
    $params['shortSearch'] = $term;
}
if ($filter !== '') {
    if (!in_array($filter, LEVELS, true)) {
        fail(400, 'Invalid difficulty.');
    }
    $where[] = 'm.difficulty = :level';
    $params['level'] = $filter;
}
$columns = 'SELECT m.module_id AS id, m.module_code AS code, m.title, m.short_name,
    m.description, m.difficulty AS course_level, m.module_image AS image,
    s.semester_number AS semester,
    (SELECT COUNT(*) FROM `week` w WHERE w.module_id = m.module_id) AS weeks';
$from = ' FROM `module` m JOIN `semester` s ON s.semester_id = m.semester_id';
$order = ' ORDER BY s.semester_number, m.module_code';
$filtered = $from . ($where ? ' WHERE ' . implode(' AND ', $where) : '');

$count = $pdo->prepare('SELECT COUNT(*)' . $filtered);
$count->execute($params);
$total = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($total / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare($columns . $filtered . $order . ' LIMIT :limit OFFSET :offset');
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
$isFiltered = $search !== '' || $filter !== '';

function pageLink(int $number, string $label, bool $active = false): void
{
    global $search, $filter;
    $url = 'index.php?' . http_build_query(['q' => $search, 'filter' => $filter, 'page' => $number]);
    echo '<a href="' . h($url . '#courses') . '"' . ($active ? ' aria-current="page"' : '') . '>' . h($label) . '</a>';
}


// The overview and quick links describe the full catalogue, even on page two.
$allModules = $pdo->query($columns . $from . $order)->fetchAll();
$beginnerCourses = getCoursesByLevel($allModules, 'Beginner');
$courseSummaries = getCourseSummaries($allModules);
$totalWeeks = getTotalWeeks($allModules);
$semester = null;

// Group resource filenames under their week without duplicating module cards.
$notes = [];
$resources = $pdo->query('SELECT w.module_id, w.week_number, w.topic, t.type_name, r.file_name
    FROM `week` w LEFT JOIN `resource` r ON r.week_id = w.week_id
    LEFT JOIN resource_type t ON t.resource_type_id = r.resource_type_id
    ORDER BY w.module_id, w.week_number, r.resource_type_id, r.resource_id');
foreach ($resources as $row) {
    $id = (int) $row['module_id'];
    $number = (int) $row['week_number'];
    $notes[$id][$number] ??= ['topic' => $row['topic'], 'files' => []];
    if ($row['file_name'] !== null) {
        $notes[$id][$number]['files'][] = $row;
    }
}
$assessments = $pdo->query('SELECT a.title, m.module_code, m.module_id FROM assessment a
    JOIN `module` m ON m.module_id = a.module_id ORDER BY a.assessment_id')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sikai: BIC BSc Computer Science Year 1 notes</title>
  <meta name="description"
    content="Weekly study materials for BIC BSc Computer Science Year 1 modules.">
  <link rel="icon" type="image/svg+xml" href="favicon.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700;800&family=DM+Sans:wght@400;500;700&family=JetBrains+Mono:wght@400;500;600&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>

<body>
  <header id="top" class="site-header">
    <a class="skip-link" href="#main-content">Skip to main content</a>
    <div class="header-inner">
      <a href="#top" class="wordmark">
        <span class="wordmark-text">Sikai</span>
      </a>

      <nav id="site-menu" class="site-nav" aria-label="Main" tabindex="-1">
        <ul class="nav-list">
          <li><a href="#courses">Modules</a></li>
          <li><a href="#materials">Notes</a></li>
          <li><a href="#tutorials">Video</a></li>
          <li><a href="#listen">Audio</a></li>
          <li><a href="#notices">Notices</a></li>
          <li><a href="#how-to-use">How it works</a></li>
        </ul>
        <div class="mobile-menu-panel">
          <a class="mobile-menu-close" href="#top">Close</a>
          <a href="#courses" class="pill-btn pill-btn--green header-start">Start here</a>
        </div>
      </nav>

      <a href="#courses" class="pill-btn pill-btn--green header-start header-start--desktop">Start here</a>
      <a href="#site-menu" class="menu-trigger">Menu</a>
    </div>
  </header>

  <main id="main-content">
    <!-- STUDY RESOURCES HERO -->
    <section id="intro" class="hero-section" aria-labelledby="hero-title">
      <div class="hero-inner">
        <div class="hero-copy">
          <p class="hero-label">BIC BSc (Hons) Computer Science, Year 1</p>
          <h1 id="hero-title"><span class="hero-title-line">Read it. Watch it.</span><br><span class="hero-title-line">Then <span class="marker-word">test yourself</span>.</span></h1>
          <p class="hero-summary">Lecture, tutorial and workshop notes for the first three weeks of each module.</p>
          <div class="hero-actions">
            <a href="index.php#courses" class="pill-btn pill-btn--green">See all modules</a>
            <a href="#materials" class="hero-text-link">Jump to study notes</a>
          </div>
        </div>
        <div class="hero-media">
          <figure class="hero-figure">
            <img
              class="hero-image"
              src="media/images/hero.jpg"
              alt="A person writing in a notebook beside an open laptop on a wooden table"
              width="1200"
              height="960"
              fetchpriority="high">
            <figcaption class="hero-caption">Desk notes</figcaption>
          </figure>
        </div>
      </div>
    </section>

    <!-- SHORTCUT CARDS -->
    <section class="shortcuts-section" aria-labelledby="shortcuts-heading">
      <div class="container">
        <h2 class="visually-hidden" id="shortcuts-heading">Module study shortcuts</h2>
        <div class="shortcut-grid">
          <article class="shortcut-card">
            <h3>Read</h3>
            <p>Handouts and reference sheets for Year 1 modules.</p>
            <a href="#materials" class="shortcut-link">Go to study notes</a>
          </article>
          <article class="shortcut-card">
            <h3>Watch</h3>
            <p>Short clips for Year 1 modules. Pause to follow the material.</p>
            <a href="#tutorials" class="shortcut-link">Watch the lessons</a>
          </article>
          <article class="shortcut-card">
            <h3>Listen</h3>
            <p>Audio material for Year 1 modules.</p>
            <a href="#listen" class="shortcut-link">Listen to the audio</a>
          </article>
        </div>
      </div>
    </section>

    <div class="page-shell">
      <div class="main-column">
        <!-- 01 / MODULES -->
        <section id="courses" class="content-section" aria-labelledby="courses-heading">
          <div class="section-header">
            <h2 id="courses-heading"><span class="section-num">01 /</span> Pick a module</h2>
            <div class="section-header-aside">
              <p class="section-lead">Enter a keyword or choose a difficulty, then press Search.</p>
              <a class="module-btn" href="add.php">+ Add module</a>
            </div>
          </div>

          <?php if (isset($_SESSION['message'])): ?>
            <p class="form-message" role="status"><?= h($_SESSION['message']) ?></p>
            <?php unset($_SESSION['message']); ?>
          <?php endif; ?>
          <form role="search" aria-label="Modules" class="module-search" action="index.php#courses" method="get">
            <label>Search modules
              <input type="search" name="q" value="<?= h($search) ?>" placeholder="Title, code or short name">
            </label>
            <label>Difficulty
              <select name="filter">
                <option value="">All difficulties</option>
                <?php levelOptions($filter); ?>
              </select>
            </label>
            <button type="submit">Search</button>
            <a href="index.php#courses">Reset</a>
          </form>

          <?php if (!$rows): ?>
            <p class="results-count"><?= $search !== '' || $filter !== '' ? 'No matching modules. Try another keyword or change the difficulty.' : 'No modules yet. Add your first module.' ?></p>
          <?php else: ?>
            <p class="results-count">Showing <?= $offset + 1 ?>–<?= $offset + count($rows) ?> of <?= $total ?> <?= $total === 1 ? 'module' : 'modules' ?></p>
          <?php endif; ?>
          <div class="course-grid">
            <?php foreach ($rows as $module): ?>
              <?php if ($semester !== $module['semester']): ?>
                <?php $semester = $module['semester']; ?>
                <h3 class="semester-heading" id="semester-<?= (int) $semester ?>">Semester <?= (int) $semester ?></h3>
              <?php endif; ?>
              <?php moduleCard($module); ?>
            <?php endforeach; ?>
          </div>
          <?php if ($totalPages > 1): ?>
            <nav class="page-links" aria-label="Module pages">
              <?php
              if ($page > 1) {
                  pageLink($page - 1, 'Previous');
              }
              for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++) {
                  pageLink($i, (string) $i, $i === $page);
              }
              if ($page < $totalPages) {
                  pageLink($page + 1, 'Next');
              }
              ?>
            </nav>
          <?php endif; ?>
        </section>

        <?php if (!$isFiltered && $page === 1 && $beginnerCourses): ?>
        <section id="beginner-courses" class="content-section" aria-labelledby="beginner-courses-heading">
          <div class="section-header">
            <h2 id="beginner-courses-heading">Beginner Courses</h2>
            <div class="section-header-aside">
              <p class="section-lead">Start with these introductory courses.</p>
            </div>
          </div>
          <div class="course-grid">
            <?php foreach ($beginnerCourses as $course): ?>
              <?php moduleCard($course, false); ?>
            <?php endforeach; ?>
          </div>
        </section>
        <?php endif; ?>

        <?php if (!$isFiltered): ?>
        <section id="course-at-a-glance" class="content-section" aria-labelledby="course-at-a-glance-heading">
          <div class="section-header">
            <h2 id="course-at-a-glance-heading">All modules at a glance</h2>
          </div>

          <ul class="aside-links">
            <?php foreach ($courseSummaries as $summary): ?>
              <li><?= h($summary) ?></li>
            <?php endforeach; ?>
          </ul>
          <p class="section-lead">Total study time: <?= formatDuration($totalWeeks) ?></p>
        </section>

        <?php endif; ?>

        <!-- 02 / STUDY NOTES -->
        <section id="materials" class="content-section" aria-labelledby="materials-heading">
          <div class="section-header">
            <h2 id="materials-heading"><span class="section-num">02 /</span> Weekly notes</h2>
            <div class="section-header-aside">
              <p class="section-lead">Lecture, tutorial and workshop files for each week, grouped in one Drive folder per week.</p>
            </div>
          </div>

          <?php require __DIR__ . '/notes.php'; ?>

          <figure class="diagram-figure">
            <img src="media/images/figure-diagram.jpg"
              alt="Quick guide showing how to choose a module, open weekly notes and start with a lecture"
              width="1280" height="698" loading="lazy">
            <figcaption>Quick guide to choosing a module, opening weekly notes and starting with the lecture.</figcaption>
          </figure>
        </section>

        <!-- 03 / VIDEO LESSONS -->
        <section id="tutorials" class="content-section" aria-labelledby="tutorials-heading">
          <div class="section-header">
            <h2 id="tutorials-heading"><span class="section-num">03 /</span> Watch it done</h2>
            <div class="section-header-aside">
              <p class="section-lead">Video material for Year 1 modules.</p>
            </div>
          </div>

          <article class="media-panel">
            <h3>How to use Sikai</h3>
            <div class="media-frame media-frame--video">
              <video controls preload="metadata" poster="media/video/intro-poster.jpg">
                <source src="media/video/Sikai_Intro.mp4" type="video/mp4">
                Your browser cannot play embedded MP4 video. Open the local file
                <a href="media/video/Sikai_Intro.mp4">media/video/Sikai_Intro.mp4</a> directly.
              </video>
            </div>
            <dl class="media-specs">
              <div>
                <dt>Module</dt>
                <dd>BIC Computer Science Year 1</dd>
              </div>
              <div>
                <dt>Focus</dt>
                <dd>Choosing modules and finding weekly materials</dd>
              </div>
            </dl>
          </article>
        </section>

        <!-- 04 / AUDIO -->
        <section id="listen" class="content-section" aria-labelledby="listen-heading">
          <div class="section-header">
            <h2 id="listen-heading"><span class="section-num">04 /</span> Listen on the move</h2>
            <div class="section-header-aside">
              <p class="section-lead">Audio material for Year 1 modules.</p>
            </div>
          </div>

          <article class="media-panel">
            <h3>51-second study track</h3>
            <div class="audio-wrapper">
              <audio controls>
                <source src="media/audio/welcome.mp3" type="audio/mpeg">
                Your browser cannot play embedded MP3 audio. Open the local file
                <a href="media/audio/welcome.mp3">media/audio/welcome.mp3</a> directly.
              </audio>
            </div>
            <div class="transcript-box">
              <h4>About this track</h4>
              <p>
                A 51-second MP3 for quiet study sessions. It can run alongside the weekly notes or while working through a tutorial.
              </p>
            </div>
          </article>
        </section>

        <!-- 05 / NOTICES -->
        <section id="notices" class="content-section content-section--notices" aria-labelledby="notices-heading">
          <div class="section-header">
            <h2 id="notices-heading"><span class="section-num">05 /</span> Notices</h2>
            <div class="section-header-aside">
              <p class="section-lead">Assessment details for each module.</p>
            </div>
          </div>

          <?php require __DIR__ . '/notices.php'; ?>
        </section>

        <!-- 06 / HOW IT WORKS -->
        <section id="how-to-use" class="content-section" aria-labelledby="how-to-use-heading">
          <div class="section-header">
            <h2 id="how-to-use-heading"><span class="section-num">06 /</span> How to use it</h2>
            <div class="section-header-aside">
              <p class="section-lead">Four steps for a normal week.</p>
            </div>
          </div>

          <div class="how-to-use-grid">
            <ol class="steps-list">
              <li>
                <strong>Pick a module:</strong> Start in <a href="#courses">01 / Modules</a> to choose a Year 1 module.
              </li>
              <li>
                <strong>Find notes:</strong> Open <a href="#materials">02 / Study notes</a> for module notes.
              </li>
              <li>
                <strong>Watch or listen:</strong> Check <a href="#tutorials">03 / Video lessons</a> and
                <a href="#listen">04 / Audio</a> for module media.
              </li>
              <li>
                <strong>Test yourself:</strong> Check <a href="#notices">05 / Assessments</a> for assessment details.
              </li>
            </ol>
            <figure class="how-to-use-figure">
              <img
                src="media/images/figure-diagram.jpg"
                loading="lazy"
                alt="Quick guide showing the steps for choosing a module, opening weekly notes and starting a lecture"
                width="1280"
                height="698">
              <figcaption>Quick guide: choose a module, open a week folder, then use the lecture, tutorial or workshop files.</figcaption>
            </figure>
          </div>
        </section>
      </div>

      <!-- SIDEBAR / ASIDE -->
      <aside class="sidebar" aria-label="Quick links and extra resources">
        <div class="sidebar-grid">
          <section class="aside-block" aria-labelledby="aside-quick-links">
            <h2 id="aside-quick-links" class="aside-title"><?= $isFiltered ? 'On this page' : 'Quick links' ?></h2>
            <ul class="aside-links">
              <?php if (!$isFiltered): ?>
                <?php moduleLinks($allModules, $perPage); ?>
              <?php elseif (!$rows): ?>
                <li>No matching modules</li>
              <?php else: ?>
                <?php foreach ($rows as $row): ?>
                  <li><a href="#module-<?= h(strtolower($row['code'])) ?>"><?= h($row['code'] . ' ' . $row['title']) ?></a></li>
                <?php endforeach; ?>
              <?php endif; ?>
            </ul>
          </section>

          <section class="aside-block" aria-labelledby="aside-drive-folders">
            <h2 id="aside-drive-folders" class="aside-title">Drive folders</h2>
            <ul class="aside-links">
              <li><a href="https://drive.google.com/drive/folders/1axjlRjw8BBKd8QQRrTrUnlHHSvDMJHlQ?usp=sharing" target="_blank" rel="noopener noreferrer">Semester 1 folder</a></li>
              <li><a href="https://drive.google.com/drive/folders/1X8dJPi3SfZW-OlQsCkHE4ZlHvVgVtBSb?usp=drive_link" target="_blank" rel="noopener noreferrer">Semester 2 folder</a></li>
            </ul>
          </section>

          <section class="aside-block" aria-labelledby="aside-external">
            <h2 id="aside-external" class="aside-title">External links</h2>
            <ul class="aside-links">
              <li>
                <a href="https://docs.python.org/" target="_blank" rel="noopener noreferrer">Python documentation</a>
                <span class="link-note">Python language reference</span>
              </li>
              <li>
                <a href="https://www.w3schools.com/" target="_blank" rel="noopener noreferrer">W3Schools</a>
                <span class="link-note">Web development tutorials</span>
              </li>
              <li>
                <a href="https://developer.mozilla.org/" target="_blank" rel="noopener noreferrer">MDN</a>
                <span class="link-note">Web platform documentation</span>
              </li>
              <li>
                <a href="https://www.khanacademy.org/" target="_blank" rel="noopener noreferrer">Khan Academy</a>
                <span class="link-note">Computer science lessons</span>
              </li>
            </ul>
          </section>
        </div>
      </aside>
    </div>

    <!-- CTA BANNER BEFORE FOOTER -->
    <section class="cta-banner-section" aria-labelledby="cta-heading">
      <div class="container">
        <div class="cta-banner">
          <div class="cta-copy">
            <h2 id="cta-heading">Ready to study? Start with weekly notes.</h2>
            <p>Weekly module materials are listed by week in the Notes section.</p>
          </div>
          <a href="#materials" class="pill-btn pill-btn--ink">Open weekly notes</a>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="footer-inner">
      <div class="footer-brand">
        <span class="wordmark wordmark--footer">
          <span class="wordmark-text">Sikai</span>
        </span>
        <p class="footer-copy">Student-made notes for BIC BSc (Hons) Computer Science, Year 1. Not an official college website.</p>
      </div>

      <div class="footer-groups">
        <div class="footer-group">
          <h3>Sections</h3>
          <ul>
            <li><a href="#courses">Modules</a></li>
            <li><a href="#materials">Notes</a></li>
            <li><a href="#tutorials">Video</a></li>
            <li><a href="#listen">Audio</a></li>
            <li><a href="#notices">Assessments</a></li>
            <li><a href="#how-to-use">How it works</a></li>
          </ul>
        </div>
        <div class="footer-group">
          <h3>Modules</h3>
          <ul>
            <?php moduleLinks($allModules, $perPage); ?>
          </ul>
        </div>
      </div>
    </div>
  </footer>
</body>

</html>
