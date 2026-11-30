<?php
session_start();

$wasLoggedIn = isset($_SESSION['LoggedIn']) && $_SESSION['LoggedIn'] === true;

if ($wasLoggedIn) {
    $_SESSION = [];
    session_unset();
    session_destroy();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Log Out - Sorelle Ristorante Italiano</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <link type="text/css" rel="stylesheet" href="styles.css">
</head>
<body>

  <nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
      <img src="images/LOGO.png" alt="Logo" width="200" height="200" style="padding: 20px;">
      <a class="navbar-brand" href="index.php">Sorelle Ristorante Italiano</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="menu.php">Menu</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="reserve.php">Reservation Times</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="registration.php">Register</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="loginpage.php">Log In</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container mt-4">
    <?php if ($wasLoggedIn): ?>
      <h2>Logged Out</h2>
      <p>You have been successfully logged out of your Sorelle Ristorante Italiano account.</p>
      <p><a href="loginpage.php">Log back in</a> or <a href="index.php">return to the homepage</a>.</p>
    <?php else: ?>
      <h2>Not Logged In</h2>
      <p>You are not currently logged in. Please log in <a href="loginpage.php">here</a>.</p>
    <?php endif; ?>
  </div>

  <footer>
    <p><a href="aboutus.php">Contact Us</a></p>
  </footer>

</body>
</html>
