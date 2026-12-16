<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Services extends Model
{
    protected $table = 'services';


    public function subServices(){
        return $this->hasMany(Services::class, 'parent_id', 'id')->orderBy('navOrder');
    }

    /** Slugs whose public URL segment differs (the services slug must stay unique, the URL comes from the route). */
    public const PATH_SLUGS = ['outdoor-abu-dhabi' => 'abu-dhabi', 'outdoor-sharjah' => 'sharjah', 'outdoor-ajman' => 'ajman'];

    /** URL segment of this service under its parent: use it, not ->slug, when building a link or sitemap entry. */
    public function getPathSlugAttribute(): string
    {
        return self::PATH_SLUGS[$this->slug] ?? (string) $this->slug;
    }

    public function parent(){
        return $this->belongsTo(Services::class, 'parent_id', 'id');
    }

    public function caseStudies(){
        return $this->belongsToMany(CaseStudy::class, 'case_study_service', 'service_id', 'case_study_id')->orderBy('priority');
    }
}
