<?php
declare(strict_types=1);

const DATA_DIR = __DIR__ . '/../data/';

function load_data(string $name): array {
    $path = DATA_DIR . $name . '.json';
    if (!file_exists($path)) {
        file_put_contents($path, json_encode([], JSON_PRETTY_PRINT));
    }
    $data = json_decode((string) file_get_contents($path), true);
    return is_array($data) ? $data : [];
}

function save_data(string $name, array $data): void {
    file_put_contents(DATA_DIR . $name . '.json', json_encode(array_values($data), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

function e(?string $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never {
    header('Location: ' . $url);
    exit;
}

function next_id(array $rows): int {
    $ids = array_column($rows, 'id');
    return $ids ? max($ids) + 1 : 1;
}

function flash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function take_flash(): ?array {
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}

function status_label(string $status): string {
    return match ($status) {
        'Dipinjam' => 'Dipinjam',
        'Dikembalikan' => 'Dikembalikan',
        default => $status
    };
}
