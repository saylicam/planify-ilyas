<?php

namespace App\Support;

use App\Models\Site;

class RayonPin
{
    public static function today(Site $site): string
    {
        $key  = $site->secret ?? 'fallback';
        $data = $site->id.'|'.now()->format('Y-m-d');
        $h    = hash_hmac('sha256', $data, $key);
        return str_pad((string)(hexdec(substr($h, 0, 8)) % 1000000), 6, '0', STR_PAD_LEFT);
    }
}
