<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_once __DIR__ . '/../../config/auth.php';
require_login();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="/admin/index.php">Admin Panel</a>
    <span class="navbar-text">Signed in as <?= e(current_user()['name'] ?? '') ?></span>
    <a class="btn btn-outline-light ms-3" href="/public/logout.php">Logout</a>
  </div>
</nav>
<div class="container">
<div class="row">
  <aside class="col-lg-3 mb-4">
    <div class="list-group">
      <a href="/admin/index.php" class="list-group-item list-group-item-action">Dashboard</a>
      <a href="/admin/posts/index.php" class="list-group-item list-group-item-action">Posts</a>
      <a href="/admin/categories/index.php" class="list-group-item list-group-item-action">Categories</a>
      <a href="/admin/users/index.php" class="list-group-item list-group-item-action">Users</a>
    </div>
  </aside>
  <main class="col-lg-9">
