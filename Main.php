<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>POP-Rating System - Login</title>
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f2f2f2;
      background-image: url('images/logo.jpg'); /* 🔁 Update path if needed */
      background-repeat: no-repeat;
      background-size: 300px;
      background-position: top center;
      padding-top: 200px;
    }

    .login-container {
      max-width: 400px;
      margin: auto;
      padding: 30px;
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }

    .login-header {
      text-align: center;
      margin-bottom: 25px;
    }

    .login-header h2 {
      font-weight: bold;
      font-size: 28px;
    }

    .form-control {
      border-radius: 8px;
    }

    .btn-primary {
      border-radius: 8px;
    }
  </style>
</head>
<body>

  <div class="login-container">
    <div class="login-header">
      <h2>POP-Rating System</h2>
    </div>
    <form action="login.php" method="post">
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" class="form-control" id="username" name="username" required placeholder="Enter your username">
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" class="form-control" id="password" name="password" required placeholder="Enter your password">
      </div>

      <button type="submit" class="btn btn-primary btn-block">Login</button>
    </form>
    <div class="text-center mt-3">
      <a href="register.php">Don't have an account? Register</a>
    </div>
  </div>

</body>
</html>
