<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    public const CACHE_VERSION_KEY = 'posts:cache_version';

    protected $fillable = ['title', 'body', 'user_id', 'image_path', 'thumbnail_path'];

    protected static function booted(): void
    {
        // Any change to a post invalidates every cached posts list
        static::saved(function () {
            static::bumpCacheVersion();
        });
        static::deleted(function () {
            static::bumpCacheVersion();
        });
    }

    /* ---------- cache versioning (works with any cache store) ---------- */

    public static function cacheVersion(): int
    {
        return (int) Cache::get(self::CACHE_VERSION_KEY, 1);
    }

    public static function bumpCacheVersion(): void
    {
        Cache::add(self::CACHE_VERSION_KEY, 1);
        Cache::increment(self::CACHE_VERSION_KEY);
    }

    /* ---------- relations ---------- */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function likes(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'post_likes')->withTimestamps();
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    /* ---------- scopes ---------- */

    /** Full-text search on MySQL/MariaDB/PostgreSQL, LIKE fallback elsewhere (e.g. SQLite). */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        $driver = $this->getConnection()->getDriverName();

        if (in_array($driver, ['mysql', 'mariadb', 'pgsql'], true) && mb_strlen($term) >= 3) {
            return $query->whereFullText(['title', 'body'], $term, ['language' => 'simple']);
        }

        return $query->where(fn (Builder $q) => $q
            ->where('title', 'like', "%{$term}%")
            ->orWhere('body', 'like', "%{$term}%"));
    }

    public function scopeWithTag(Builder $query, ?string $tag): Builder
    {
        $tag = mb_strtolower(trim((string) $tag));

        return $query->when($tag !== '', fn (Builder $q) => $q->whereHas(
            'tags',
            fn (Builder $t) => $t->where('name', $tag)
        ));
    }

    /** Eager-load everything PostResource needs (author, tags, counts, liked_by_me). */
    public function loadForApi(int $userId): static
    {
        return $this->load(['user:id,name', 'tags:id,name'])
            ->loadCount(['likes', 'comments'])
            ->loadExists(['likes as liked_by_me' => fn ($q) => $q->where('post_likes.user_id', $userId)]);
    }
}
