<?php
session_start();
require_once "is_admin.php";
require_once "user_storage.php";

$loggedin =
    isset($_SESSION["LoggedIn"]) &&
    $_SESSION["LoggedIn"] === true &&
    !empty($_SESSION["Username"]);
$points = 0;

if ($loggedin) {
    $users = getUsersSafe();
    $points = $users[$_SESSION["Username"]]["points"] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home - Sorelle Ristorante Italiano</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <link type="text/css" rel="stylesheet" href="styles.css">
</head>
<body>

<?php if ($loggedin): ?>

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
            <a class="nav-link active" aria-current="page" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="menu.php">Menu</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="reserve.php">Make a Reservation</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="rewards.php">Rewards</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="logout.php">Log Out</a>
          </li>
<?php if (
    is_admin()
): ?><li class="nav-item"><a class="nav-link" href="admin.php">Admin</a></li><?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

<?php else: ?>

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
            <a class="nav-link active" aria-current="page" href="index.php">Home</a>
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

<?php endif; ?>

  <header>
    <h1>Welcome to Sorelle Ristorante Italiano</h1>
    <p>Authentic Italian dining brought to you by sisters and founders Melania Gonzalez, Gabrielle Fortner, and Amanda Ballard.</p>
    <a href="reserve.php">Reserve a Table</a>
    <a href="menu.php">Browse Menu</a>
  </header>
<div style="display: flex; align-items: center; gap: 20px;">
  <h2>Our Story</h2>
  <p>
    At Sorelle Ristorante Italiano, we blend traditional family recipes with modern convenience. Whether you are visiting us for an evening meal or planning ahead from home, our online platform makes dining with us effortless.
  </p>
 <img src="images/alfredo.jpg" alt="alfredo past image" style="width: 200px;">
</div>
<div style="display: flex; align-items: center; gap: 20px;">
 <img src="images/caprese.jpg"style="width: 200px;">

  <h3>Online Reservations</h3>
  <p>Skip the phone call. View real-time table availability as a visitor, or log in as a member to book and manage your reservation directly.</p>
  <a href="reserve.php">View Available Times</a>
</div>
<div style="display: flex; align-items: center; gap: 20px;">
  <h3>Searchable Menu</h3>
  <p>Explore our authentic Italian dishes with photos and easily search for your favorite pasta, antipasti, or desserts before you arrive.</p>
  <a href="menu.php">Explore the Menu</a>
   <img src="images/garlic_knots.jpg"style="width: 200px;">

</div>
<div style="display: flex; align-items: center; gap: 20px;">
 <img src="images/tiramisu.jpg"  style="width: 200px;">

  <h3>Sorelle Loyalty Rewards</h3>
  <p>Log in to your member account to track your spending, check your loyalty points remotely, and unlock milestones toward a free meal.</p>
  <a href="rewards.php">Check Your Points</a>
  </div>
  <br>

  <footer>
    <p><a href="aboutus.php">Contact Us</a></p>
  </footer>

</body>
</html>

