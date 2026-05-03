
<?php
require_once 'classes/Movie.class.php';

$tvData = json_decode(file_get_contents('movies.json'), true);
$tvList = $tvData['tvShows'];

$tvObjects = [];

foreach ($tvList as $item) {
    $tv = new Movie(
        false,
        true,
        $item['name'],
        $item['releaseDate'],
        $item['rating'],
        $item['genre'],
        $item['timeDuration'],
        "images/" . $item['titlePoster'],
        $item['description'],
        $item['score'],
        $item['director'],
        $item['actors']
    );
    $tvObjects[] = $tv;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All TV Shows</title>
</head>
<body style="background-color: #f4f4f4; font-family: Arial, sans-serif; margin:0;">

<!-- HEADER -->
<header style="background-color: #1e1e1e; padding: 15px 20px; display: flex; align-items: center; justify-content: space-between;">
  <img src="images/logo.jpg" alt="POP-Rating Logo" style="height: 40px;">
  <input type="text" style="padding: 8px; font-size: 16px; width: 300px; border-radius: 20px; border: none;" placeholder="Search website...">
  <div style="display: flex; align-items: center; gap: 10px;">
    <img src="images/profile-icon.png" alt="Profile" style="height: 30px; width: 30px; border-radius: 50%;">
    <label for="menu" style="color: white; font-weight: bold;">Menu:</label>
    <select id="menu" onchange="navigatePage(this)" style="padding: 8px; font-size: 16px; border-radius: 6px;">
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

<h1 style="text-align:center; font-size: 2.5rem; margin-top: 30px;">📺 All TV Shows</h1>
<div style="display: flex; flex-wrap: wrap; justify-content: center; padding: 20px;">
  <?php foreach ($tvObjects as $t) { $t->printMovieCard(); } ?>
</div>

<!-- FOOTER -->
<footer style="background-color: #2a2a2a; color: white; text-align: center; padding: 15px; margin-top: 60px;">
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
