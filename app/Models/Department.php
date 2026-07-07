<?php

namespace App\Models;
use App\Models\Staff;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $table = 'departments';

    protected $fillable = [
        'department_name',
    ];
    public function ticketCategories()
{
    return $this->hasMany(TicketCategory::class);
}
public function staff()
{
    return $this->hasMany(Staff::class, 'department_id');
}
}