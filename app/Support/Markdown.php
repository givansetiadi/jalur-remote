<?php

namespace App\Support;

use Illuminate\Support\Str;

class Markdown
{
    /**
     * Markdown ke HTML yang aman: HTML mentah dibuang, link berbahaya (javascript:) diblokir,
     * dan link keluar dibuka di tab baru.
     */
    public static function render(?string $text): string
    {
        $html = Str::markdown((string) $text, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        return preg_replace('/<a href="(https?:\/\/[^"]+)"/', '<a href="$1" target="_blank" rel="noopener nofollow"', $html);
    }
}
