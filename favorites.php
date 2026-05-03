<?php

/*
  User Favorites Page
 This page is the required "additional application view".
 It allows users to save, view, and remove favorite Movies & TV Shows.
 It uses JSON to persist data uniquely for each user.
 */

session_start();

$username = $_SESSION['username'] ?? '';
if (!$username) {
    header("Location: Main.php");
    exit();
}

$favoritesData = json_decode(file_get_contents("favorites.json"), true);
$moviesData = json_decode(file_get_contents("movies.json"), true);

$userFavorites = $favoritesData[$username] ?? [];
$allMovies = array_merge($moviesData['movies'], $moviesData['tvShows']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Favorites</title>
  <style>
    body {
      background-color: #f3f3f3;
      font-family: Arial, sans-serif;
      margin: 0;
    }
    header {
      background-color: #1e1e1e;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .logo {
      display: flex;
      align-items: center;
      font-weight: bold;
      font-size: 20px;
      color: gold;
    }
    .right {
      display: flex;
      align-items: center;
      gap: 10px;
      color: white;
    }
    select {
      padding: 8px;
      font-size: 16px;
      border-radius: 6px;
    }
    .favorites-container {
      max-width: 900px;
      margin: 50px auto;
      padding: 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    .favorites-container h1 {
      text-align: center;
    }
    .favorite {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px;
      border-bottom: 1px solid #ddd;
    }
    .favorite a {
      text-decoration: none;
      color: #1e1e1e;
      font-weight: bold;
    }
    .remove-btn {
      background-color: crimson;
      color: white;
      border: none;
      padding: 8px 12px;
      border-radius: 6px;
      cursor: pointer;
    }
    .remove-btn:hover {
      background-color: darkred;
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
  <div class="logo">🍿 POP-Rating</div>
  <div class="right">
    Welcome, <?php echo htmlspecialchars($username); ?>!
    <select onchange="navigatePage(this)">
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

<!-- ⭐ FAVORITES LIST -->
<div class="favorites-container">
  <h1>⭐ Your Favorites</h1>
  <?php if (count($userFavorites) === 0): ?>
    <p style="text-align:center;">You haven't added anything to favorites yet!</p>
  <?php else: ?>
    <?php foreach ($userFavorites as $fav): ?>
      <?php
        $matched = null;
        foreach ($allMovies as $item) {
            if ($item['name'] === $fav['title']) {
                $matched = $item;
                break;
            }
        }
        $detailPage = ($fav['type'] === 'tv') ? 'tvshowDetails.php' : 'movieDetails.php';
      ?>
      <?php if ($matched): ?>
        <div class="favorite">
          <a href="<?php echo $detailPage; ?>?title=<?php echo urlencode($matched['name']); ?>">
            <?php echo htmlspecialchars($matched['name']); ?>
          </a>
          <form method="post" action="removeFavorite.php" style="margin: 0;">
            <input type="hidden" name="title" value="<?php echo htmlspecialchars($matched['name']); ?>">
            <input type="hidden" name="type" value="<?php echo $fav['type']; ?>">
            <button type="submit" class="remove-btn">Remove</button>
          </form>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  <?php endif; ?>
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
