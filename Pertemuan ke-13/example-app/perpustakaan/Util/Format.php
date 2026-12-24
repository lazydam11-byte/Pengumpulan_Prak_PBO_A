<?php

declare(strict_types=1);

namespace Perpustakaan\Util;

use JsonException;

final class Format
{
    private function __construct() {}

    /**
     * @throws JsonException jika data gagal diserialisasi ke JSON
     */
    public static function keJson(mixed $data): string
    {
        return json_encode(
            $data,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );
    }
}
