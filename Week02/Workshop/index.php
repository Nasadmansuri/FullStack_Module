<?php
require_once __DIR__ . '/functions.php';

$modules = [
  [
    'code' => '4CS001',
    'title' => 'Introduction to Programming and Problem Solving',
    'description' => 'Build programming and problem-solving skills with introductory Python topics.',
    'image' => 'media/images/hero.jpg',
    'alt' => 'A notebook and laptop set up for computer science study',
    'category' => ['Level' => 'Beginner', 'Semester' => 'Semester 1', 'Length' => '3 weeks'],
  ],
  [
    'code' => '4CS015',
    'title' => 'Fundamentals of Computing',
    'description' => 'Explore computing foundations through number representation and digital electronics.',
    'image' => 'media/images/figure-diagram.jpg',
    'alt' => 'Quick guide to choosing a module and finding weekly notes',
    'category' => ['Level' => 'Beginner', 'Semester' => 'Semester 1', 'Length' => '3 weeks'],
  ],
  [
    'code' => '4CS017',
    'title' => 'Internet Software Architecture',
    'description' => 'Learn web technologies, from HTML and CSS basics to JavaScript.',
    'image' => 'media/images/hero.jpg',
    'alt' => 'A notebook and laptop set up for computer science study',
    'category' => ['Level' => 'Beginner', 'Semester' => 'Semester 1', 'Length' => '3 weeks'],
  ],
  [
    'code' => '4CS020',
    'title' => 'Interactive 3D Application',
    'description' => 'Create interactive 3D applications and scenes with Unity.',
    'image' => 'media/images/unity-scene.jpg',
    'alt' => 'A 3D virtual museum scene open in the Unity editor',
    'category' => ['Level' => 'Intermediate', 'Semester' => 'Semester 2', 'Length' => '3 weeks'],
  ],
  [
    'code' => '4CS021',
    'title' => 'Introduction to Object-Oriented Programming',
    'description' => 'Learn object-oriented programming with Java, classes and objects.',
    'image' => 'media/images/hero.jpg',
    'alt' => 'A notebook and laptop set up for computer science study',
    'category' => ['Level' => 'Intermediate', 'Semester' => 'Semester 2', 'Length' => '3 weeks'],
  ],
  [
    'code' => '4MM013',
    'title' => 'Computational Mathematics',
    'description' => 'Study sets, functions, graphs, equations and other mathematical foundations.',
    'image' => 'media/images/figure-diagram.jpg',
    'alt' => 'Quick guide to choosing a module and finding weekly notes',
    'category' => ['Level' => 'Intermediate', 'Semester' => 'Semester 2', 'Length' => '3 weeks'],
  ],
];

require_once __DIR__ . '/functions.php';

$beginnerCourses = getCoursesByLevel($modules, 'Beginner');
$courseSummaries = getCourseSummaries($modules);
$totalWeeks = getTotalWeeks($modules);

