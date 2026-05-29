<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KnowledgeArea extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombrearea'
    ];

    public function graduates()
    {
        return $this->belongsToMany(Graduate::class);
    }
}
