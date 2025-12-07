<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
    ];

    public function prerequisites()
    {
        return $this->belongsToMany(
            Skill::class,
            'skill_prerequisites',
            'skill_id',
            'prerequisite_id',
        )->withTimestamps();
    }

    public function requiredBy()
    {
        return $this->belongsToMany(
            Skill::class,
            'skill_prerequisites',
            'prerequisite_id',
            'skill_id',
        )->withTimestamps();
    }



}
