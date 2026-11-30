<?php
require_once __DIR__ . '/includes/authorization.php';
require_permission('redeem');
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/validation.php';

final class RedemptionFailed extends RuntimeException
{
    public function __construct(
        public readonly int $status,
        public readonly string $title,
        string $message
    ) {
        parent::__construct($message);
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: redeem.php');
    exit;
}

$userId    = current_user_id();
$cardId    = validate_card_id($_POST['card_id'] ?? null);
$accountId = validate_record_id($_POST['account_id'] ?? null);

try {
    if ($cardId === null || $accountId === null) {
        throw new RedemptionFailed(400, 'Redemption Not Completed', 'The redemption request was missing or invalid. Please select a Gift Card again.');
    }

    $pdo->beginTransaction();

    $card = get_gift_card($pdo, $cardId);
    if ($card === null) {
        throw new RedemptionFailed(404, 'Gift Card Not Found', 'That Gift Card no longer exists. Please choose another Gift Card.');
    }

    $account = get_user_account($pdo, $accountId, $userId);
    if ($account === null) {
        throw new RedemptionFailed(403, 'Redemption Not Completed', 'That rewards account was not found for your login.');
    }

    $required = (int) $card['points'];
    $balance  = (int) $account['points'];

    if ($balance < $required) {
        throw new RedemptionFailed(
            409,
            'Not Enough Points',
            'You do not have enough points to redeem ' . $card['cardName'] . '. It requires '
                . number_format($required) . ' points and your account has ' . number_format($balance)
                . ' points. You need ' . number_format($required - $balance) . ' more points. No points were deducted.'
        );
    }

    $stmt = $pdo->prepare(
        'INSERT INTO REDEMPTION (date, accountId, cardId, pointsRedeemed)
         VALUES (:date, :accountId, :cardId, :pointsRedeemed)'
    );
    $stmt->execute([
        ':date'           => date('Y-m-d H:i:s'),
        ':accountId'      => $accountId,
        ':cardId'         => $cardId,
        ':pointsRedeemed' => $required,
    ]);
    $redeemId = (int) $pdo->lastInsertId();

    $stmt = $pdo->prepare(
        'UPDATE ACCOUNT
            SET points = points - :required
          WHERE accountId = :accountId AND userId = :userId AND points >= :required'
    );
    $stmt->execute([':required' => $required, ':accountId' => $accountId, ':userId' => $userId]);

    if ($stmt->rowCount() !== 1) {
        throw new RedemptionFailed(409, 'Not Enough Points', 'Your point balance changed and is no longer enough for this Gift Card. No points were deducted.');
    }

    $pdo->commit();
} catch (RedemptionFailed $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    show_message_page($e->status, $e->title, $e->getMessage(), 'redeem.php', 'Choose Another Gift Card');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Redemption failed: ' . $e->getMessage());
    show_message_page(500, 'Redemption Not Completed', 'Something went wrong and the redemption was cancelled. No points were deducted.', 'redeem.php', 'Return to Redeem a Gift Card');
}

header('Location: redemption-success.php?redeem_id=' . $redeemId);
exit;
