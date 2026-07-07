<?php

namespace App\Models;
use App\Models\ParentModel;
use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    protected $table = 'support_tickets';

    protected $fillable = [
        'ticket_number',
        'parent_id',
        'student_id',
        'category_id',
        'department_id',
        'staff_id',
        'subject',
        'description',
        'priority',
        'status',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function category()
    {
        return $this->belongsTo(TicketCategory::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function parent()
    {
    return $this->belongsTo(ParentModel::class, 'parent_id');
    }
    public function assignedStaff()
{
    return $this->belongsTo(Staff::class, 'assigned_staff_id');
}
}