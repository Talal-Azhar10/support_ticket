<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table = 'staff';

    protected $fillable = [
        'staff_name',
        'email',
        'phone',
        'department_id',
        'designation',
    ];

    // A staff member belongs to one department
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    // A staff member can update many ticket status histories
    public function statusHistories()
    {
        return $this->hasMany(TicketStatusHistory::class, 'changed_by');
    }
}