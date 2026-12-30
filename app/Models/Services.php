<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Services extends Model
{
    protected $table = 'services';


    public function subServices(){
        return $this->hasMany(Services::class, 'parent_id', 'id')->orderBy('navOrder');
    }

    /** City pages under /outdoor-advertising. Their slug is the city; "abu-dhabi" is also an SEO page, so always look up by parent. */
    public const OUTDOOR_CITIES = ['abu-dhabi', 'sharjah', 'ajman'];

    /** Old slugs ("outdoor-<city>", still on databases not renamed yet) -> public URL segment. */
    public const PATH_SLUGS = ['outdoor-abu-dhabi' => 'abu-dhabi', 'outdoor-sharjah' => 'sharjah', 'outdoor-ajman' => 'ajman'];

    /** URL segment of this service under its parent: use it, not ->slug, when building a link or sitemap entry. */
    public function getPathSlugAttribute(): string
    {
        return self::PATH_SLUGS[$this->slug] ?? (string) $this->slug;
    }

    /** The city page row under the hub, by its slug or the old "outdoor-<city>" one. */
    public static function outdoorCity(string $city, int $hubId): ?self
    {
        return static::where('parent_id', $hubId)->whereIn('slug', [$city, 'outdoor-' . $city])->first();
    }

    /** Unique key for config/v2.php page lists: the city pages are "outdoor-<city>" there, all others are their slug. */
    public function getPageKeyAttribute(): string
    {
        /* Abu Dhabi flyer page: same slug as the other Abu Dhabi pages, own key in config/v2.php lists */
        if ($this->slug === 'abu-dhabi' && optional($this->parent)->slug === 'flyers-distribution') {
            return 'flyers-abu-dhabi';
        }

        /* Abu Dhabi billboard page: own key too */
        if ($this->slug === 'abu-dhabi' && optional($this->parent)->slug === 'billboards-advertising') {
            return 'billboards-abu-dhabi';
        }

        /* Abu Dhabi PR page: own key too */
        if ($this->slug === 'abu-dhabi' && optional($this->parent)->slug === 'public-relations-pr-coverage') {
            return 'pr-abu-dhabi';
        }

        /* Sharjah flyer page: same slug as the other Sharjah pages, own key in config/v2.php lists */
        if ($this->slug === 'sharjah' && optional($this->parent)->slug === 'flyers-distribution') {
            return 'flyers-sharjah';
        }

        $city = in_array($this->slug, self::OUTDOOR_CITIES, true) && optional($this->parent)->slug === 'outdoor-advertising';

        return $city ? 'outdoor-' . $this->slug : (string) $this->slug;
    }

    public function parent(){
        return $this->belongsTo(Services::class, 'parent_id', 'id');
    }

    public function caseStudies(){
        return $this->belongsToMany(CaseStudy::class, 'case_study_service', 'service_id', 'case_study_id')->orderBy('priority');
    }
}
