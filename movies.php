<?php
require_once 'classes/Movie.class.php';

$moviesData = json_decode(file_get_contents('movies.json'), true);
$movieList = $moviesData['movies'];

$movieObjects = [];

foreach ($movieList as $item) {
    $movie = new Movie(
        true,
        false,
        $item['name'],
        $item['releaseDate'],
        $item['rating'],
        $item['genre'],
        $item['timeDuration'],
        "images/" . $item['titlePoster'], // 👈 Correct poster path
        $item['description'],
        $item['score'],
        $item['director'],
        $item['actors']
    );
    $movieObjects[] = $movie;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Movies - POP-Rating</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f3f3f3;
    }

    header {
      background-color: #1e1e1e;
      padding: 15px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .search-bar {
      padding: 8px;
      font-size: 16px;
      width: 300px;
      border-radius: 20px;
      border: none;
    }

    .profile-icon {
      height: 30px;
      width: 30px;
      border-radius: 50%;
    }

    .nav-controls {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .nav-menu {
      padding: 8px;
      font-size: 16px;
      border-radius: 6px;
    }

    footer {
      background-color: #2a2a2a;
      color: white;
      text-align: center;
      padding: 15px;
      margin-top: 60px;
    }
  </style>
</head>
<body>

<!-- ⭐ HEADER -->
<header>
  <img src="images/logo.jpg" alt="POP-Rating Logo" style="height: 40px;">
  <input type="text" class="search-bar" placeholder="Search website...">
  <div class="nav-controls">
    <img src="images/profile-icon.png" alt="Profile" class="profile-icon">
    <label for="menu" style="color: white; font-weight: bold;">Menu:</label>
    <select id="menu" class="nav-menu" onchange="navigatePage(this)">
      <option disabled selected>Select</option>
      <option value="HomePage.php">Home</option>
      <option value="movies.php">Movies</option>
      <option value="tvshows.php">TV Shows</option>
      <option value="favorites.php">⭐ Favorites</option>
      <option value="uploadProfile.php">Upload Profile Pic</option>
      <option value="streamingOverview.php">📺 Streaming Info</option>
      <option value="ranking.php">🏆 Rankings</option>
      <option value="logout.php">Logout</option>
    </select>
  </div>
</header>

<!-- ⭐ MOVIE CARDS -->
<h1 style="text-align:center; font-size: 2.5rem; margin-top: 30px;">🎬 All Movies</h1>
<div style="display: flex; flex-wrap: wrap; justify-content: center; padding: 20px;">
  <?php
    foreach ($movieObjects as $m) {
        $m->printMovieCard();
    }
  ?>
</div>

<!-- ⭐ FOOTER -->
<footer>
  © 2025 POP-Rating. All rights reserved. | Contact: contact@poprating.com
</footer>

<script>
  function navigatePage(select) {
    const page = select.value;
    if (page) window.location.href = page;
  }
</script>

</body>
</html>
