<?php
if (!isset($notes)) {
    http_response_code(404);
    exit;
}
$group = null;
?>
<div class="weekly-notes">
    <?php if (!$notes): ?><p>No weekly notes yet.</p><?php endif; ?>
    <?php foreach ($allModules as $course): ?>
        <?php
        $courseId = (int) $course['id'];
        if (empty($notes[$courseId])) {
            continue;
        }
        $slug = strtolower($course['code']);
        $folders = DRIVE_FOLDERS[$courseId] ?? [];
        ?>
        <?php if ($group !== $course['semester']): ?>
            <?php $group = $course['semester']; ?>
            <h3 class="notes-semester-heading">Semester <?= (int) $group ?></h3>
        <?php endif; ?>
        <section class="weekly-module" id="notes-<?= h($slug) ?>" aria-labelledby="notes-<?= h($slug) ?>-heading">
            <h3 id="notes-<?= h($slug) ?>-heading"><?= h($course['code'] . ' ' . $course['title']) ?></h3>
            <?php if (isset($folders[0])): ?>
                <p class="module-drive-link">
                    <a href="<?= h($folders[0]) ?>" target="_blank" rel="noopener noreferrer">
                        Open the <?= h($course['code']) ?> folder in Drive <span class="drive-chip">Drive</span>
                    </a>
                </p>
            <?php endif; ?>
            <table class="weekly-table">
                <caption class="visually-hidden">Weekly notes for <?= h($course['title']) ?></caption>
                <thead>
                    <tr><th scope="col">Week</th><th scope="col">Topic</th><th scope="col">Files</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($notes[$courseId] as $num => $week): ?>
                        <tr>
                            <th scope="row" data-label="Week">Week <?= $num ?></th>
                            <td data-label="Topic"><?= h($week['topic']) ?></td>
                            <td data-label="Files">
                                <div class="weekly-files">
                                    <?php if ($week['files']): ?>
                                        <details class="resource-list">
                                            <summary>View files (<?= count($week['files']) ?>)</summary>
                                            <ul>
                                                <?php foreach ($week['files'] as $file): ?>
                                                    <li><strong><?= h($file['type_name']) ?></strong><br><?= h($file['file_name']) ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </details>
                                    <?php else: ?>
                                        <span>No files listed</span>
                                    <?php endif; ?>
                                    <?php if (isset($folders[$num])): ?>
                                        <a class="week-folder-btn" href="<?= h($folders[$num]) ?>" target="_blank" rel="noopener noreferrer">Open week folder</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    <?php endforeach; ?>
</div>
