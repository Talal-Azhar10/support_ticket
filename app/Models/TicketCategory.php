<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketCategory extends Model
{
    protected $table = 'ticket_categories';

    protected $fillable = [
        'category_name',
        'department_id',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}