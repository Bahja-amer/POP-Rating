<?php
session_start();
$username = $_SESSION['username'] ?? null;

// Default profile picture
$profilePic = 'images/profile-icon.png';

// Check users.json and see if user has uploaded a profile pic
if ($username && file_exists('users.json')) {
    $users = json_decode(file_get_contents('users.json'), true);
    
    if (
        isset($users[$username]['profilePic']) &&
        file_exists($users[$username]['profilePic'])
        ) {
            $profilePic = $users[$username]['profilePic'];
        }
}
?>

<header style="background-color: #1e1e1e; padding: 15px 20px; display: flex; align-items: center; justify-content: space-between;">
  <img src="images/logo.jpg" alt="POP-Rating Logo" style="height: 40px;">

  <input type="text" style="padding: 8px; font-size: 16px; width: 300px; border-radius: 20px; border: none;" placeholder="Search website...">

  <div style="display: flex; align-items: center; gap: 10px;">
    <img src="<?php echo htmlspecialchars($profilePic); ?>" alt="Profile" style="height: 30px; width: 30px; border-radius: 50%; object-fit: cover;">

    <label for="menu" style="color: white; font-weight: bold;">Menu:</label>
    <select id="menu" onchange="navigatePage(this)" style="padding: 8px; font-size: 16px; border-radius: 6px;">
      <option disabled selected>Select</option>
      <option value="HomePage.php">Home</option>
      <option value="movies.php">Movies</option>
      <option value="tvshows.php">TV Shows</option>
      <option value="favorites.php">Favorites</option>
      <option value="uploadProfile.php">Edit Profile Pic</option>
      <option value="streamingOverview.php">📺 Streaming Info</option>
      <option value="ranking.php">🏆 Rankings</option>      
      <option value="logout.php">Logout</option>
    </select>

    <?php if ($username): ?>
      <span style="color:white; font-weight:bold;">Welcome, <?php echo htmlspecialchars($username); ?>!</span>
    <?php endif; ?>
  </div>
</header>

<script>
function navigatePage(select) {
  const page = select.value;
  if (page) window.location.href = page;
}
</script>
