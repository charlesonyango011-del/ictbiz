<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();
$db = getDB() or exit('Database unavailable.');

$id = (int)($_GET['id'] ?? 0);
$row = ['title' => '', 'description' => '', 'objectives' => '', 'entry_requirements' => '', 'duration' => '', 'fee' => '',
        'training_mode' => '', 'provider_type' => 'own', 'accrediting_body' => '', 'is_active' => 1];
$unitsText = '';
if ($id) {
    $st = $db->prepare('SELECT * FROM courses WHERE id = ?');
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) { flash('Course not found.', 'error'); redirect('courses.php'); }
    $st = $db->prepare('SELECT unit_code, unit_title FROM course_units WHERE course_id = ? ORDER BY id');
    $st->execute([$id]);
    $unitsText = implode("\n", array_map(fn($u) => ($u['unit_code'] ? $u['unit_code'] . ' | ' : '') . $u['unit_title'], $st->fetchAll()));
}

// ---- Delete one material file ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && post('action') === 'del_material' && $id) {
    csrf_check();
    $st = $db->prepare('SELECT id, file_path FROM course_materials WHERE id = ? AND course_id = ?');
    $st->execute([(int)post('material_id'), $id]);
    if ($m = $st->fetch()) {
        $db->prepare('DELETE FROM course_materials WHERE id = ?')->execute([$m['id']]);
        delete_file($m['file_path']);
        flash('File removed.');
    }
    redirect('course_form.php?id=' . $id);
}

$errors = [];
$f = $row;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && post('action') !== 'del_material') {
    csrf_check();
    $f = [
        'title' => post('title'), 'description' => post('description'), 'objectives' => post('objectives'),
        'entry_requirements' => post('entry_requirements'), 'duration' => post('duration'), 'fee' => post('fee'),
        'training_mode' => post('training_mode'), 'provider_type' => post('provider_type'),
        'accrediting_body' => post('accrediting_body'), 'is_active' => isset($_POST['is_active']) ? 1 : 0,
    ];
    $unitsText = trim($_POST['units'] ?? '');

    if (mb_strlen($f['title']) < 3 || mb_strlen($f['title']) > 150) $errors[] = 'Title must be 3-150 characters.';
    if ($f['fee'] !== '' && (!is_numeric($f['fee']) || $f['fee'] < 0)) $errors[] = 'Fee must be a number or blank.';
    if (!in_array($f['provider_type'], ['own', 'accredited'], true)) $errors[] = 'Choose who provides the training.';
    if ($f['provider_type'] === 'accredited' && $f['accrediting_body'] === '') $errors[] = 'Enter the accredited institution/body name (only if it is true).';
    foreach (['duration' => 100, 'training_mode' => 150, 'accrediting_body' => 150] as $k => $max)
        if (mb_strlen($f[$k]) > $max) $errors[] = ucfirst(str_replace('_', ' ', $k)) . ' is too long.';

    if (!$errors) {
        try {
            $db->beginTransaction();
            $fee = $f['fee'] === '' ? null : $f['fee'];
            $body = $f['provider_type'] === 'accredited' ? $f['accrediting_body'] : null;
            if ($id) {
                $db->prepare('UPDATE courses SET title=?, slug=?, description=?, objectives=?, entry_requirements=?, duration=?, fee=?, training_mode=?, provider_type=?, accrediting_body=?, is_active=? WHERE id=?')
                   ->execute([$f['title'], unique_slug($db, 'courses', $f['title'], $id), $f['description'], $f['objectives'], $f['entry_requirements'], $f['duration'], $fee, $f['training_mode'], $f['provider_type'], $body, $f['is_active'], $id]);
            } else {
                $db->prepare('INSERT INTO courses (title, slug, description, objectives, entry_requirements, duration, fee, training_mode, provider_type, accrediting_body, is_active) VALUES (?,?,?,?,?,?,?,?,?,?,?)')
                   ->execute([$f['title'], unique_slug($db, 'courses', $f['title']), $f['description'], $f['objectives'], $f['entry_requirements'], $f['duration'], $fee, $f['training_mode'], $f['provider_type'], $body, $f['is_active']]);
                $id = (int)$db->lastInsertId();
            }
            // Replace units: one per line, "CODE | Title" or just "Title"
            $db->prepare('DELETE FROM course_units WHERE course_id = ?')->execute([$id]);
            $ins = $db->prepare('INSERT INTO course_units (course_id, unit_code, unit_title) VALUES (?,?,?)');
            foreach (lines($unitsText) as $line) {
                $parts = array_map('trim', explode('|', $line, 2));
                [$code, $title] = count($parts) === 2 ? $parts : [null, $parts[0]];
                $ins->execute([$id, $code ? mb_substr($code, 0, 30) : null, mb_substr($title, 0, 200)]);
            }
            $db->commit();
        } catch (PDOException $e) {
            if ($db->inTransaction()) $db->rollBack();
            error_log($e->getMessage());
            $errors[] = 'Database error. Could not save the course.';
        }
    }
    // Optional notes/exercise upload (after the course exists)
    if (!$errors && !empty($_FILES['material']['name'])) {
        try {
            $path = upload_file($_FILES['material'], 'materials', DOC_TYPES, 10 * 1048576);
            $title = post('material_title') ?: pathinfo($_FILES['material']['name'], PATHINFO_FILENAME);
            $db->prepare('INSERT INTO course_materials (course_id, title, file_path, is_public) VALUES (?,?,?,?)')
               ->execute([$id, mb_substr($title, 0, 200), $path, isset($_POST['material_public']) ? 1 : 0]);
        } catch (RuntimeException $e) { $errors[] = 'Course saved, but the file failed: ' . $e->getMessage(); }
    }
    if (!$errors) { flash('Course saved.'); redirect('course_form.php?id=' . $id); }
}

