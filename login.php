<?php
require_once __DIR__ . '/includes/session.php';

resume_session();
if (is_logged_in()) {
    header('Location: ' . start_page_for_role($_SESSION['role']));
    exit;
}

$loginFailed = ($_GET['error'] ?? '') === '1';
$loggedOut   = ($_GET['logged_out'] ?? '') === '1';

$pageTitle      = 'Login';
$bodyClass      = 'login-page';
$showSiteHeader = false;
require_once __DIR__ . '/includes/header.php';
?>
  <main>
    <section class="panel">
      <h1 class="title-box">AirAsia Rewards Redemption</h1>

      <?php if ($loginFailed): ?>
        <p class="alert alert-error" role="alert">Invalid username or password. Please try again.</p>
      <?php elseif ($loggedOut): ?>
        <p class="alert alert-success" role="status">You have been logged out.</p>
      <?php endif; ?>

      <form action="authenticate.php" method="post" class="stacked-form">
        <div class="form-group">
          <label for="username">Username:</label>
          <input type="text" id="username" name="username" maxlength="100"
                 autocomplete="username" required autofocus>
        </div>

        <div class="form-group">
          <label for="password">Password:</label>
          <input type="password" id="password" name="password"
                 autocomplete="current-password" required>
        </div>

        <div class="button-row">
          <button type="submit" class="btn btn-wide">Log in</button>
        </div>
      </form>
    </section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
