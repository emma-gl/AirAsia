<?php
require_once __DIR__ . '/authorization.php';
$basePath = $basePath ?? '';
$navBase = htmlspecialchars($basePath);
?>
    <nav class="site-nav" aria-label="Main navigation">
      <?php if (can('view_cards')): ?>
        <a href="<?= $navBase ?>card-list.php">Gift Card List</a>
      <?php endif; ?>
      <?php if (can('manage_cards')): ?>
        <a href="<?= $navBase ?>card-add.php">Add Gift Card</a>
      <?php endif; ?>
      <?php if (can('add_customer')): ?>
        <a href="<?= $navBase ?>cust-add.php">Add Customer</a>
      <?php endif; ?>
      <?php if (can('redeem')): ?>
        <a href="<?= $navBase ?>redeem.php">Redeem Gift Card</a>
      <?php endif; ?>
      <?php if (can('view_profile')): ?>
        <a href="<?= $navBase ?>customer-profile.php">My Profile</a>
      <?php endif; ?>
      <?php if (is_logged_in()): ?>
        <span class="nav-user"><?= htmlspecialchars(current_username()) ?> (<?= htmlspecialchars(current_role()) ?>)</span>
        <a href="<?= $navBase ?>logout.php">Log out</a>
      <?php endif; ?>
    </nav>
  </header>

  <main class="panel">
