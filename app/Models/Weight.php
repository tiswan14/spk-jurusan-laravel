<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Weight extends Model
{
    protected $fillable = [
        'major_id',
        'math',
        'english',
        'ipa',
        'it',
        'mesin',
        'desain',
        'sosial',
    ];

    public function major()
    {
        return $this->belongsTo(Major::class);
    }
}