<?php
if (!isset($assessments)) {
    http_response_code(404);
    exit;
}
?>
<div class="notice-grid">
    <?php if (!$assessments): ?><p>No assessment notices yet.</p><?php endif; ?>
    <?php foreach ($assessments as $assessment): ?>
        <article class="assessment-notice">
            <div class="assessment-notice-title">
                <span>Assessment notice</span>
                <span><?= h($assessment['module_code']) ?></span>
            </div>
            <div class="assessment-notice-body">
                <h3><?= h($assessment['title']) ?></h3>
                <?php if ((int) $assessment['module_id'] === 4 && isset($notes[4][3])): ?>
                    <img src="media/images/unity-scene.jpg" alt="A virtual museum scene in the Unity editor" width="1280" height="788" loading="lazy">
                    <p>Check the brief in the Week 3 folder for the current deadline.</p>
                    <ul class="assessment-notice-list">
                        <?php foreach ($notes[4][3]['files'] as $file): ?>
                            <?php if (in_array($file['type_name'], ['Coursework', 'Report'], true)): ?>
                                <li><?= h($file['file_name']) ?></li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                    <a class="assessment-notice-button" href="<?= h(DRIVE_FOLDERS[4][3]) ?>" target="_blank" rel="noopener noreferrer">Open Week 3 folder</a>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
</div>
