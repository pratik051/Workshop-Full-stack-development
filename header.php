<?php /* Shared top of every page. Set $pageTitle before including. */ ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'BrainBridge | Student Learning Platform') ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<a class="skip-link" href="#main-content">Skip to main content</a>

<header id="home">
    <nav aria-label="Main navigation">
        <a href="index.php#home">Home</a>
        <a href="index.php#courses">Courses</a>
        <a href="index.php#beginner">Beginner courses</a>
        <a href="index.php#summary">Course overview</a>
        <a href="index.php#notes">Study Notes</a>
        <a href="index.php#tutorials">Tutorials</a>
        <a href="add.php">Add Course</a>
    </nav>

    <h1><?= e($heading ?? 'Welcome to BrainBridge') ?></h1>
    <p>Your Student Learning Resource Platform</p>
</header>
