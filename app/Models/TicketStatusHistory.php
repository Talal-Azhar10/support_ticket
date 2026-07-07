<?php

namespace App\Models;
use App\Models\Staff;
use Illuminate\Database\Eloquent\Model;

class TicketStatusHistory extends Model
{
    protected $table = 'ticket_status_histories';

    public $timestamps = false;

    protected $fillable = [
        'ticket_id',
        'old_status',
        'new_status',
        'changed_by',
        'created_at',
    ];

    public function ticket()
    {
        return $this->belongsTo(SupportTicket::class, 'ticket_id');
    }
    public function staff()
{
    return $this->belongsTo(Staff::class, 'changed_by');
}
}