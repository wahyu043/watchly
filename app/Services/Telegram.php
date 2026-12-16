<?php

declare(strict_types=1);

class Telegram
{
    public function __construct(private string $token, private string $chatId) {}

    public function send(string $text): bool
    {
        $ch = curl_init("https://api.telegram.org/bot{$this->token}/sendMessage");
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => ['chat_id' => $this->chatId, 'text' => $text],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 10,
        ]);
        $body = curl_exec($ch);

        return $body !== false && curl_getinfo($ch, CURLINFO_RESPONSE_CODE) === 200;
    }
}
