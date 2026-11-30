<?php
require_once __DIR__ . '/includes/authorization.php';
require_permission('redeem');
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/validation.php';

$redeemId   = validate_record_id($_GET['redeem_id'] ?? null);
$redemption = false;

if ($redeemId !== null) {
    $stmt = $pdo->prepare(
        'SELECT r.redeemId, r.date, r.pointsRedeemed,
                g.cardName, g.cardType, g.cardValue,
                a.accountId, a.accountType, a.points AS balance
           FROM REDEMPTION r
           JOIN ACCOUNT a  ON a.accountId = r.accountId
           JOIN GIFTCARD g ON g.cardId = r.cardId
          WHERE r.redeemId = :redeemId AND a.userId = :userId'
    );
    $stmt->execute([':redeemId' => $redeemId, ':userId' => current_user_id()]);
    $redemption = $stmt->fetch();
}

if ($redemption === false) {
    show_message_page(404, 'Redemption Not Found', 'That redemption could not be found for your login.', 'redeem.php', 'Redeem a Gift Card');
}

$pageTitle = 'Redemption Complete';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>
    <h1>Redemption Complete</h1>
    <p class="alert alert-success" role="status">
      You redeemed <?= htmlspecialchars($redemption['cardName']) ?> for
      <?= htmlspecialchars(number_format((int) $redemption['pointsRedeemed'])) ?> points.
    </p>

    <div class="details">
      <img src="images/gift-card.svg" alt="<?= htmlspecialchars($redemption['cardName']) ?> gift card">
      <dl>
        <div><dt>Gift Card:</dt><dd><?= htmlspecialchars($redemption['cardName']) ?></dd></div>
        <div><dt>Card Value:</dt><dd>$<?= htmlspecialchars(number_format((float) $redemption['cardValue'], 2)) ?></dd></div>
        <div><dt>Points Redeemed:</dt><dd><?= htmlspecialchars(number_format((int) $redemption['pointsRedeemed'])) ?></dd></div>
        <div><dt>Date:</dt><dd><?= htmlspecialchars($redemption['date']) ?></dd></div>
        <div><dt>Account:</dt><dd><?= htmlspecialchars($redemption['accountType']) ?> (ID <?= htmlspecialchars((string) $redemption['accountId']) ?>)</dd></div>
        <div><dt>Updated Balance:</dt><dd><?= htmlspecialchars(number_format((int) $redemption['balance'])) ?> points</dd></div>
      </dl>
    </div>

    <div class="button-row">
      <a href="redeem.php" class="btn">Redeem Another Gift Card</a>
      <?php if (can('view_profile')): ?>
        <a href="customer-profile.php" class="btn btn-secondary">View My Profile</a>
      <?php endif; ?>
      <a href="card-list.php" class="btn btn-secondary">Return to Gift Card List</a>
    </div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
