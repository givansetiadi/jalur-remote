<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * Format teks poin roadmap di admin:
 *
 *   ## Judul poin
 *   Penjelasan poin, boleh beberapa paragraf dan Markdown.
 *
 *   ## Judul poin berikutnya
 *   ...
 */
class Points
{
    /** @return array<int, array{title: string, body: string}> */
    public static function parse(?string $text): array
    {
        $blocks = preg_split('/^##\s+/m', str_replace("\r\n", "\n", (string) $text));
        $points = [];

        foreach ($blocks as $block) {
            $block = trim($block);
            if ($block === '') {
                continue;
            }
            [$title, $body] = array_pad(explode("\n", $block, 2), 2, '');
            $points[] = ['title' => mb_substr(trim($title), 0, 255), 'body' => trim($body)];
        }

        return $points;
    }

    /** Kebalikan parse(): dari kumpulan poin ke teks untuk textarea admin. */
    public static function format(Collection $activities): string
    {
        return $activities->map(fn ($a) => '## '.$a->text.($a->body ? "\n".$a->body : ''))->implode("\n\n");
    }
}
