<?php

namespace App\Services;

use Illuminate\Support\Facades\Crypt;

class EncryptionService
{
    public function encrypt($value): ?string
    {
        if (is_null($value) || $value === '') {
            return $value;
        }
        return Crypt::encryptString((string) $value);
    }

    public function decrypt(?string $value): ?string
    {
        if (is_null($value) || $value === '') {
            return $value;
        }
        try {
            return Crypt::decryptString($value);
        } catch (\Throwable $e) {
            return $value;
        }
    }

    public function encryptArray(array $data, array $fields): array
    {
        foreach ($fields as $field) {
            if (isset($data[$field])) {
                $data[$field] = $this->encrypt($data[$field]);
            }
        }
        return $data;
    }

    public function maskString(?string $value, int $visibleChars = 4): string
    {
        if (is_null($value)) {
            return '';
        }
        $len = strlen($value);
        if ($len <= $visibleChars) {
            return str_repeat('*', $len);
        }
        return substr($value, 0, $visibleChars) . str_repeat('*', $len - $visibleChars);
    }
}
