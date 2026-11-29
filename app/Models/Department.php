<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
    ];

    /**
     * Cached for the current request so every dropdown on a page shares one query.
     *
     * @var Collection<string, string>|null
     */
    protected static ?Collection $optionsCache = null;

    /**
     * All departments as code => name, sorted by name (for dropdowns).
     *
     * @return Collection<string, string>
     */
    public static function options(): Collection
    {
        return static::$optionsCache ??= static::query()->orderBy('name')->pluck('name', 'code');
    }

    /**
     * Display name for a stored department code (falls back to the code itself).
     */
    public static function nameFor(?string $code): string
    {
        if (blank($code)) {
            return 'N/A';
        }

        return static::options()->get($code, strtoupper($code));
    }

    /**
     * Forget the cached options after departments change.
     */
    public static function flushOptions(): void
    {
        static::$optionsCache = null;
    }

    protected static function booted(): void
    {
        static::saved(fn () => static::flushOptions());
        static::deleted(fn () => static::flushOptions());
    }
}
