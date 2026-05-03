<?php
session_start();
require_once 'classes/Movie.class.php';

$data = json_decode(file_get_contents('movies.json'), true);
$tvList = $data['tvShows'];

$title = isset($_GET['title']) ? urldecode($_GET['title']) : '';

$foundTV = null;
foreach ($tvList as $tv) {
    if ($tv['name'] === $title) {
        $foundTV = $tv;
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
      top: 130px;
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
if ($foundTV) {
    $tvObj = new Movie(
        false,
        true,
        $foundTV['name'],
        $foundTV['releaseDate'],
        $foundTV['rating'],
        $foundTV['genre'],
        $foundTV['timeDuration'],
        "images/" . $foundTV['titlePoster'],
        $foundTV['description'],
        $foundTV['score'],
        $foundTV['director'],
        $foundTV['actors']
    );

    // ⭐ Add to Favorites Button
    if (isset($_SESSION['username'])) {
        echo "
        <form method='post' action='addToFavorites.php'>
          <input type='hidden' name='title' value='" . htmlspecialchars($foundTV['name']) . "'>
          <input type='hidden' name='type' value='tv'>
          <input type='hidden' name='link' value='" . htmlspecialchars($_SERVER['REQUEST_URI']) . "'>
          <button type='submit' class='fav-btn'>⭐ Add to Favorites</button>
        </form>";
    }

    // 📺 Print TV show details
    $tvObj->printMovieDetails();

    // ✍️ Submit Review Button (like the one in movieDetails)
    echo "
    <div style='margin-top: 30px; text-align: center;'>
      <a href='tvshowReviewPage.php?title=" . urlencode($tvObj->getTitle()) . "' 
         style='padding: 12px 24px; background-color: #1e1e1e; color: white; text-decoration: none; border-radius: 8px; font-weight: bold;'>
        ✍️ Submit a Review
      </a>
    </div>";
} else {
    echo "<h2 style='color:red; text-align:center;'>TV Show not found! 😭</h2>";
}
?>

<!-- ⭐ FOOTER -->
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
