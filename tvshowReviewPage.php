<?php
session_start();
require_once 'classes/Movie.class.php';

$tvData = json_decode(file_get_contents('movies.json'), true);
$reviewData = json_decode(file_get_contents('reviews.json'), true);
$reviewList = $reviewData['reviews'] ?? [];

$title = isset($_GET['title']) ? urldecode($_GET['title']) : '';
$tvShow = null;

foreach ($tvData['tvShows'] as $tv) {
    if ($tv['name'] === $title) {
        $tvShow = $tv;
        break;
    }
}

$matchedReviews = array_filter($reviewList, function($r) use ($title) {
    return isset($r['title']) && trim(strtolower($r['title'])) === trim(strtolower($title));
});
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo $title ?> - Review Page</title>
</head>
<body style="background-color: #f3f3f3; font-family: Arial, sans-serif; margin: 0;">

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

<div style="padding: 40px; max-width: 1000px; margin: auto;">
  <?php if ($tvShow): ?>
    <h1 style="text-align:center;"><?php echo $tvShow['name']; ?> - Review Page</h1>
    <div style="display: flex; gap: 30px; margin-top: 30px;">
      <div>
        <img src="images/<?php echo $tvShow['titlePoster']; ?>" alt="Poster" style="max-width: 180px; border-radius: 10px; border: 2px solid #888;">
        <p><strong>Score:</strong> <?php echo $tvShow['score']; ?>/10</p>
      </div>

      <div style="flex:1;">
        <h3>User Reviews</h3>
        <?php if (count($matchedReviews) > 0): ?>
          <?php foreach ($matchedReviews as $rev): ?>
            <div style="background:#fff; padding:10px; margin-bottom:10px; border:1px solid #ccc; border-radius:6px;">
              <strong><?php echo htmlspecialchars($rev['authorName']); ?></strong>
              <p><?php echo htmlspecialchars($rev['content']); ?></p>
              <p><strong>Score:</strong> <?php echo htmlspecialchars($rev['score']); ?>/10</p>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p>No reviews yet. Be the first to write one!</p>
        <?php endif; ?>

        <!-- 🌐 External Reviews -->
        <?php if (isset($tvShow['externalReviews'])): ?>
          <h3 style="margin-top: 30px;">External Reviews</h3>
          <div class="external-links">
            <?php foreach ($tvShow['externalReviews'] as $ext): ?>
              <a href="<?php echo $ext['url']; ?>" target="_blank"><?php echo $ext['site']; ?></a><br>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <!-- ✍️ Write a Review -->
        <?php if (isset($_SESSION['username'])): ?>
          <h3 style="margin-top: 30px;">Write a Review</h3>
          <form action="submitReview.php" method="post">
            <input type="hidden" name="title" value="<?php echo $title; ?>">
            <input type="hidden" name="isTV" value="1">
            <textarea name="content" placeholder="Your review..." required style="width: 100%; padding: 10px; margin-top: 10px;"></textarea>
            <input type="number" name="score" placeholder="Score (1-10)" min="1" max="10" required style="width: 100%; padding: 10px; margin-top: 10px;">
            <button type="submit" style="padding: 10px 20px; margin-top: 10px; background: black; color: white; border: none; border-radius: 5px;">Submit</button>
          </form>
        <?php else: ?>
          <p style="color:red; margin-top: 20px;">Please <a href="Main.php">log in</a> to write a review.</p>
        <?php endif; ?>
      </div>
    </div>
  <?php else: ?>
    <h2 style="text-align: center; color: red;">TV Show not found! 😓</h2>
  <?php endif; ?>
</div>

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
