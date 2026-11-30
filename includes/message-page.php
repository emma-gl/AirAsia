<?php
function show_message_page(
    int $status,
    string $title,
    string $message,
    string $linkUrl,
    string $linkText,
    string $basePath = ''
): never {
    http_response_code($status);
    $pageTitle = $title;
    require __DIR__ . '/header.php';
    require __DIR__ . '/nav.php';
    ?>
    <h1><?= htmlspecialchars($title) ?></h1>
    <p class="alert alert-error" role="alert"><?= htmlspecialchars($message) ?></p>
    <div class="button-row">
      <a href="<?= htmlspecialchars($linkUrl) ?>" class="btn"><?= htmlspecialchars($linkText) ?></a>
    </div>
    <?php
    require __DIR__ . '/footer.php';
    exit;
}
