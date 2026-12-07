<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'label',
        'description',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $setting = static::where('key', $key)->value('value');

        return $setting ?? $default;
    }

    public static function set(
        string $key,
        mixed $value,
        array $attributes = []
    ): void {
        static::updateOrCreate(
            ['key' => $key],
            array_merge($attributes, [
                'value' => $value,
            ])
        );
    }
}
