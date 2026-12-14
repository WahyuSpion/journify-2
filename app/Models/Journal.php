<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Journal extends Model
    {
    protected $guarded = ['id'];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }
    public function subject()
    {
    return $this->belongsTo(Subject::class);
    }

}
