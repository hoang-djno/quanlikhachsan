<?php
// Redirect root to the frontend entry
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$target = $basePath . '/frontend/index.html';
header('Location: ' . $target);
exit;


