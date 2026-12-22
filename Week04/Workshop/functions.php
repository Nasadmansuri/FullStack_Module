<?php
declare(strict_types=1);

// Week 2 helpers now use the flat rows returned by PDO.
function formatDuration(int $weeks): string
{
    return $weeks === 1 ? '1 week' : $weeks . ' weeks';
}

function getCoursesByLevel(array $courses, string $level): array
{
    return array_filter($courses, fn($course) => $course['course_level'] === $level);
}

function getCourseSummaries(array $courses): array
{
    return array_map(
        fn($course) => $course['title'] . ' (' . formatDuration((int) $course['weeks']) . ')',
        $courses
    );
}

function getTotalWeeks(array $courses): int
{
    return array_reduce($courses, fn($total, $course) => $total + (int) $course['weeks'], 0);
}

// Only these six codes have Week 2 notes and artwork. Never unlink these images.
const NOTE_IMAGES = [
    '4CS001' => 'hero.jpg',
    '4CS015' => 'figure-diagram.jpg',
    '4CS017' => 'hero.jpg',
    '4CS020' => 'unity-scene.jpg',
    '4CS021' => 'hero.jpg',
    '4MM013' => 'figure-diagram.jpg',
];

function moduleCard(array $module, bool $editable = true): void
{
    $code = $module['code'];
    $slug = strtolower($code);
    $hasNotes = (int) $module['weeks'] > 0;
    $src = imageExists($module['image'])
        ? 'uploads/' . $module['image']
        : 'media/images/' . (NOTE_IMAGES[$code] ?? 'hero.jpg');
    ?>
    <article class="module-row" id="<?= $editable ? 'module-' : 'beginner-' ?><?= h($slug) ?>">
        <span class="module-code"><?= h($code) ?></span>
        <div class="module-info">
            <img class="module-image" src="<?= h($src) ?>" alt="" loading="lazy">
            <h4><?= h($module['title']) ?></h4>
            <p class="module-description"><?= h($module['description']) ?></p>
            <p class="module-short-form"><?php if ($module['short_name'] !== null): ?><?= h($module['short_name']) ?> · <?php endif; ?><?= h($module['course_level']) ?> · Semester <?= (int) $module['semester'] ?></p>
            <p class="module-weeks"><?= $hasNotes ? formatDuration((int) $module['weeks']) : 'No weeks scheduled' ?></p>
        </div>
        <div class="module-actions">
            <?php if ($hasNotes): ?>
                <ul class="module-tags"><li>Lecture</li><li>Tutorial</li><li>Workshop</li></ul>
                <a href="#notes-<?= h($slug) ?>" class="module-btn">Open notes</a>
            <?php else: ?>
                <span class="module-weeks">No weekly notes yet</span>
            <?php endif; ?>
            <?php if ($editable): ?>
                <div class="record-links">
                    <a href="edit.php?id=<?= (int) $module['id'] ?>">Edit</a>
                    <a href="delete.php?id=<?= (int) $module['id'] ?>">Delete</a>
                </div>
            <?php endif; ?>
        </div>
    </article>
    <?php
}

function moduleLinks(array $courses, int $perPage): void
{
    foreach ($courses as $i => $course) {
        $target = 'index.php?page=' . (intdiv($i, $perPage) + 1) . '#module-' . strtolower($course['code']);
        echo '<li><a href="' . h($target) . '">' . h($course['code'] . ' ' . $course['title']) . '</a></li>';
    }
}
