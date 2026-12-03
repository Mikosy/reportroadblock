<?php

namespace App\Support;

class Phone
{
    /** 0803 555 4471 / +234 803 555 4471 -> 2348035554471 */
    public static function normalize(string $raw): string
    {
        $digits = preg_replace('/\D+/', '', $raw);

        if (strlen($digits) === 11 && $digits[0] === '0') {
            return '234' . substr($digits, 1);
        }

        return $digits;
    }

    public static function hash(string $normalized): string
    {
        return hash_hmac('sha256', $normalized, (string) config('jrb.phone_hash_key'));
    }
}