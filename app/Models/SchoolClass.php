<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $table = 'classes'; 
    protected $guarded = ['id'];

    public function journals()
    {
        return $this->hasMany(Journal::class, 'class_id');
    }
}
