<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DendaSetting extends Model
{
    protected $fillable = ['key', 'value', 'description'];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
        ];
    }

    /**
     * Get a setting value by key, with a default fallback.
     */
    public static function getValue(string $key, float $default = 0): float
    {
        $setting = static::where('key', $key)->first();
        return $setting ? (float) $setting->value : $default;
    }

    /**
     * Set a setting value by key.
     */
    public static function setValue(string $key, float $value, ?string $description = null): void
    {
        static::updateOrCreate(
            ['key' => $key],
            array_filter(['value' => $value, 'description' => $description])
        );
    }
}
