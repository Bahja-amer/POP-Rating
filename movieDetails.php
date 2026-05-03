<?php
session_start();
require_once 'classes/Movie.class.php';

$movieData = json_decode(file_get_contents('movies.json'), true);
$movieList = $movieData['movies'];
$title = isset($_GET['title']) ? urldecode($_GET['title']) : '';

$foundMovie = null;
foreach ($movieList as $movie) {
    if ($movie['name'] === $title) {
        $foundMovie = $movie;
        break;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo $title ?> - Details</title>
  <style>
    .fav-btn {
      position: absolute;
      top: 150px;
      right: 50px;
      background-color: gold;
      color: black;
      border: none;
      font-weight: bold;
      padding: 10px 18px;
      border-radius: 8px;
      cursor: pointer;
    }
    .fav-btn:hover {
      background-color: #ffcc00;
    }
  </style>
</head>
<body style="margin:0; background-color: #f3f3f3; font-family: Arial, sans-serif; position: relative;">

<!-- ⭐ HEADER -->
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

<?php
if ($foundMovie) {
    $movieObj = new Movie(
        true,
        false,
        $foundMovie['name'],
        $foundMovie['releaseDate'],
        $foundMovie['rating'],
        $foundMovie['genre'],
        $foundMovie['timeDuration'],
        "images/" . $foundMovie['titlePoster'],
        $foundMovie['description'],
        $foundMovie['score'],
        $foundMovie['director'],
        $foundMovie['actors']
    );

    $movieObj->printMovieDetails();

    if (isset($_SESSION['username'])) {
        echo "
        <form method='post' action='addToFavorites.php'>
            <input type='hidden' name='title' value='" . htmlspecialchars($foundMovie['name']) . "'>
            <input type='hidden' name='type' value='movie'>
            <input type='hidden' name='link' value='" . htmlspecialchars($_SERVER['REQUEST_URI']) . "'>
            <button type='submit' class='fav-btn'>⭐ Add to Favorites</button>
        </form>";
    }

    echo "
    <div style='margin-top: 30px; text-align: center;'>
      <a href='reviewPage.php?title=" . urlencode($foundMovie['name']) . "' 
         style='padding: 12px 24px; background-color: #1e1e1e; color: white; text-decoration: none; border-radius: 8px; font-weight: bold;'>
        ⭐ Read & Write Reviews
      </a>
    </div>";
} else {
    echo "<h2 style='color:red; text-align:center;'>Movie not found! 😭</h2>";
}
?>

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
