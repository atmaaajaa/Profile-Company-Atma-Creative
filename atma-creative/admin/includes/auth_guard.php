<?php
/**
 * Admin Session Guard & Helper — Atma Creative CMS
 */
require_once dirname(__DIR__, 2) . '/config/app.php';

function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_user']['id']);
}

function require_admin_auth(): void
{
    if (!is_admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
    try {
        ensure_media_schema(getDB());
    } catch (Throwable $e) {
        error_log('[Atma Creative Auth Schema] ' . $e->getMessage());
    }
}

function current_admin_user(): array
{
    return $_SESSION['admin_user'] ?? [
        'id'    => 0,
        'name'  => 'Administrator',
        'email' => 'admin@atmacreative.com',
        'role'  => 'superadmin',
    ];
}

function get_unread_messages_count(): int
{
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM messages WHERE status = :status');
        $stmt->execute([':status' => 'Baru']);
        return (int) $stmt->fetchColumn();
    } catch (Throwable $e) {
        return 0;
    }
}