$materials = [];
if ($id) {
    $st = $db->prepare('SELECT * FROM course_materials WHERE course_id = ? ORDER BY id');
    $st->execute([$id]);
    $materials = $st->fetchAll();
}
$adminPage = 'courses';
require __DIR__ . '/_header.php';
?>
<div class="admin-top"><h1><?= $id ? 'Edit' : 'Add' ?> course</h1><a href="courses.php">← Back</a></div>
<form class="form" method="post" enctype="multipart/form-data" novalidate action="course_form.php<?= $id ? '?id=' . $id : '' ?>">
  <?php if ($errors): ?><div class="alert alert-error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <?= csrf_field() ?>
  <div><label>Title *</label><input type="text" name="title" maxlength="150" value="<?= e($f['title']) ?>" required></div>
  <div><label>Description</label><textarea name="description" rows="4"><?= e($f['description']) ?></textarea></div>
  <div><label>Learning objectives <small>(one per line)</small></label><textarea name="objectives" rows="4"><?= e($f['objectives']) ?></textarea></div>
  <div><label>Entry requirements <small>(one per line)</small></label><textarea name="entry_requirements" rows="3"><?= e($f['entry_requirements']) ?></textarea></div>
  <div><label>Units <small>(one per line: <code>CODE | Unit title</code> or just the title)</small></label><textarea name="units" rows="5"><?= e($unitsText) ?></textarea></div>
  <div class="form-row">
    <div><label>Duration</label><input type="text" name="duration" maxlength="100" placeholder="e.g. 12 months" value="<?= e($f['duration']) ?>"></div>
    <div><label>Fee (KES)</label><input type="number" name="fee" min="0" step="0.01" value="<?= e((string)$f['fee']) ?>"></div>
    <div><label>Training options</label><input type="text" name="training_mode" maxlength="150" placeholder="Physical, Online, Weekend" value="<?= e($f['training_mode']) ?>"></div>
  </div>
  <div class="form-row">
    <div><label>Who provides the training? *</label>
      <select name="provider_type">
        <option value="own" <?= $f['provider_type'] === 'own' ? 'selected' : '' ?>>I teach it myself (own training)</option>
        <option value="accredited" <?= $f['provider_type'] === 'accredited' ? 'selected' : '' ?>>Through an accredited institution</option>
      </select></div>
    <div><label>Accredited institution / body</label><input type="text" name="accrediting_body" maxlength="150" value="<?= e($f['accrediting_body']) ?>"><small>Fill in only if it is true.</small></div>
  </div>
  <label><input type="checkbox" name="is_active" <?= $f['is_active'] ? 'checked' : '' ?>> Active (visible on the website)</label>

  <hr>
  <h3>Add notes / practical exercises <small>(PDF, DOCX, PPTX or ZIP, max 10MB)</small></h3>
  <div class="form-row">
    <div><label>File title</label><input type="text" name="material_title" maxlength="200"></div>
    <div><label>File</label><input type="file" name="material"></div>
  </div>
  <label><input type="checkbox" name="material_public" checked> Public download (only upload material you are permitted to share)</label>
  <button class="btn btn-primary">Save course</button>
</form>

<?php if ($materials): ?>
  <h3 style="margin:1.5rem 0 .6rem">Uploaded files</h3>
  <div class="table-wrap"><table class="table">
    <?php foreach ($materials as $m): ?>
      <tr><td><?= e($m['title']) ?></td><td><span class="badge <?= $m['is_public'] ? 'green' : 'amber' ?>"><?= $m['is_public'] ? 'Public' : 'Hidden' ?></span></td>
        <td><form method="post" data-confirm="Remove this file?"><?= csrf_field() ?><input type="hidden" name="action" value="del_material"><input type="hidden" name="material_id" value="<?= (int)$m['id'] ?>"><button class="btn btn-danger btn-sm">Remove</button></form></td></tr>
    <?php endforeach; ?>
  </table></div>
<?php endif; ?>
<?php require __DIR__ . '/_footer.php'; ?>
