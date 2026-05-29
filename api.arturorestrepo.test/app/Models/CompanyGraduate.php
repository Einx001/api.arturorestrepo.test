<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyGraduate extends Model
{
    use HasFactory;

    protected $fillable = [
        'esactual',
        'areaempresa'
    ];
}
