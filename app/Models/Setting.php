<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function defaults(): array
    {
        return [
            'store_name' => 'نوفيس ستور — Noves Store',
            'announcement_text' => 'المتجر الرسمي Noves Electric — الطاقة الشمسية، الأمن، المنزل الذكي، الإضاءة والشبكات · الأسعار بالدينار التونسي (د.ت)',
            'email' => 'contact@noves-engineering.com',
            'phone' => '+216 71 000 000',
            'whatsapp' => '+216 20 000 000',
            'simulator_whatsapp' => '+216 92 045 389',
            'address' => 'تونس العاصمة، الجمهورية التونسية',
            'working_hours' => 'الإثنين – الجمعة · 08:00–18:00',
            'website_url' => 'www.noves-engineering.com',
            'free_shipping_threshold' => '2500',
            'shipping_fee' => '15',
        ];
    }

    public static function allAsMap(): array
    {
        $defaults = self::defaults();

        try {
            if (!Schema::hasTable('settings')) {
                return $defaults;
            }
            $stored = self::pluck('value', 'key')->toArray();
            return array_merge($defaults, $stored);
        } catch (\Throwable) {
            return $defaults;
        }
    }

    public static function setMany(array $data): void
    {
        foreach ($data as $key => $value) {
            self::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
