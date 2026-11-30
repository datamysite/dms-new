<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Services extends Model
{
    protected $table = 'services';


    public function subServices(){
        return $this->hasMany(Services::class, 'parent_id', 'id')->orderBy('navOrder');
    }

    public function parent(){
        return $this->belongsTo(Services::class, 'parent_id', 'id');
    }

    public function caseStudies(){
        return $this->belongsToMany(CaseStudy::class, 'case_study_service', 'service_id', 'case_study_id')->orderBy('priority');
    }
}
