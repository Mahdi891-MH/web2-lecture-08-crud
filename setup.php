<?php
require_once __DIR__ . '/functions.php';
$columns = []; $students = []; $error = '';
try {
    $pdo = databaseConnection();
    $columns = $pdo->query('DESCRIBE students')->fetchAll();
    $students = (new StudentRepository($pdo))->all();
} catch (PDOException $exception) {
    error_log('Lecture 8 database error: ' . $exception->getCode());
    http_response_code(500); $error = 'Import the backup and check the database connection.';
}
startPage('Lab 01 - Database Preparation', 'Inspect the students table and sample records.');
?>
<section class="card"><p>Import <code>database/webdev2_lecture08_backup.sql</code> in phpMyAdmin. The table uses a primary key, AUTO_INCREMENT and a unique email.</p>
<?php if ($error !== ''): showErrors([$error]); else: ?>
<div class="table-wrap"><table><thead><tr><th>Field</th><th>Type</th><th>Key</th><th>Extra</th></tr></thead><tbody>
<?php foreach ($columns as $column): ?><tr><?php foreach (['Field','Type','Key','Extra'] as $key): ?><td><?= e($column[$key]) ?></td><?php endforeach; ?></tr><?php endforeach; ?>
</tbody></table></div><p><?= count($students) ?> student record(s).</p><a href="index.php">Browse records</a>
<?php endif; ?></section><?php endPage(); ?>
