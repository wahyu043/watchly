<?php

declare(strict_types=1);

class Monitor
{
    public function __construct(private PDO $db, private Telegram $telegram, private array $config) {}

    public function process(array $d, array $r): void
    {
        // catat riwayat
        $this->db->prepare('INSERT INTO checks (domain_id, http_code, response_ms, error) VALUES (?, ?, ?, ?)')
            ->execute([$d['id'], $r['http_code'], $r['response_ms'], $r['error']]);

        $now      = time();
        $fail     = (int) $d['fail_count'];
        $isDown   = (int) $d['is_down'];
        $since    = $d['down_since'];
        $notified = $d['last_notified_at'];
        $label    = "{$d['name']}\n{$d['url']}";

        if ($r['ok']) {
            $fail = 0;
            if ($isDown) {
                $msg = "🟢 PULIH: {$label}\nTotal down: " . $this->duration($now - $this->ts($since));
                if ($this->telegram->send($msg)) {
                    [$isDown, $since, $notified] = [0, null, null];
                }
            }
        } else {
            $fail++;
            if (!$isDown && $fail >= $this->config['max_fail']) {
                [$isDown, $since, $notified] = [1, gmdate('Y-m-d H:i:s', $now), null];
            }
            if ($isDown) {
                $cause = $r['error'] ?? "HTTP {$r['http_code']}";
                $msg = null;
                if ($notified === null) {
                    $msg = "🔴 DOWN: {$label}\n{$cause} | {$this->wib($now)}";
                } elseif ($now - $this->ts($notified) >= $this->config['remind_hours'] * 3600) {
                    $msg = "⏰ MASIH DOWN: {$label}\nSudah " . $this->duration($now - $this->ts($since))
                        . " (sejak {$this->wib($this->ts($since))})";
                }
                if ($msg !== null && $this->telegram->send($msg)) {
                    $notified = gmdate('Y-m-d H:i:s', $now);
                }
            }
        }

        $this->db->prepare('UPDATE domains SET last_http_code = ?, last_response_ms = ?, last_error = ?,
            last_checked_at = ?, fail_count = ?, is_down = ?, down_since = ?, last_notified_at = ? WHERE id = ?')
            ->execute([
                $r['http_code'],
                $r['response_ms'],
                $r['error'],
                gmdate('Y-m-d H:i:s', $now),
                $fail,
                $isDown,
                $since,
                $notified,
                $d['id']
            ]);
    }

    public function cleanup(): void
    {
        $this->db->prepare("DELETE FROM checks WHERE checked_at < datetime('now', ?)")
            ->execute(["-{$this->config['retention_days']} days"]);
    }

    // waktu di database = UTC
    private function ts(string $utc): int
    {
        return strtotime($utc . ' UTC');
    }

    private function wib(int $ts): string
    {
        return (new DateTime("@$ts"))->setTimezone(new DateTimeZone('Asia/Jakarta'))->format('d/m H:i') . ' WIB';
    }

    private function duration(int $sec): string
    {
        return intdiv($sec, 3600) . ' jam ' . intdiv($sec % 3600, 60) . ' menit';
    }
}
