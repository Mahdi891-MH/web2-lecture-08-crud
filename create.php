<?php
require_once __DIR__ . '/functions.php';
renderStudentForm(readStudent([]), [], csrfToken());
