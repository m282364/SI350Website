<?php
session_start();
require_once 'user_storage.php';

$users = getUsersSafe();
$me = $_SESSION['Username'] ?? '';

// Verify the logged-in user has the admin role in data/users.json
if (empty($_SESSION['LoggedIn']) || ($users[$me]['role'] ?? '') !== 'admin') {
    header("Location: index.php");
    exit;
}

$message = '';

// Handle form submissions for updating points or enabling/disabling accounts
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['action'])) {
    $who = $_POST['username'];
    $action = $_POST['action'];

    if ($action === 'points') {
        $points = filter_var(
            $_POST['points'] ?? '',
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0, 'max_range' => 100000]]
        );

        if ($points === false) {
            $message = 'Points must be a whole number from 0 to 100000.';
        } else {
            updateUsersSafe(function (&$users) use ($who, $points) {
                if (!isset($users[$who])) {
                    return false;
                }
                $users[$who]['points'] = $points;
                return true;
            });
            $message = 'Updated points for ' . $who . '.';
        }
    } elseif (($action === 'disable' || $action === 'enable') && $who !== $me) {
        updateUsersSafe(function (&$users) use ($who, $action) {
            if (!isset($users[$who])) {
                return false;
            }
            $users[$who]['disabled'] = ($action === 'disable');
            return true;
        });
        $message = 'Updated account status for ' . $who . '.';
    }

    $users = getUsersSafe();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Sorelle Ristorante Italiano</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <link type="text/css" rel="stylesheet" href="styles.css">
</head>
<body>

  <div class="container mt-4">
    <h1>Admin: Accounts and Points</h1>
    <p>
      <a href="/~m282364/SI350/SI350Website/index.php">Home</a> |
      <a href="/~m282364/SI350/SI350Website/logout.php">Log Out</a>
    </p>

    <?php if ($message !== ''): ?>
      <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <table class="table table-bordered align-middle">
      <thead>
        <tr>
          <th>Username</th>
          <th>Role</th>
          <th>Points</th>
          <th>Status</th>
          <th>Account</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $name => $u): ?>
          <tr>
            <td><?php echo htmlspecialchars($name); ?></td>
            <td><?php echo htmlspecialchars($u['role'] ?? 'member'); ?></td>

            <td>
              <form method="post" action="admin.php" class="d-flex gap-2">
                <input type="hidden" name="username" value="<?php echo htmlspecialchars($name); ?>">
                <input type="number" name="points" class="form-control" style="max-width: 130px;"
                       min="0" max="100000" value="<?php echo (int)($u['points'] ?? 0); ?>" required>
                <button type="submit" name="action" value="points" class="btn btn-primary btn-sm">Save</button>
              </form>
            </td>

            <td><?php echo empty($u['disabled']) ? 'Active' : 'Disabled'; ?></td>

            <td>
              <?php if ($name === $me): ?>
                <span class="text-muted">Current Admin</span>
              <?php else: ?>
                <form method="post" action="admin.php">
                  <input type="hidden" name="username" value="<?php echo htmlspecialchars($name); ?>">
                  <?php if (empty($u['disabled'])): ?>
                    <button type="submit" name="action" value="disable" class="btn btn-warning btn-sm">Disable</button>
                  <?php else: ?>
                    <button type="submit" name="action" value="enable" class="btn btn-success btn-sm">Re-enable</button>
                  <?php endif; ?>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

</body>
</html>
