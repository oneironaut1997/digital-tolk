<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class Translation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['locale_id', 'tag_id', 'key', 'content'];

    /**
     * Get the locale that owns the translation.
     *
     * @return BelongsTo
     */
    public function locale(): BelongsTo
    {
        return $this->belongsTo(Locale::class);
    }

    /**
     * Get the tag that owns the translation.
     *
     * @return BelongsTo
     */
    public function tag(): BelongsTo
    {
        return $this->belongsTo(Tag::class);
    }

    /**
     * Get validation rules for the model.
     *
     * @return array<string, string>
     */
    public static function rules(): array
    {
        return [
            'locale_id' => 'required|exists:locales,id',
            'tag_id' => 'required|exists:tags,id',
            'key' => 'required|string|max:255',
            'content' => 'required|string',
        ];
    }

    /**
     * Boot the model and set up event listeners.
     */
    protected static function booted()
    {
        static::saved(function () {
            Cache::forget('translations_export');
        });
        static::deleted(function () {
            Cache::forget('translations_export');
        });
    }
}