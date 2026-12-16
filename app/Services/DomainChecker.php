<?php

declare(strict_types=1);

class DomainChecker
{
    public function __construct(private int $timeout) {}

    public function checkAll(array $domains): array
    {
        // 1. siapkan satu request per domain
        $multi = curl_multi_init();
        $handles = [];
        foreach ($domains as $d) {
            $ch = curl_init($d['url']);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_MAXREDIRS      => 5,
                CURLOPT_TIMEOUT        => $this->timeout,
                CURLOPT_USERAGENT      => 'Watchly/1.0',
            ]);
            curl_multi_add_handle($multi, $ch);
            $handles[$d['id']] = $ch;
        }

        // 2. jalankan semua berbarengan
        do {
            $status = curl_multi_exec($multi, $running);
            if ($running) {
                curl_multi_select($multi);
            }
        } while ($running && $status === CURLM_OK);

        // 3. kumpulkan error koneksi, timeout, SSL
        $errors = [];
        while ($info = curl_multi_info_read($multi)) {
            if ($info['result'] !== CURLE_OK) {
                $errors[spl_object_id($info['handle'])] = curl_strerror($info['result']);
            }
        }

        // 4. rangkum hasil
        $results = [];
        foreach ($handles as $id => $ch) {
            $code  = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
            $error = $errors[spl_object_id($ch)] ?? null;
            $results[$id] = [
                'http_code'   => $code ?: null,
                'response_ms' => (int) round(curl_getinfo($ch, CURLINFO_TOTAL_TIME) * 1000),
                'error'       => $error,
                'ok'          => $error === null && $code >= 200 && $code < 400,
            ];
            curl_multi_remove_handle($multi, $ch);
        }
        curl_multi_close($multi);

        return $results;
    }
}
