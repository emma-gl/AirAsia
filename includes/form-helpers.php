<?php
function field_error(array $errors, string $field): void
{
    if (isset($errors[$field])) {
        echo '<p class="field-error" id="' . htmlspecialchars($field) . '-error">' . htmlspecialchars($errors[$field]) . '</p>';
    }
}

function error_attrs(array $errors, string $field): string
{
    return isset($errors[$field])
        ? ' aria-invalid="true" aria-describedby="' . htmlspecialchars($field) . '-error"'
        : '';
}

function error_summary(array $errors): void
{
    if (!$errors) {
        return;
    }
    echo '<div class="error-summary" role="alert"><p>Please correct the following:</p><ul>';
    foreach ($errors as $message) {
        echo '<li>' . htmlspecialchars($message) . '</li>';
    }
    echo '</ul></div>';
}
