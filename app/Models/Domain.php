<?php

declare(strict_types=1);

class Domain
{
    public static function find(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare('SELECT * FROM domains WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function save(PDO $pdo, ?array $old, array $d): void
    {
        $values = [$d['name'], $d['url'], $d['category'], $d['is_active']];

        if (!$old) {
            $pdo->prepare('INSERT INTO domains (name, url, category, is_active) VALUES (?, ?, ?, ?)')
                ->execute($values);
            return;
        }

        $sql = 'UPDATE domains SET name = ?, url = ?, category = ?, is_active = ?';

        // URL berganti: status lama tidak berlaku lagi
        if ($old['url'] !== $d['url']) {
            $sql .= ', last_http_code = NULL, last_response_ms = NULL, last_error = NULL,
                     last_checked_at = NULL, fail_count = 0, is_down = 0,
                     down_since = NULL, last_notified_at = NULL';
        }

        $pdo->prepare($sql . ' WHERE id = ?')->execute([...$values, $old['id']]);
    }

    public static function delete(PDO $pdo, int $id): void
    {
        $pdo->prepare('DELETE FROM domains WHERE id = ?')->execute([$id]);
    }
}
