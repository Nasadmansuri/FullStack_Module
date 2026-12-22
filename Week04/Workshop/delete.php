<?php
declare(strict_types=1);
require __DIR__ . '/common.php';
require __DIR__ . '/images.php';

$id = moduleId();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkPost();
    try {
        $pdo->beginTransaction();
        $record = findModule($pdo, $id, true);
        if (!$record) {
            $pdo->rollBack();
            fail(404, 'Module not found.');
        }
        $stmt = $pdo->prepare('DELETE FROM `module` WHERE module_id = ?');
        $stmt->execute([$id]);
        $pdo->commit();
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Workshop delete failed. SQLSTATE ' . $e->getCode());
        fail(500, 'Could not delete the module. Try again.');
    }
    removeImage($record['module_image']);
    redirectHome('Module deleted.');
}

$record = findModule($pdo, $id);
if (!$record) {
    fail(404, 'Module not found.');
}
$counts = $pdo->prepare('SELECT
    (SELECT COUNT(*) FROM `week` WHERE module_id = ?) AS weeks,
    (SELECT COUNT(*) FROM `resource` r JOIN `week` w ON w.week_id = r.week_id WHERE w.module_id = ?) AS files,
    (SELECT COUNT(*) FROM assessment WHERE module_id = ?) AS assessments');
$counts->execute([$id, $id, $id]);
$related = $counts->fetch();
pageHeader('Delete module');
?>
<section class="module-panel">
    <h1>Delete module?</h1>
    <p>This will permanently delete <strong><?= h($record['title']) ?></strong> and its uploaded image.</p>
    <p>The database will also delete all linked rows, including
        <?= (int) $related['weeks'] ?> weeks, <?= (int) $related['files'] ?> resource records
        and <?= (int) $related['assessments'] ?> assessments. Drive files will stay in place.</p>
    <form method="post" class="form-actions">
        <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
        <button type="submit" class="danger">Delete module</button>
        <a href="index.php#courses">Cancel</a>
    </form>
</section>
<?php pageFooter(); ?>
