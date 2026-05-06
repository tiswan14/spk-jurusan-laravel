<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Major extends Model
{
    protected $fillable = [
        'name',
        'alias',
    ];

    public function weight()
    {
        return $this->hasOne(Weight::class);
    }
}
