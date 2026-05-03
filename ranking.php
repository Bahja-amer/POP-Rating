<?php
include('header.php');

$movieData = json_decode(file_get_contents('movies.json'), true);
$movies = $movieData['movies'] ?? [];
$tvShows = $movieData['tvShows'] ?? [];

usort($movies, fn($a, $b) => $b['score'] <=> $a['score']);
usort($tvShows, fn($a, $b) => $b['score'] <=> $a['score']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Top Rankings</title>
  <style>
    body {
      background-color: #fafafa;
      font-family: Arial;
      margin: 0;
    }
    h1 {
      margin-top: 30px;
      text-align: center;
      color: #333;
    }
    .section {
      max-width: 900px;
      margin: 30px auto;
      padding: 20px;
      background: white;
      border-radius: 10px;
    }
    .item {
      margin: 12px 0;
      padding: 10px;
      background: #eee;
      border-radius: 6px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .item a {
      text-decoration: none;
      color: #1e1e1e;
      font-weight: bold;
    }
    .item span {
      background-color: gold;
      padding: 6px 12px;
      border-radius: 8px;
      font-weight: bold;
    }
  </style>
</head>
<body>

<!-- ❌ REMOVED DUPLICATE HEADER -->

<div class="section">
  <h2>🎬 Top Movies</h2>
  <?php foreach ($movies as $movie): ?>
    <div class="item">
      <a href="movieDetails.php?title=<?php echo urlencode($movie['name']); ?>">
        <?php echo htmlspecialchars($movie['name']); ?>
      </a>
      <span><?php echo $movie['score']; ?>/10</span>
    </div>
  <?php endforeach; ?>
</div>

<div class="section">
  <h2>📺 Top TV Shows</h2>
  <?php foreach ($tvShows as $tv): ?>
    <div class="item">
      <a href="tvshowDetails.php?title=<?php echo urlencode($tv['name']); ?>">
        <?php echo htmlspecialchars($tv['name']); ?>
      </a>
      <span><?php echo $tv['score']; ?>/10</span>
    </div>
  <?php endforeach; ?>
</div>

<footer>
  © 2025 POP-Rating. All rights reserved. | Unique Ranking Feature ⭐
</footer>

</body>
</html>
