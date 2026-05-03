<?php
session_start();
$username = $_SESSION['username'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>POP-Rating</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* ✅ RESPONSIVE STYLES */
    @media (max-width: 768px) {
      header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }

      .search-bar {
        width: 100%;
      }

      .nav-controls {
        flex-direction: column;
        align-items: flex-start;
        width: 100%;
      }

      .nav-menu {
        width: 100%;
      }

      .logo-container img {
        height: 80px;
        margin-left: 15px;
      }

      .container {
        padding: 10px;
        text-align: center;
      }

      .fan-favorite img {
        width: 100%;
        max-width: 300px;
      }

      footer {
        font-size: 14px;
      }
    }
  </style>
</head>
<body>

<!-- 🔥 HEADER STAYS ON TOP -->
<header>
  <input type="text" class="search-bar" placeholder="Search website...">
  <div class="nav-controls">
    <img src="images/profile-icon.png" alt="Profile" class="profile-icon">
    <label for="menu" class="menu-label">Menu:</label>
    <select id="menu" class="nav-menu" onchange="navigatePage(this)">
      <option disabled selected>Select</option>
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

<!-- ✅ LOGO UNDER HEADER TO THE LEFT LIKE YOU ASKED -->
<div class="logo-container">
  <img src="images/logo.jpg" alt="POP-Rating Logo">
</div>

<!-- 🎬 MAIN CONTENT -->
<div class="container">
  <h1>
    <?php echo $username ? "WELCOME TO POP-RATING, $username! 🍿" : "WELCOME TO POP-RATING!"; ?>
  </h1>
  <p class="subtext">Grab your POPCORNS and get POP-RATING!! 🍿</p>
  <p class="subtext">Your ultimate destination for movie and TV show recommendations, scores and everything in between!!</p>

  <div class="fan-favorite">
    <h2>⭐ Fan Favorite: Breaking Bad (Score: 10/10)</h2>
    <img src="images/breakingbad-poster.jpg" alt="Breaking Bad Poster">
  </div>
</div>

<!-- 🧾 FOOTER -->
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
