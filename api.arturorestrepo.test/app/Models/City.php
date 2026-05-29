<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre'
    ];

    public function estate()
    {
        return $this->belongsTo(Estate::class);
    }

    public function graduates()
    {
        return $this->hasMany(Graduate::class);
    }
}
