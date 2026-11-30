<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A client case study (table case_studies, see database/sql/case_studies.sql). Linked to services many-to-many. */
class CaseStudy extends Model
{
    protected $table = 'case_studies';

    protected $fillable = ['name', 'cover', 'pdf', 'priority', 'is_active'];

    protected $casts = ['priority' => 'integer', 'is_active' => 'boolean'];

    public function services()
    {
        return $this->belongsToMany(Services::class, 'case_study_service', 'case_study_id', 'service_id');
    }
}
