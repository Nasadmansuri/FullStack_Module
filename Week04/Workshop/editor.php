<?php
declare(strict_types=1);

// Shared by add.php and edit.php.
if (!isset($pdo)) {
    http_response_code(404);
    exit;
}
require __DIR__ . '/images.php';
$editing = $id !== null;
$record = $editing ? findModule($pdo, $id) : null;
if ($editing && !$record) {
    fail(404, 'Module not found.');
}

$title = $record['title'] ?? '';
$description = $record['description'] ?? '';
$code = $record['module_code'] ?? '';
$level = $record['difficulty'] ?? '';
$semester = (string) ($record['semester_id'] ?? '1');
$shortName = $record['short_name'] ?? '';
$semesters = $pdo->query('SELECT semester_id, semester_number, level_no FROM `semester` ORDER BY semester_number')->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkPost();
    $title = field($_POST, 'title');
    $description = field($_POST, 'description');
    $code = strtoupper(field($_POST, 'module_code'));
    $level = field($_POST, 'difficulty');
    $semester = field($_POST, 'semester_id');
    $shortName = field($_POST, 'short_name');

    if (!preg_match('/^[A-Z0-9]{6}$/D', $code)) {
        $errors[] = 'Use six letters or digits for the module code, for example 4CS001.';
    }
    $semesterIds = array_map('strval', array_column($semesters, 'semester_id'));
    if (!in_array($semester, $semesterIds, true)) {
        $errors[] = 'Choose a semester from the list.';
    }
    if (!preg_match('/^.{0,10}$/uD', $shortName)) {
        $errors[] = 'The short name can contain up to 10 characters.';
    }
    if (!preg_match('/^.{1,100}$/uD', $title)) {
        $errors[] = 'Enter a title with 1 to 100 characters.';
    }
    if (!preg_match('/^.{1,255}$/usD', $description)) {
        $errors[] = 'Enter a description with 1 to 255 characters.';
    }
    if (!in_array($level, LEVELS, true)) {
        $errors[] = 'Choose a difficulty from the list.';
    }

    $image = null;
    if (!$errors) {
        try {
            $image = saveUpload($_FILES['file'] ?? null);
        } catch (RuntimeException $e) {
            $errors[] = $e->getMessage();
        }
    }
    if (!$errors) {
        $values = compact('code', 'title', 'description', 'level', 'semester', 'image');
        $values['short_name'] = $shortName === '' ? null : $shortName;
        try {
            $pdo->beginTransaction();
            if ($editing) {
                // Lock and read the current filename before replacing it.
                $current = findModule($pdo, $id, true);
                if (!$current) {
                    $pdo->rollBack();
                    removeImage($image);
                    fail(404, 'The module has already been deleted.');
                }
                $stmt = $pdo->prepare('UPDATE `module`
                    SET module_code = :code, title = :title, description = :description,
                        difficulty = :level, semester_id = :semester, short_name = :short_name,
                        module_image = COALESCE(:image, module_image)
                    WHERE module_id = :id');
                $values['id'] = $id;
            } else {
                $stmt = $pdo->prepare('INSERT INTO `module` (module_code, title, description, difficulty, semester_id, short_name, module_image)
                    VALUES (:code, :title, :description, :level, :semester, :short_name, :image)');
            }
            $stmt->execute($values);
            $pdo->commit();
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            removeImage($image);
            error_log('Workshop save failed. SQLSTATE ' . $e->getCode());
            $errors[] = ($e->errorInfo[1] ?? null) === 1062
                ? 'This module code is already in use.'
                : 'Could not save the module. Please try again.';
        }
        if (!$errors) {
            if ($editing && $image !== null) {
                removeImage($current['module_image']);
            }
            redirectHome($editing ? 'Module updated.' : 'Module added.');
        }
    }
}

$heading = $editing ? 'Edit module' : 'Add module';
pageHeader($heading);
?>
<section class="module-panel">
    <h1><?= h($heading) ?></h1>
    <?php if ($errors): ?>
        <div class="form-error" role="alert">
            <?php foreach ($errors as $error): ?><p><?= h($error) ?></p><?php endforeach; ?>
            <p>If you selected an image, select it again.</p>
        </div>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="module-editor">
        <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
        <div class="form-pair">
            <label>Module code<input name="module_code" value="<?= h($code) ?>" required
                pattern="[a-zA-Z0-9]{6}" maxlength="6" placeholder="4CS001"></label>
            <label>Short name (optional)<input name="short_name" maxlength="10" value="<?= h($shortName) ?>"></label>
        </div>
        <label>Title<input type="text" name="title" required maxlength="100" value="<?= h($title) ?>"></label>
        <div class="form-pair">
            <label>Difficulty
                <select name="difficulty" required>
                    <option value="">Choose difficulty</option>
                    <?php levelOptions($level); ?>
                </select>
            </label>
            <label>Semester
                <select name="semester_id" required>
                    <?php foreach ($semesters as $item): ?>
                        <option value="<?= (int) $item['semester_id'] ?>" <?= (string) $item['semester_id'] === $semester ? 'selected' : '' ?>>
                            Semester <?= (int) $item['semester_number'] ?> · Level <?= (int) $item['level_no'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <label>Description<textarea name="description" rows="4" required maxlength="255"><?= h($description) ?></textarea></label>
        <?php if (imageExists($record['module_image'] ?? null)): ?>
            <img class="preview" src="uploads/<?= h($record['module_image']) ?>" alt="Current image">
            <small>Leave the file empty to keep this image.</small>
        <?php endif; ?>
        <label for="file">Image (optional, JPG, PNG or WebP up to 2 MB)
            <input type="file" name="file" id="file" accept="image/jpeg,image/png,image/webp">
        </label>
        <div class="form-actions"><button type="submit"><?= $editing ? 'Save changes' : 'Add module' ?></button>
            <a href="index.php#courses">Cancel</a></div>
    </form>
</section>
<?php pageFooter(); ?>
