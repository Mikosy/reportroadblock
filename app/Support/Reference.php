<?php

namespace App\Support;

class Reference
{
    private const ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // no 0/O/1/I

    /** RB-7K3Q9M2X (11 chars). Uniqueness enforced by the DB; caller retries on collision. */
    public static function make(): string
    {
        $out = '';
        $max = strlen(self::ALPHABET) - 1;
        for ($i = 0; $i < 8; $i++) {
            $out .= self::ALPHABET[random_int(0, $max)];
        }

        return 'RB-' . $out;
    }
}