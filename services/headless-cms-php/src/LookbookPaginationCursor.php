<?php

declare(strict_types=1);

namespace Clothyyy\Cms;

/**
 * Encodes and verifies HMAC-signed opaque pagination cursors for headless CMS lookbook APIs.
 */
class LookbookPaginationCursor
{
    public function encode(string $lastId, int $sortOrder, string $secret): string
    {
        $payload = base64_encode(json_encode(['id' => $lastId, 'ord' => $sortOrder], JSON_THROW_ON_ERROR));
        $signature = hash_hmac('sha256', $payload, $secret);
        return $payload . '.' . $signature;
    }

    /**
     * @return array{id: string, ord: int}|null
     */
    public function decode(string $cursor, string $secret): ?array
    {
        $parts = explode('.', $cursor, 2);
        if (count($parts) !== 2) {
            return null;
        }

        [$payload, $signature] = $parts;
        $expected = hash_hmac('sha256', $payload, $secret);
        if (!hash_equals($expected, $signature)) {
            return null;
        }

        $decoded = base64_decode($payload, true);
        if ($decoded === false) {
            return null;
        }

        $data = json_decode($decoded, true);
        if (!is_array($data) || !isset($data['id'], $data['ord'])) {
            return null;
        }

        return ['id' => (string) $data['id'], 'ord' => (int) $data['ord']];
    }
}
