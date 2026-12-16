<?php
// File: app/Models/Redirect.php

namespace App\Models;

use App\Support\Redirects\RedirectMap;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class Redirect extends Model
{
    protected $table = 'redirects';

    protected $fillable = [
        'from_path', 'to_url', 'status_code', 'is_active', 'note', 'created_by', 'updated_by',
    ];

    protected $casts = [
        'status_code' => 'integer',
        'is_active'   => 'boolean',
        'hits'        => 'integer',
        'last_hit_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        // Any change clears the cached map, so the site picks it up on the next request.
        static::saved(function (Redirect $redirect) {
            RedirectMap::forget();
            if ($redirect->wasRecentlyCreated || $redirect->wasChanged('is_active')) {
                static::queueSitemapRebuild();
            }
        });
        static::deleted(function () {
            RedirectMap::forget();
            static::queueSitemapRebuild();
        });
    }

    /**
     * Rebuild sitemap.xml after the response, so redirected URLs drop out of it
     * (and come back when the redirect is switched off or deleted).
     * One rebuild per request, however many redirects changed.
     */
    protected static function queueSitemapRebuild(): void
    {
        if (! config('dms_admin.sitemap.auto_on_publish') || app()->bound('sitemap.rebuild_queued')) {
            return;
        }
        app()->instance('sitemap.rebuild_queued', true);

        app()->terminating(function () {
            if (! app()->bound('sitemap.rebuild_queued')) {
                return;
            }
            app()->forgetInstance('sitemap.rebuild_queued');

            try {
                Artisan::call('app:generate-sitemap');
            } catch (\Throwable $e) {
                Log::warning('Sitemap rebuild after a redirect change failed: '.$e->getMessage());
            }
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** The fields stored in a revision snapshot. */
    public function snapshot(): array
    {
        return [
            'from_path'   => $this->from_path,
            'to_url'      => $this->to_url,
            'status_code' => $this->status_code,
            'is_active'   => (bool) $this->is_active,
            'note'        => $this->note,
        ];
    }
}
