<?php
require_once __DIR__ . '/includes/authorization.php';
require_permission('redeem');
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/validation.php';

$accounts = get_user_accounts($pdo, current_user_id());

if (!$accounts) {
    show_message_page(
        403,
        'No Rewards Account',
        'Your login does not have a rewards account, so there are no points to redeem. Please contact an administrator.',
        'card-list.php',
        'Return to Gift Card List'
    );
}

$bestBalance = max(array_map(fn ($a) => (int) $a['points'], $accounts));
$totalPoints = array_sum(array_map(fn ($a) => (int) $a['points'], $accounts));

if (isset($_GET['card_id'])) {
    require_once __DIR__ . '/includes/load-card.php';

    $required           = (int) $card['points'];
    $eligibleAccounts   = array_values(array_filter($accounts, fn ($a) => (int) $a['points'] >= $required));
    $pointsShort        = max(0, $required - $bestBalance);
} else {
    $cards = $pdo->query('SELECT cardId, cardName, cardType, cardValue, points FROM GIFTCARD ORDER BY points, cardName')->fetchAll();
}

$pageTitle = isset($card) ? 'Confirm Redemption' : 'Redeem a Gift Card';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>
<?php if (isset($card)): ?>
    <a href="redeem.php" class="back-link">&larr; Choose a different Gift Card</a>
    <h1>Confirm Redemption</h1>

    <div class="details">
      <img src="images/gift-card.svg" alt="<?= htmlspecialchars($card['cardName']) ?> gift card">
      <dl>
        <div><dt>Gift Card:</dt><dd><?= htmlspecialchars($card['cardName']) ?></dd></div>
        <div><dt>Card Type:</dt><dd><?= htmlspecialchars($card['cardType']) ?></dd></div>
        <div><dt>Card Value:</dt><dd>$<?= htmlspecialchars(number_format((float) $card['cardValue'], 2)) ?></dd></div>
        <div><dt>Points Required:</dt><dd><?= htmlspecialchars(number_format($required)) ?></dd></div>
        <?php if (count($accounts) === 1): ?>
          <div><dt>Your Points:</dt><dd><?= htmlspecialchars(number_format((int) $accounts[0]['points'])) ?></dd></div>
          <?php if ($eligibleAccounts): ?>
            <div><dt>Points After:</dt><dd><?= htmlspecialchars(number_format((int) $accounts[0]['points'] - $required)) ?></dd></div>
          <?php endif; ?>
        <?php endif; ?>
      </dl>
    </div>

    <?php if (!$eligibleAccounts): ?>
      <p class="alert alert-error" role="alert">
        You do not have enough points to redeem this Gift Card.
        It requires <?= htmlspecialchars(number_format($required)) ?> points, and your highest account balance is
        <?= htmlspecialchars(number_format($bestBalance)) ?> points.
        You need <?= htmlspecialchars(number_format($pointsShort)) ?> more points.
      </p>
      <div class="button-row">
        <a href="redeem.php" class="btn">Choose Another Gift Card</a>
        <a href="card-list.php" class="btn btn-secondary">Return to Gift Card List</a>
      </div>
    <?php else: ?>
      <form action="process-redemption.php" method="post" class="stacked-form">
        <input type="hidden" name="card_id" value="<?= htmlspecialchars((string) $card['cardId']) ?>">

        <?php if (count($eligibleAccounts) === 1): ?>
          <input type="hidden" name="account_id" value="<?= htmlspecialchars((string) $eligibleAccounts[0]['accountId']) ?>">
          <p class="centered">
            <?= htmlspecialchars(number_format($required)) ?> points will be deducted from your
            <?= htmlspecialchars($eligibleAccounts[0]['accountType']) ?> account (Account ID <?= htmlspecialchars((string) $eligibleAccounts[0]['accountId']) ?>).
          </p>
        <?php else: ?>
          <div class="form-group">
            <label for="account_id">Deduct points from:</label>
            <select id="account_id" name="account_id" required>
              <?php foreach ($eligibleAccounts as $account): ?>
                <option value="<?= htmlspecialchars((string) $account['accountId']) ?>">
                  <?= htmlspecialchars($account['accountType']) ?> account #<?= htmlspecialchars((string) $account['accountId']) ?>
                  (<?= htmlspecialchars(number_format((int) $account['points'])) ?> points)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        <?php endif; ?>

        <div class="button-row">
          <button type="submit" class="btn">Confirm Redemption</button>
          <a href="redeem.php" class="btn btn-secondary">Cancel</a>
        </div>
      </form>
    <?php endif; ?>
<?php else: ?>
    <div class="page-heading">
      <div>
        <h1>Redeem a Gift Card</h1>
        <p class="sub-heading">Select a Gift Card to redeem with your reward points</p>
      </div>
    </div>

    <div class="points-banner">
      <span class="points-banner-label">Available Reward Points</span>
      <span class="points-banner-value"><?= htmlspecialchars(number_format($totalPoints)) ?></span>
    </div>

    <?php if (!$cards): ?>
      <p>There are no Gift Cards available to redeem right now.</p>
    <?php else: ?>
      <ul class="card-grid">
        <?php foreach ($cards as $item): ?>
          <?php
            $selectUrl  = 'redeem.php?card_id=' . urlencode((string) $item['cardId']);
            $affordable = (int) $item['points'] <= $bestBalance;
          ?>
          <li class="gift-card<?= $affordable ? '' : ' gift-card-locked' ?>">
            <a href="<?= htmlspecialchars($selectUrl) ?>">
              <img src="images/gift-card.svg" alt="<?= htmlspecialchars($item['cardName']) ?> - select to redeem">
            </a>
            <h2><a href="<?= htmlspecialchars($selectUrl) ?>"><?= htmlspecialchars($item['cardName']) ?></a></h2>
            <p class="card-meta">$<?= htmlspecialchars(number_format((float) $item['cardValue'], 2)) ?> value</p>
            <p class="points"><?= htmlspecialchars(number_format((int) $item['points'])) ?> points</p>
            <?php if (!$affordable): ?>
              <p class="card-meta">You need <?= htmlspecialchars(number_format((int) $item['points'] - $bestBalance)) ?> more points</p>
            <?php endif; ?>
            <a href="<?= htmlspecialchars($selectUrl) ?>" class="btn btn-small<?= $affordable ? '' : ' btn-secondary' ?>">Select</a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
