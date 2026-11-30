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

    <body>

      <form method="post" action="submit.php">
        Username <input type="text" name="Username" placeholder="" required> <br>
        <!--Looked up how to make something required.-->
        Email <input type="email" name="Email" required> <br>
        Password <input type="password" name="Password" placeholder=""required>

        <br> <input type="submit" value="Submit Form">
        <input type="reset" value="Reset Form">
      </form> 
      <hr>
      <a href="index.php"> Go back to the homepage!</a>
    </body> 