$currentCategory = null;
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
            <a href="#courses" class="pill-btn pill-btn--green">See all modules</a>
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
              <p class="section-lead">Choose a Year 1 module to find its weekly notes.</p>
            </div>
          </div>

          <div class="course-grid">
            <?php foreach ($modules as $module): ?>
              <?php if ($currentCategory !== $module['category']['Semester']): ?>
                <?php $currentCategory = $module['category']['Semester']; ?>
                <h3 class="semester-heading" id="<?= strtolower(str_replace(' ', '-', $module['category']['Semester'])) ?>">
                  <?= $module['category']['Semester'] ?>
                </h3>
              <?php endif; ?>
              <article class="module-row" id="module-<?= $module['code'] ?>">
                <span class="module-code"><?= $module['code'] ?></span>
                <div class="module-info">
                  <img
                    class="module-image"
                    src="<?= $module['image'] ?>"
                    alt="<?= $module['alt'] ?>"
                    loading="lazy">
                  <h4><?= $module['title'] ?></h4>
                  <p class="module-description"><?= $module['description'] ?></p>
                  <p class="module-short-form"><?= $module['category']['Level'] ?> · <?= $module['category']['Semester'] ?></p>
                  <p class="module-weeks">Weeks 1 to 3</p>
                </div>
                <div class="module-actions">
                  <ul class="module-tags">
                    <li>Lecture</li>
                    <li>Tutorial</li>
                    <li>Workshop</li>
                  </ul>
                  <a href="#notes-<?= $module['code'] ?>" class="module-btn">Open notes</a>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </section>

        <section id="beginner-courses" class="content-section" aria-labelledby="beginner-courses-heading">
          <div class="section-header">
            <h2 id="beginner-courses-heading">Beginner Courses</h2>
            <div class="section-header-aside">
              <p class="section-lead">Start with these introductory courses.</p>
            </div>
          </div>

          <div class="course-grid">
            <?php foreach ($beginnerCourses as $course): ?>
              <article class="module-row" id="beginner-<?= $course['code'] ?>">
                <span class="module-code"><?= $course['code'] ?></span>
                <div class="module-info">
                  <img
                    class="module-image"
                    src="<?= $course['image'] ?>"
                    alt="<?= $course['alt'] ?>"
                    loading="lazy">
                  <h4><?= $course['title'] ?></h4>
                  <p class="module-description"><?= $course['description'] ?></p>
                  <p class="module-short-form"><?= $course['category']['Level'] ?> · <?= $course['category']['Semester'] ?></p>
                  <p class="module-weeks">Weeks 1 to 3</p>
                </div>
                <div class="module-actions">
                  <ul class="module-tags">
                    <li>Lecture</li>
                    <li>Tutorial</li>
                    <li>Workshop</li>
                  </ul>
                  <a href="#notes-<?= $course['code'] ?>" class="module-btn">Open notes</a>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </section>

        <section id="course-at-a-glance" class="content-section" aria-labelledby="course-at-a-glance-heading">
          <div class="section-header">
            <h2 id="course-at-a-glance-heading">Course at a glance</h2>
          </div>

          <ul class="aside-links">
            <?php foreach ($courseSummaries as $summary): ?>
              <li><?= $summary ?></li>
            <?php endforeach; ?>
          </ul>
          <p class="section-lead">Total study time: <?= $totalWeeks ?> weeks</p>
        </section>

        <!-- 02 / STUDY NOTES -->
        <section id="materials" class="content-section" aria-labelledby="materials-heading">
          <div class="section-header">
            <h2 id="materials-heading"><span class="section-num">02 /</span> Weekly notes</h2>
            <div class="section-header-aside">
              <p class="section-lead">Lecture, tutorial and workshop files for each week, grouped in one Drive folder per week.</p>
            </div>
          </div>

          <div class="weekly-notes">
            <div class="semester-notes-group">
              <h3 class="notes-semester-heading">Semester 1</h3>
            <section class="weekly-module" id="notes-4cs001" aria-labelledby="notes-4cs001-heading">
              <h3 id="notes-4cs001-heading">4CS001 Introduction to Programming and Problem Solving</h3>
              <p class="module-drive-link"><a href="https://drive.google.com/drive/folders/1HG1TJ3BVmzPHBARLLQcq_efx_8-CoHjx?usp=drive_link" target="_blank" rel="noopener noreferrer">Open the 4CS001 folder in Drive <span class="drive-chip">Drive</span></a></p>
              <table class="weekly-table">
                <caption class="visually-hidden">Weekly notes for 4CS001 Introduction to Programming and Problem Solving</caption>
                <thead>
                  <tr>
                    <th scope="col">Week</th>
                    <th scope="col">Topic</th>
                    <th scope="col">Files</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <th scope="row" data-label="Week">Week 1</th>
                    <td data-label="Topic">Introduction to Python</td>
                    <td data-label="Files">
                      <div class="weekly-files">
                        <span class="weekly-file-types">Lecture · Tutorial · Workshop</span>
                        <a class="week-folder-btn" href="https://drive.google.com/drive/folders/1YkhD9Y_4SQhO9TQOOmFPE2EXqvdPM4e8?usp=drive_link" target="_blank" rel="noopener noreferrer">Open week folder</a>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <th scope="row" data-label="Week">Week 2</th>
                    <td data-label="Topic">Data and Expression</td>
                    <td data-label="Files">
                      <div class="weekly-files">
                        <span class="weekly-file-types">Lecture · Tutorial · Workshop</span>
                        <a class="week-folder-btn" href="https://drive.google.com/drive/folders/161Q44h0joGbuTCBt0MWEC-WcHwB14TiM?usp=drive_link" target="_blank" rel="noopener noreferrer">Open week folder</a>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <th scope="row" data-label="Week">Week 3</th>
                    <td data-label="Topic">Control Structures</td>
                    <td data-label="Files">
                      <div class="weekly-files">
                        <span class="weekly-file-types">Lecture · Tutorial · Workshop</span>
                        <a class="week-folder-btn" href="https://drive.google.com/drive/folders/1CTt5PTMigwEL3cKrn3tMLJTi_OFNVNXc?usp=drive_link" target="_blank" rel="noopener noreferrer">Open week folder</a>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </section>

            <section class="weekly-module" id="notes-4cs015" aria-labelledby="notes-4cs015-heading">
              <h3 id="notes-4cs015-heading">4CS015 Fundamentals of Computing</h3>
              <p class="module-drive-link"><a href="https://drive.google.com/drive/folders/1pgxPoXag0j_tnKB-agRjMQlQgVuifos1?usp=drive_link" target="_blank" rel="noopener noreferrer">Open the 4CS015 folder in Drive <span class="drive-chip">Drive</span></a></p>
              <table class="weekly-table">
                <caption class="visually-hidden">Weekly notes for 4CS015 Fundamentals of Computing</caption>
                <thead>
                  <tr>
                    <th scope="col">Week</th>
                    <th scope="col">Topic</th>
                    <th scope="col">Files</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <th scope="row" data-label="Week">Week 1</th>
                    <td data-label="Topic">Number and Data Representation</td>
                    <td data-label="Files">
                      <div class="weekly-files">
                        <span class="weekly-file-types">Lecture · Tutorial · Workshop</span>
                        <a class="week-folder-btn" href="https://drive.google.com/drive/folders/1KYFzBYYGMke0T0XAC-1Z7gKBYZmEeO3G?usp=drive_link" target="_blank" rel="noopener noreferrer">Open week folder</a>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <th scope="row" data-label="Week">Week 2</th>
                    <td data-label="Topic">Digital Electronics</td>
                    <td data-label="Files">
                      <div class="weekly-files">
                        <span class="weekly-file-types">Lecture · Tutorial · Workshop</span>
                        <a class="week-folder-btn" href="https://drive.google.com/drive/folders/1WHL1H0XShB_kQxaPhUki0nEZCiFltwrI?usp=drive_link" target="_blank" rel="noopener noreferrer">Open week folder</a>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <th scope="row" data-label="Week">Week 3</th>
                    <td data-label="Topic">Combinational Circuit</td>
                    <td data-label="Files">
                      <div class="weekly-files">
                        <span class="weekly-file-types">Lecture · Tutorial · Workshop</span>
                        <a class="week-folder-btn" href="https://drive.google.com/drive/folders/1W_s8YzBn8AtaoXGRzuzjJplgcZmGLGeu?usp=drive_link" target="_blank" rel="noopener noreferrer">Open week folder</a>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </section>

            <section class="weekly-module" id="notes-4cs017" aria-labelledby="notes-4cs017-heading">
              <h3 id="notes-4cs017-heading">4CS017 Internet Software Architecture</h3>
              <p class="module-drive-link"><a href="https://drive.google.com/drive/folders/1GaT3PgLuI29eTIjaRwu3PXe_590XqvQ-?usp=drive_link" target="_blank" rel="noopener noreferrer">Open the 4CS017 folder in Drive <span class="drive-chip">Drive</span></a></p>
              <table class="weekly-table">
                <caption class="visually-hidden">Weekly notes for 4CS017 Internet Software Architecture</caption>
                <thead>
                  <tr>
                    <th scope="col">Week</th>
                    <th scope="col">Topic</th>
                    <th scope="col">Files</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <th scope="row" data-label="Week">Week 1</th>
                    <td data-label="Topic">HTML Basic</td>
                    <td data-label="Files">
                      <div class="weekly-files">
                        <span class="weekly-file-types">Lecture · Tutorial · Workshop</span>
                        <a class="week-folder-btn" href="https://drive.google.com/drive/folders/1ov2riJkCOYzzzsKB8dPQWZzSKjQ_5aJm?usp=drive_link" target="_blank" rel="noopener noreferrer">Open week folder</a>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <th scope="row" data-label="Week">Week 2</th>
                    <td data-label="Topic">CSS Basic</td>
                    <td data-label="Files">
                      <div class="weekly-files">
                        <span class="weekly-file-types">Lecture · Tutorial · Workshop</span>
                        <a class="week-folder-btn" href="https://drive.google.com/drive/folders/1TnlWcM9jCWqbGa7ElE0uOpKqppuQjNcJ?usp=drive_link" target="_blank" rel="noopener noreferrer">Open week folder</a>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <th scope="row" data-label="Week">Week 3</th>
                    <td data-label="Topic">JS Basic I</td>
                    <td data-label="Files">
                      <div class="weekly-files">
                        <span class="weekly-file-types">Lecture · Tutorial · Workshop</span>
                        <a class="week-folder-btn" href="https://drive.google.com/drive/folders/1hriq-T1XNLY0vILI2pa4047qXUcN-XwS?usp=drive_link" target="_blank" rel="noopener noreferrer">Open week folder</a>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </section>
            </div>
            <div class="semester-notes-group">
              <h3 class="notes-semester-heading">Semester 2</h3>
              <section class="weekly-module" id="notes-4cs020" aria-labelledby="notes-4cs020-heading">
                <h3 id="notes-4cs020-heading">4CS020 Interactive 3D Application</h3>
                <p class="module-drive-link"><a href="https://drive.google.com/drive/folders/1z3Z045Yg6BG7DftGgC07kfPWRKPPaCyK?usp=drive_link" target="_blank" rel="noopener noreferrer">Open the 4CS020 folder in Drive <span class="drive-chip">Drive</span></a></p>
                <table class="weekly-table">
                  <caption class="visually-hidden">Weekly notes for 4CS020 Interactive 3D Application</caption>
                  <thead>
                    <tr>
                      <th scope="col">Week</th>
                      <th scope="col">Topic</th>
                      <th scope="col">Files</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <th scope="row" data-label="Week">Week 1</th>
                      <td data-label="Topic">Introduction to Unity</td>
                      <td data-label="Files">
                        <div class="weekly-files">
                          <span class="weekly-file-types">Lecture · Tutorial · Workshop</span>
                          <a class="week-folder-btn" href="https://drive.google.com/drive/folders/1UpUgjzthx5P-lhIQk-YijDejfaw3qaDQ?usp=drive_link" target="_blank" rel="noopener noreferrer">Open week folder</a>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <th scope="row" data-label="Week">Week 2</th>
                      <td data-label="Topic">Models, Materials and Terrain</td>
                      <td data-label="Files">
                        <div class="weekly-files">
                          <span class="weekly-file-types">Lecture · Tutorial · Workshop</span>
                          <a class="week-folder-btn" href="https://drive.google.com/drive/folders/14TpGRJCmb0q_okTyiwIEn_AOXXIdsZ7B?usp=drive_link" target="_blank" rel="noopener noreferrer">Open week folder</a>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <th scope="row" data-label="Week">Week 3</th>
                      <td data-label="Topic">Creating a Scene in Unity</td>
                      <td data-label="Files">
                        <div class="weekly-files">
                          <span class="weekly-file-types">Lecture · Tutorial · Workshop</span>
                          <a class="week-folder-btn" href="https://drive.google.com/drive/folders/1OCMkulXXRqcBdI8Mh6VW205lu_BneOkU?usp=drive_link" target="_blank" rel="noopener noreferrer">Open week folder</a>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </section>

              <section class="weekly-module" id="notes-4cs021" aria-labelledby="notes-4cs021-heading">
                <h3 id="notes-4cs021-heading">4CS021 Introduction to <span class="module-title-phrase">Object-Oriented Programming</span></h3>
                <p class="module-drive-link"><a href="https://drive.google.com/drive/folders/1S98uVtVgrKFZseEQnoRsHgvkxBQbPtGc?usp=drive_link" target="_blank" rel="noopener noreferrer">Open the 4CS021 folder in Drive <span class="drive-chip">Drive</span></a></p>
                <table class="weekly-table">
                  <caption class="visually-hidden">Weekly notes for 4CS021 Introduction to Object-Oriented Programming</caption>
                  <thead>
                    <tr>
                      <th scope="col">Week</th>
                      <th scope="col">Topic</th>
                      <th scope="col">Files</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <th scope="row" data-label="Week">Week 1</th>
                      <td data-label="Topic">Introduction to Java</td>
                      <td data-label="Files">
                        <div class="weekly-files">
                          <span class="weekly-file-types">Lecture · Tutorial · Workshop</span>
                          <a class="week-folder-btn" href="https://drive.google.com/drive/folders/1FPzD7gY3jKpctvUhEpuA96U1G0Fg_0IL?usp=drive_link" target="_blank" rel="noopener noreferrer">Open week folder</a>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <th scope="row" data-label="Week">Week 2</th>
                      <td data-label="Topic">Conditional Statements</td>
                      <td data-label="Files">
                        <div class="weekly-files">
                          <span class="weekly-file-types">Lecture · Tutorial · Workshop</span>
                          <a class="week-folder-btn" href="https://drive.google.com/drive/folders/12D0PaE7wXTYDBT_SKdzLp9D1N8rLhhPd?usp=drive_link" target="_blank" rel="noopener noreferrer">Open week folder</a>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <th scope="row" data-label="Week">Week 3</th>
                      <td data-label="Topic">Array, Class and Objects</td>
                      <td data-label="Files">
                        <div class="weekly-files">
                          <span class="weekly-file-types">Lecture · Tutorial · Workshop</span>
                          <a class="week-folder-btn" href="https://drive.google.com/drive/folders/17r0oqLk1T2a3yz5yqEy-KgYK9O-2WMpf?usp=drive_link" target="_blank" rel="noopener noreferrer">Open week folder</a>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </section>

              <section class="weekly-module" id="notes-4mm013" aria-labelledby="notes-4mm013-heading">
                <h3 id="notes-4mm013-heading">4MM013 <span class="module-title-phrase">Computational Mathematics</span></h3>
                <p class="module-drive-link"><a href="https://drive.google.com/drive/folders/1WnkfGETSz0Wi1CBUjy2sgXNfNzTEf1_6?usp=drive_link" target="_blank" rel="noopener noreferrer">Open the 4MM013 folder in Drive <span class="drive-chip">Drive</span></a></p>
                <table class="weekly-table">
                  <caption class="visually-hidden">Weekly notes for 4MM013 Computational Mathematics</caption>
                  <thead>
                    <tr>
                      <th scope="col">Week</th>
                      <th scope="col">Topic</th>
                      <th scope="col">Files</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <th scope="row" data-label="Week">Week 1</th>
                      <td data-label="Topic">Introduction to Module</td>
                      <td data-label="Files">
                        <div class="weekly-files">
                          <span class="weekly-file-types">Lecture · Tutorial · Workshop</span>
                          <a class="week-folder-btn" href="https://drive.google.com/drive/folders/1iG_KWhq7P5eSHi9ZX9nm5x-hiyt4jwjo?usp=drive_link" target="_blank" rel="noopener noreferrer">Open week folder</a>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <th scope="row" data-label="Week">Week 2</th>
                      <td data-label="Topic">Set Theory, Relations, Function and Graph</td>
                      <td data-label="Files">
                        <div class="weekly-files">
                          <span class="weekly-file-types">Lecture · Tutorial · Workshop</span>
                          <a class="week-folder-btn" href="https://drive.google.com/drive/folders/1qNJjupYx2XkOtdLaYT3ByW-71EEQ4btO?usp=drive_link" target="_blank" rel="noopener noreferrer">Open week folder</a>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <th scope="row" data-label="Week">Week 3</th>
                      <td data-label="Topic">Equations and Inequalities</td>
                      <td data-label="Files">
                        <div class="weekly-files">
                          <span class="weekly-file-types">Lecture · Tutorial · Workshop</span>
                          <a class="week-folder-btn" href="https://drive.google.com/drive/folders/1wbMC-_wErzQVXjOZ49uqaUQ24QJj0YWg?usp=drive_link" target="_blank" rel="noopener noreferrer">Open week folder</a>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </section>
            </div>
          </div>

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

          <div class="notice-grid">
            <article class="assessment-notice">
              <div class="assessment-notice-title">
                <span>Assessment notice</span>
                <span>4CS020</span>
              </div>
              <div class="assessment-notice-body">
                <img
                  src="media/images/unity-scene.jpg"
                  alt="The Unity editor showing a 3D virtual museum scene with a gate, trees and hills"
                  width="1280"
                  height="788"
                  loading="lazy">
                <h3>Interactive 3D Application: coursework</h3>
                <p>The assessment brief, the coursework file and the report are in the Week 3 folder. Dates can change, so check the brief for the current deadline.</p>
                <ul class="assessment-notice-list">
                  <li>Coursework assessment brief</li>
                  <li>Coursework</li>
                  <li>Report</li>
                </ul>
                <a class="assessment-notice-button" href="https://drive.google.com/drive/folders/1OCMkulXXRqcBdI8Mh6VW205lu_BneOkU?usp=drive_link" target="_blank" rel="noopener noreferrer">Open Week 3 folder</a>
              </div>
            </article>
          </div>
          <!-- TODO add notices for other modules when assessment details are supplied -->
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
            <h2 id="aside-quick-links" class="aside-title">Quick links</h2>
            <!-- TODO real content -->
            <ul class="aside-links">
              <li><a href="#module-4cs001">4CS001 IPPS · Python</a></li>
              <li><a href="#module-4cs015">4CS015 Fundamentals of Computing</a></li>
              <li><a href="#module-4cs017">4CS017 ISA</a></li>
              <li><a href="#module-4cs020">4CS020 Interactive 3D Application</a></li>
              <li><a href="#module-4cs021">4CS021 OOP</a></li>
              <li><a href="#module-4mm013">4MM013 Computational Mathematics</a></li>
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
            <!-- TODO real content -->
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
            <li><a href="#module-4cs001">4CS001 IPPS · Python</a></li>
            <li><a href="#module-4cs015">4CS015 Fundamentals of Computing</a></li>
            <li><a href="#module-4cs017">4CS017 ISA</a></li>
            <li><a href="#module-4cs020">4CS020 Interactive 3D Application</a></li>
            <li><a href="#module-4cs021">4CS021 OOP</a></li>
            <li><a href="#module-4mm013">4MM013 Computational Mathematics</a></li>
          </ul>
        </div>
      </div>
    </div>
  </footer>
</body>

</html>
