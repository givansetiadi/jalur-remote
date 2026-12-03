<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    public const DEFAULTS = [
        'site_name' => 'Remote Kerja',
        'tagline' => 'Panduan menjadi remote worker',
        'hero_title' => '7 langkah jadi remote worker.',
        'hero_subtitle' => 'Aku akan menemani dan membimbingmu dari nol sampai bisa kerja remote dari mana aja.',
        'hero_quote' => 'Kebanyakan yang gagal bukan karena tidak mampu, tapi karena tidak tahu jalurnya.',
        'lynk_url' => 'https://lynk.id/ivansetiadi',
        'threads_url' => 'https://www.threads.net/',
        'instagram_url' => '',
        'whatsapp_url' => '',
        'contact_email' => '',
        'founder_name' => '',
        'founder_role' => '',
        'founder_note' => '',
    ];

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = ['key', 'value'];

    /** Semua pengaturan (default + isian admin), di-cache sampai diubah. */
    public static function values(): array
    {
        return Cache::rememberForever('settings', function () {
            try {
                return array_merge(self::DEFAULTS, self::query()->pluck('value', 'key')->all());
            } catch (\Throwable) {
                return self::DEFAULTS;
            }
        });
    }

    public static function read(string $key, ?string $default = null): ?string
    {
        $value = self::values()[$key] ?? null;

        return $value === null || $value === '' ? $default : $value;
    }

    public static function store(array $values): void
    {
        foreach ($values as $key => $value) {
            self::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        Cache::forget('settings');
    }
}
