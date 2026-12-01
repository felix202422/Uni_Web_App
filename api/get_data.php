<?php

declare(strict_types=1);

$storageFile = dirname(__DIR__) . '/storage/data.json';
$records = [];

if (is_file($storageFile)) {
    $contents = file_get_contents($storageFile);
    $decoded = $contents === false ? null : json_decode($contents, true);

    if (is_array($decoded)) {
        $records = $decoded;
    }
}

$records = array_reverse($records);
$saved = isset($_GET['saved']);
$savedId = isset($_GET['id']) ? trim((string)$_GET['id']) : '';

function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function programmeLabel(string $value): string
{
    $value = trim($value);

    if ($value === '') {
        return '';
    }

    if (strpos($value, 'btech-') === 0) {
        return 'Bachelor of Technology in ' . ucwords(str_replace('-', ' ', substr($value, 6)));
    }

    if (strpos($value, 'diploma-') === 0) {
        return 'Diploma in ' . ucwords(str_replace('-', ' ', substr($value, 8)));
    }

    return ucwords(str_replace('-', ' ', $value));
}

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Submitted Applications | DarCity University</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="../style.css" rel="stylesheet">
</head>
<body>
  <main class="container portal-main">
    <section class="page-intro">
      <h1>Submitted Applications</h1>
    </section>

    <?php if ($saved): ?>
      <div class="alert alert-success" role="alert">
        Application saved successfully.
        <?php if ($savedId !== ''): ?>
          <strong>Record:</strong> <?= h($savedId) ?>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <section class="review-card">
      <div class="review-card-header">Saved Records (<?= count($records) ?>)</div>

      <?php if (!$records): ?>
        <div class="alert alert-secondary mb-0">No applications have been submitted yet.</div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-striped align-middle mb-0">
            <thead>
              <tr>
                <th>ID</th>
                <th>Saved At</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Date of Birth</th>
                <th>Gender</th>
                <th>Nationality</th>
                <th>Address</th>
                <th>Previous School</th>
                <th>Education Level</th>
                <th>Exam Year</th>
                <th>Certificate</th>
                <th>Grade</th>
                <th>Award Level</th>
                <th>Programme</th>
                <th>Declaration</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($records as $record): ?>
                <tr>
                  <td><code><?= h(isset($record['id']) ? (string)$record['id'] : '') ?></code></td>
                  <td><?= h(isset($record['created_at']) ? (string)$record['created_at'] : '') ?></td>
                  <td><?= h(isset($record['full_name']) ? (string)$record['full_name'] : '') ?></td>
                  <td><?= h(isset($record['email']) ? (string)$record['email'] : '') ?></td>
                  <td><?= h(isset($record['phone']) ? (string)$record['phone'] : '') ?></td>
                  <td><?= h(isset($record['dob']) ? (string)$record['dob'] : '') ?></td>
                  <td><?= h(isset($record['gender']) ? (string)$record['gender'] : '') ?></td>
                  <td><?= h(isset($record['nationality']) ? (string)$record['nationality'] : '') ?></td>
                  <td><?= h(isset($record['address']) ? (string)$record['address'] : '') ?></td>
                  <td><?= h(isset($record['school']) ? (string)$record['school'] : '') ?></td>
                  <td><?= h(isset($record['education_level']) ? (string)$record['education_level'] : '') ?></td>
                  <td><?= h(isset($record['exam_year']) ? (string)$record['exam_year'] : '') ?></td>
                  <td><?= h(isset($record['certificate']) ? (string)$record['certificate'] : '') ?></td>
                  <td><?= h(isset($record['grades']) ? (string)$record['grades'] : '') ?></td>
                  <td><?= h(ucfirst(isset($record['programme_level']) ? (string)$record['programme_level'] : '')) ?></td>
                  <td><?= h(programmeLabel(isset($record['programme']) ? (string)$record['programme'] : '')) ?></td>
                  <td><?= h(($record['declaration'] ?? '') === 'yes' ? 'Yes' : 'No') ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>

    <div class="step-actions mt-3">
      <a class="btn shadow-sm btn-outline-secondary" href="../index.html">Return Home</a>
      <div class="step-actions-end">
        <a class="btn shadow-sm btn-primary" href="../application.html">Back to Application</a>
      </div>
    </div>
  </main>
</body>
</html>
