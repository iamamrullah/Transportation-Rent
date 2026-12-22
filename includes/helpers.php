<?php

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function set_flash(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

function get_flash(string $key): ?string
{
    $message = $_SESSION['flash'][$key] ?? null;

    unset($_SESSION['flash'][$key]);

    return $message;
}

function payment_proof_dir(): string
{
    $custom = getenv('CARENTO_PROOF_DIR');

    if (is_string($custom) && $custom !== '') {
        return rtrim($custom, '/\\');
    }

    return dirname(__DIR__, 3) . '/private_uploads/rental-mobil/payments';
}
