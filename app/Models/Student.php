<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'students';

   protected $fillable = [
    'parent_id',
    'student_name',
    'class',
    'section',
    'roll_no'
];

    public function tickets()
    {
        return $this->hasMany(SupportTicket::class);
    }
}