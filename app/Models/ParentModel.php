<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParentModel extends Model
{
    protected $table = 'parents';

    protected $fillable = [
        'parent_name',
        'email',
        'phone',
        'address',
    ];

    /**
     * One Parent can have many Support Tickets
     */
    public function supportTickets()
    {
        return $this->hasMany(SupportTicket::class, 'parent_id');
    }
}