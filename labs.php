<?php
require_once __DIR__ . '/functions.php';
startPage('Lecture 08 - Practical Labs', 'All eight exercises are part of the same CRUD application.');
?>
<section class="card"><ol class="lab-list">
<li><a href="setup.php"><span class="number">01</span> Database Preparation</a></li>
<li><a href="create.php"><span class="number">02</span> CREATE</a></li>
<li><a href="index.php"><span class="number">03</span> READ</a></li>
<li><a href="index.php"><span class="number">04</span> Read One Record (View)</a></li>
<li><a href="index.php"><span class="number">05</span> UPDATE (Edit)</a></li>
<li><a href="index.php"><span class="number">06</span> DELETE</a></li>
<li><a href="index.php#q"><span class="number">07</span> Search</a></li>
<li><span class="number">08</span> Refactor with OOP — Database and StudentRepository classes are used throughout the application.</li>
</ol><p class="note">Use the View, Edit and Delete actions beside each student. All database queries are in StudentRepository except schema inspection. CSRF tokens protect POST forms from requests initiated by other websites.</p></section>
<?php endPage(); ?>
