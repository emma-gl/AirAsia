<?php
require_once __DIR__ . '/includes/authorization.php';
require_permission('add_customer');
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/form-helpers.php';

$values = [
    'username'        => '',
    'first_name'      => '',
    'last_name'       => '',
    'account_type'    => 'Standard',
    'starting_points' => '0',
];
$errors  = [];
$created = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$values, $errors] = validate_customer($_POST);

    if (!isset($errors['username']) && username_exists($pdo, $values['username'])) {
        $errors['username'] = 'That username is already in use. Please choose a different username.';
    }

    if (!$errors) {
        $passwordHash = password_hash(input_password($_POST, 'password'), PASSWORD_DEFAULT);

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'INSERT INTO USER (userName, password, firstName, lastName, role)
                 VALUES (:userName, :password, :firstName, :lastName, :role)'
            );
            $stmt->execute([
                ':userName'  => $values['username'],
                ':password'  => $passwordHash,
                ':firstName' => $values['first_name'],
                ':lastName'  => $values['last_name'],
                ':role'      => 'Customer',
            ]);
            $newUserId = (int) $pdo->lastInsertId();

            $stmt = $pdo->prepare(
                'INSERT INTO ACCOUNT (userId, accountType, points)
                 VALUES (:userId, :accountType, :points)'
            );
            $stmt->execute([
                ':userId'      => $newUserId,
                ':accountType' => $values['account_type'],
                ':points'      => (int) $values['starting_points'],
            ]);

            $pdo->commit();

            header('Location: cust-add.php?created=' . $newUserId);
            exit;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($e->getCode() === '23000' && username_exists($pdo, $values['username'])) {
                $errors['username'] = 'That username is already in use. Please choose a different username.';
            } else {
                error_log('Add customer failed: ' . $e->getMessage());
                $errors['form'] = 'The customer could not be saved. Please try again.';
            }
        }
    }
} elseif (isset($_GET['created'])) {
    $createdId = validate_record_id($_GET['created']);

    if ($createdId !== null) {
        $stmt = $pdo->prepare(
            'SELECT u.userId, u.userName, u.firstName, u.lastName, u.role,
                    a.accountId, a.accountType, a.points
               FROM USER u
               JOIN ACCOUNT a ON a.userId = u.userId
              WHERE u.userId = :userId AND u.role = :role
              ORDER BY a.accountId
              LIMIT 1'
        );
        $stmt->execute([':userId' => $createdId, ':role' => 'Customer']);
        $created = $stmt->fetch() ?: null;
    }
}

$pageTitle = 'Add Customer';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>
<?php if ($created): ?>
    <h1>Customer Added</h1>
    <p class="alert alert-success" role="status">The customer and their rewards account were created.</p>

    <dl class="info-list">
      <div><dt>User ID:</dt><dd><?= htmlspecialchars((string) $created['userId']) ?></dd></div>
      <div><dt>Username:</dt><dd><?= htmlspecialchars($created['userName']) ?></dd></div>
      <div><dt>First Name:</dt><dd><?= htmlspecialchars($created['firstName']) ?></dd></div>
      <div><dt>Last Name:</dt><dd><?= htmlspecialchars($created['lastName']) ?></dd></div>
      <div><dt>Role:</dt><dd><?= htmlspecialchars($created['role']) ?></dd></div>
      <div><dt>Account ID:</dt><dd><?= htmlspecialchars((string) $created['accountId']) ?></dd></div>
      <div><dt>Account Type:</dt><dd><?= htmlspecialchars($created['accountType']) ?></dd></div>
      <div><dt>Points:</dt><dd><?= htmlspecialchars(number_format((int) $created['points'])) ?></dd></div>
    </dl>

    <div class="button-row">
      <a href="cust-add.php" class="btn">Add Another Customer</a>
      <a href="card-list.php" class="btn btn-secondary">Return to Gift Card List</a>
    </div>
<?php else: ?>
    <h1>Add Customer</h1>
    <p class="sub-heading">Creates a Customer login and a rewards account.</p>

    <?php error_summary($errors); ?>

    <form action="cust-add.php" method="post" class="stacked-form" novalidate>
      <fieldset>
        <legend>Login</legend>

        <div class="form-group">
          <label for="username">Username:</label>
          <input type="text" id="username" name="username" maxlength="100" autocomplete="off" required
                 pattern="[A-Za-z0-9._\-]{3,100}"
                 value="<?= htmlspecialchars($values['username']) ?>"<?= error_attrs($errors, 'username') ?>>
          <?php field_error($errors, 'username'); ?>
        </div>

        <div class="form-group">
          <label for="password">Password:</label>
          <input type="password" id="password" name="password" minlength="<?= PASSWORD_MIN_LENGTH ?>"
                 maxlength="<?= PASSWORD_MAX_BYTES ?>" autocomplete="new-password" required<?= error_attrs($errors, 'password') ?>>
          <?php field_error($errors, 'password'); ?>
        </div>

        <div class="form-group">
          <label for="confirm_password">Confirm Password:</label>
          <input type="password" id="confirm_password" name="confirm_password" minlength="<?= PASSWORD_MIN_LENGTH ?>"
                 maxlength="<?= PASSWORD_MAX_BYTES ?>" autocomplete="new-password" required>
        </div>
      </fieldset>

      <fieldset>
        <legend>Customer</legend>

        <div class="form-group">
          <label for="first_name">First Name:</label>
          <input type="text" id="first_name" name="first_name" maxlength="<?= PERSON_NAME_MAX ?>" required
                 value="<?= htmlspecialchars($values['first_name']) ?>"<?= error_attrs($errors, 'first_name') ?>>
          <?php field_error($errors, 'first_name'); ?>
        </div>

        <div class="form-group">
          <label for="last_name">Last Name:</label>
          <input type="text" id="last_name" name="last_name" maxlength="<?= PERSON_NAME_MAX ?>" required
                 value="<?= htmlspecialchars($values['last_name']) ?>"<?= error_attrs($errors, 'last_name') ?>>
          <?php field_error($errors, 'last_name'); ?>
        </div>
      </fieldset>

      <fieldset>
        <legend>Rewards Account</legend>

        <div class="form-group">
          <label for="account_type">Account Type:</label>
          <select id="account_type" name="account_type" required<?= error_attrs($errors, 'account_type') ?>>
            <?php foreach (ACCOUNT_TYPES as $type): ?>
              <option value="<?= htmlspecialchars($type) ?>"<?= $values['account_type'] === $type ? ' selected' : '' ?>><?= htmlspecialchars($type) ?></option>
            <?php endforeach; ?>
          </select>
          <?php field_error($errors, 'account_type'); ?>
        </div>

        <div class="form-group">
          <label for="starting_points">Starting Points:</label>
          <input type="number" id="starting_points" name="starting_points" min="0" max="<?= POINTS_MAX ?>" step="1" required
                 value="<?= htmlspecialchars($values['starting_points']) ?>"<?= error_attrs($errors, 'starting_points') ?>>
          <?php field_error($errors, 'starting_points'); ?>
        </div>
      </fieldset>

      <div class="button-row">
        <button type="submit" class="btn">Add Customer</button>
        <a href="card-list.php" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
