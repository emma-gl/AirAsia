<?php
require_once __DIR__ . '/includes/authorization.php';
require_permission('view_profile');
require_once __DIR__ . '/includes/db.php';

$userId = current_user_id();

$stmt = $pdo->prepare('SELECT userId, userName, firstName, lastName, role FROM USER WHERE userId = :userId');
$stmt->execute([':userId' => $userId]);
$user = $stmt->fetch();

if ($user === false) {
    header('Location: logout.php');
    exit;
}

$accounts    = get_user_accounts($pdo, $userId);
$totalPoints = array_sum(array_map(fn ($a) => (int) $a['points'], $accounts));

$stmt = $pdo->prepare(
    'SELECT r.redeemId, r.date, r.pointsRedeemed, r.accountId, g.cardName, g.cardValue
       FROM REDEMPTION r
       JOIN ACCOUNT a  ON a.accountId = r.accountId
       JOIN GIFTCARD g ON g.cardId = r.cardId
      WHERE a.userId = :userId
      ORDER BY r.date DESC, r.redeemId DESC
      LIMIT 10'
);
$stmt->execute([':userId' => $userId]);
$redemptions = $stmt->fetchAll();

$pageTitle = 'My Profile';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>
    <h1>My Profile</h1>

    <div class="points-banner">
      <span class="points-banner-label">Available Reward Points</span>
      <span class="points-banner-value"><?= htmlspecialchars(number_format($totalPoints)) ?></span>
    </div>

    <h2>Customer Information</h2>
    <dl class="info-list">
      <div><dt>Username:</dt><dd><?= htmlspecialchars($user['userName']) ?></dd></div>
      <div><dt>First Name:</dt><dd><?= htmlspecialchars($user['firstName']) ?></dd></div>
      <div><dt>Last Name:</dt><dd><?= htmlspecialchars($user['lastName']) ?></dd></div>
      <div><dt>Role:</dt><dd><?= htmlspecialchars($user['role']) ?></dd></div>
    </dl>

    <h2>Rewards Account<?= count($accounts) === 1 ? '' : 's' ?></h2>
    <?php if (!$accounts): ?>
      <p>You do not have a rewards account yet. Please contact an administrator.</p>
    <?php else: ?>
      <div class="table-wrap">
        <table class="data-table">
          <thead><tr><th>Account ID</th><th>Account Type</th><th>Available Points</th></tr></thead>
          <tbody>
            <?php foreach ($accounts as $account): ?>
              <tr>
                <td><?= htmlspecialchars((string) $account['accountId']) ?></td>
                <td><?= htmlspecialchars($account['accountType']) ?></td>
                <td><?= htmlspecialchars(number_format((int) $account['points'])) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

    <h2>Recent Redemptions</h2>
    <?php if (!$redemptions): ?>
      <p>You have not redeemed any gift cards yet.</p>
    <?php else: ?>
      <div class="table-wrap">
        <table class="data-table">
          <thead><tr><th>Date</th><th>Gift Card</th><th>Value</th><th>Points Redeemed</th><th>Account ID</th></tr></thead>
          <tbody>
            <?php foreach ($redemptions as $redemption): ?>
              <tr>
                <td><?= htmlspecialchars($redemption['date']) ?></td>
                <td><?= htmlspecialchars($redemption['cardName']) ?></td>
                <td>$<?= htmlspecialchars(number_format((float) $redemption['cardValue'], 2)) ?></td>
                <td><?= htmlspecialchars(number_format((int) $redemption['pointsRedeemed'])) ?></td>
                <td><?= htmlspecialchars((string) $redemption['accountId']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

    <div class="button-row">
      <a href="redeem.php" class="btn">Redeem a Gift Card</a>
      <a href="card-list.php" class="btn btn-secondary">Return to Gift Card List</a>
    </div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
