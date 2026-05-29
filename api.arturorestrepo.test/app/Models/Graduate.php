<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Graduate extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'telefono',
        'direccion',
        'city_id'
    ];

    //listas

    protected $allowIncluded = [
        'city',
        'companies',
        'knowledgeAreas',
        'academicTitles'
    ];

    //http://127.0.0.1:8000/api/graduates?included=city,companies,knowledgeAreas,academicTitles

    protected $allowFilter = [
        'id',
        'nombre',
        'telefono',
        'direccion'
    ];


    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function companies()
    {
        return $this->belongsToMany(
            Company::class,
            'company_graduates',
            'graduate_id',
            'company_id'
        );
    }

    public function knowledgeAreas()
    {
        return $this->belongsToMany(
            KnowledgeArea::class,
            'knowledge_area_graduates',
            'graduate_id',
            'knowledge_area_id'
        );
    }

    public function academicTitles()
    {
        return $this->belongsToMany(
            AcademicTitle::class,
            'academic_title_graduates',
            'graduate_id',
            'academic_title_id'
        );
    }

    //Scopes

    public function scopeIncluded(Builder $query)
    {
        if (empty($this->allowIncluded) || empty(request('included'))) {
            return;
        }

        $relations = explode(',', request('included'));

        $allowIncluded = collect($this->allowIncluded);

        foreach ($relations as $key => $relationship) {

            if (!$allowIncluded->contains($relationship)) {
                unset($relations[$key]);
            }
        }

        $query->with($relations);
    }

    public function scopeFilter(Builder $query)
    {
        if (empty($this->allowFilter) || empty(request('filter'))) {
            return;
        }

        $filters = request('filter');

        $allowFilter = collect($this->allowFilter);

        foreach ($filters as $filter => $value) {

            if ($allowFilter->contains($filter)) {

                $query->where($filter, 'LIKE', '%' . $value . '%');
            }
        }
    }

    public function scopeGetOrPaginate(Builder $query)
    {
        if (request('perPage')) {

            $perPage = intval(request('perPage'));

            if ($perPage) {

                return $query->paginate($perPage);
            }
        }

        return $query->get();
    }
}
