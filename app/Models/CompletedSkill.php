<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompletedSkill extends Model
{
    use HasFactory;
    protected $fillable = [
        'trainee_id',
        'skill_id',
        'completed_at',

    ];
    protected $casts = [
        'completed_at' => 'datetime',

    ];
    // note: if we have a trainee user table we will add relation here with it


    public function skill()
    {
        return $this->belongsTo(Skill::class);
    }
}
