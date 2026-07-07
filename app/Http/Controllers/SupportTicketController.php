<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\ParentModel;
use App\Models\TicketCategory;
use App\Models\Department;
use App\Models\Staff;
use App\Models\SupportTicket;
use App\Models\TicketStatusHistory;

class SupportTicketController extends Controller
{
    /**
     * Display all tickets
     */
    public function index()
    {
        $tickets = SupportTicket::with([
            'student',
            'category',
            'department',
            'assignedStaff'
        ])->get();

        return view('tickets.index', compact('tickets'));
    }

    /**
     * Show Create Ticket Form
     */
    public function create()
    {
        $students = Student::all();
        $parents = ParentModel::all();
        $categories = TicketCategory::all();
        $staff = Staff::all();

        return view('tickets.create', compact(
            'students',
            'parents',
            'categories',
            'staff'
        ));
    }

    /**
     * Store New Ticket
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'category_id' => 'required|exists:ticket_categories,id',
            'subject' => 'required|max:255',
            'description' => 'required',
            'priority' => 'required|in:Low,Medium,High,Urgent',
            'assigned_staff_id' => 'nullable|exists:staff,id',
        ]);

        $category = TicketCategory::findOrFail($request->category_id);

        $ticketNumber = 'TKT-' . date('YmdHis');

        SupportTicket::create([

            'ticket_number' => $ticketNumber,

            // Temporary parent until login module
            'parent_id' => 1,

            'student_id' => $request->student_id,

            'category_id' => $request->category_id,

            'department_id' => $category->department_id,

            'assigned_staff_id' => $request->assigned_staff_id,

            'subject' => $request->subject,

            'description' => $request->description,

            'priority' => $request->priority,

            'status' => 'Open',

        ]);

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket Created Successfully');
    }

    /**
     * Update Ticket Status
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Open,In Progress,On Hold,Resolved,Closed',
        ]);

        $ticket = SupportTicket::findOrFail($id);

        $oldStatus = $ticket->status;

        if ($oldStatus == $request->status) {
            return redirect()->route('tickets.index')
                ->with('success', 'No status change detected.');
        }

        $ticket->status = $request->status;
        $ticket->save();

        TicketStatusHistory::create([
            'ticket_id' => $ticket->id,
            'old_status' => $oldStatus,
            'new_status' => $request->status,

            // Will later come from logged in staff
            'changed_by' => $ticket->assigned_staff_id,

            'created_at' => now(),
        ]);

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket status updated successfully.');
    }

    /**
     * Show Edit Ticket Form
     */
    public function edit($id)
    {
        $ticket = SupportTicket::findOrFail($id);

        $students = Student::all();
        $parents = ParentModel::all();
        $categories = TicketCategory::all();
        $departments = Department::all();
        $staff = Staff::all();

        return view('tickets.edit', compact(
            'ticket',
            'students',
            'parents',
            'categories',
            'departments',
            'staff'
        ));
    }

    /**
     * Update Ticket
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'category_id' => 'required|exists:ticket_categories,id',
            'subject' => 'required|max:255',
            'description' => 'required',
            'priority' => 'required|in:Low,Medium,High,Urgent',
            'assigned_staff_id' => 'nullable|exists:staff,id',
        ]);

        $ticket = SupportTicket::findOrFail($id);

        $category = TicketCategory::findOrFail($request->category_id);

        $ticket->student_id = $request->student_id;
        $ticket->category_id = $request->category_id;
        $ticket->department_id = $category->department_id;
        $ticket->assigned_staff_id = $request->assigned_staff_id;
        $ticket->subject = $request->subject;
        $ticket->description = $request->description;
        $ticket->priority = $request->priority;

        $ticket->save();

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket Updated Successfully');
    }

    /**
     * Delete Ticket
     */
    public function destroy($id)
    {
        $ticket = SupportTicket::findOrFail($id);

        $ticket->delete();

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket Deleted Successfully');
    }
}