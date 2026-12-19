<?php
// Shared top of every page: <head>, header with logo, navigation.
$pageTitle = $pageTitle ?? 'AbhiEdu';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($pageTitle) ?></title>
<link rel="stylesheet" href="design.css">
</head>
<body>

<header>
  <div class="brand">
    <img src="image/AbhiEdu Glossy Education Badge.png" alt="AbhiEdu logo: a glossy education badge">
    <h1>AbhiEdu</h1>
  </div>
  <p>Free learning resources for students</p>
  <nav>
    <ul>
      <li><a href="index.php#courses">Courses</a></li>
      <li><a href="add.php">Add course</a></li>
      <li><a href="index.php#resources">Resources</a></li>
      <li><a href="index.php#media">Videos &amp; Audio</a></li>
      <li><a href="index.php#contact">Contact</a></li>
    </ul>
  </nav>
</header>
