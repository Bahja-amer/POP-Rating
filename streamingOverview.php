<?php include('header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Streaming Service Overview</title>
  <style>
    body {
      background-color: #f3f3f3;
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }

    .content {
      max-width: 900px;
      margin: 30px auto;
      padding: 20px;
      background: white;
      border-radius: 10px;
    }

    h1, h2 {
      color: #333;
    }

    /* 🎯 Specific image style for this page only */
    .streaming-banner {
      width: 100%;
      max-height: 400px;
      object-fit: cover;
      border-radius: 8px;
    }

    .plans {
      display: flex;
      justify-content: space-around;
      margin-top: 20px;
      flex-wrap: wrap;
      gap: 10px;
    }

    .plan {
      background: #eee;
      padding: 15px;
      border-radius: 8px;
      text-align: center;
      width: 30%;
      min-width: 200px;
    }

    iframe {
      margin-top: 20px;
      width: 100%;
      height: 315px;
      border-radius: 8px;
    }
  </style>
</head>
<body>

<div class="content">
  <h1>📺 Streaming Service Overview</h1>

  <h2>About POP-Rating's Streaming Partner</h2>
  <p>We focus on Netflix as our featured streaming platform. With over 230 million subscribers globally, Netflix offers unmatched content ranging from original TV shows, movies, and documentaries. 🌍🎬</p>

  <img src="images/netflix-banner.jpg" alt="Netflix Overview" class="streaming-banner">

  <h2>Subscription Plans 💰</h2>
  <div class="plans">
    <div class="plan">
      <h3>Basic</h3>
      <p>$6.99/month</p>
      <p>720p · Ads Included</p>
    </div>
    <div class="plan">
      <h3>Standard</h3>
      <p>$15.49/month</p>
      <p>1080p · No Ads</p>
    </div>
    <div class="plan">
      <h3>Premium</h3>
      <p>$19.99/month</p>
      <p>4K+HDR · Multiple Devices</p>
    </div>
  </div>

  <h2>Where You Can Watch 📱💻📺</h2>
  <ul>
    <li>Smart TVs (Samsung, LG, Sony...)</li>
    <li>Mobile Apps (iOS & Android)</li>
    <li>Web Browsers</li>
    <li>Streaming Devices (Fire TV, Roku, Chromecast)</li>
  </ul>

  <h2>🎥 Sample Experience</h2>
  <img src="images/netflix-smaple.jpg" alt="Netflix Overview" class="streaming-banner">
</div>

<footer style="background-color: #2a2a2a; color: white; text-align: center; padding: 15px; margin-top: 60px;">
  © 2025 POP-Rating. All rights reserved. | Streaming Overview Page 🍿
</footer>

</body>
</html>
