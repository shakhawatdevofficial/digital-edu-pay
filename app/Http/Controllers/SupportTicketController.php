<?php

namespace App\Http\Controllers;

use App\Mail\SupportTicketReplyMail;
use App\Models\AdminNotification;
use App\Models\ParentNotification;
use App\Models\SchoolNotification;
use App\Models\SupportTicket;
use App\Models\SupportTicketReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SupportTicketController extends Controller
{
    // ========================
    // ADMIN PANEL
    // ========================
    public function adminIndex(Request $request)
    {
        $query = SupportTicket::with(['user', 'replies.user'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $tickets = $query->paginate(20)->withQueryString();

        return view('admin.tickets.index', compact('tickets'));
    }

    public function adminShow(SupportTicket $ticket)
    {
        $ticket->load(['user', 'replies.user']);

        return view('admin.tickets.show', compact('ticket'));
    }

    public function adminReply(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
            'status' => ['required', 'in:answered,closed'],
        ]);

        $reply = SupportTicketReply::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'message' => $validated['message'],
        ]);

        $ticket->update([
            'status' => $validated['status'],
            'last_reply_at' => now(),
        ]);

        // In-app notification to School or Parent
        if ($ticket->role === 'parent') {
            ParentNotification::create([
                'user_id' => $ticket->user_id,
                'type' => 'ticket_reply',
                'title' => "Ticket #{$ticket->ticket_number} Replied",
                'message' => "Admin replied to your support ticket: {$ticket->subject}",
                'url' => route('parent.tickets.index'),
            ]);
        } else {
            SchoolNotification::create([
                'user_id' => $ticket->user_id,
                'type' => 'ticket_reply',
                'title' => "Ticket #{$ticket->ticket_number} Replied",
                'message' => "Admin replied to your support ticket: {$ticket->subject}",
                'url' => route('school.tickets.index'),
            ]);
        }

        // Queued branded email notification
        if (!empty($ticket->user?->email)) {
            Mail::to($ticket->user->email)->queue(new SupportTicketReplyMail($ticket->fresh(['user']), $reply));
        }

        return back()->with('success', "Reply sent to Ticket #{$ticket->ticket_number} and queued for email delivery.");
    }

    public function adminClose(SupportTicket $ticket)
    {
        $ticket->update(['status' => 'closed']);

        return back()->with('success', "Ticket #{$ticket->ticket_number} marked as closed.");
    }

    // ========================
    // SCHOOL PANEL
    // ========================
    public function schoolIndex(Request $request)
    {
        $tickets = SupportTicket::with('replies.user')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(20);

        return view('school.tickets.index', compact('tickets'));
    }

    public function schoolStore(Request $request)
    {
        return $this->createTicket($request, 'school');
    }

    public function schoolShow(Request $request, SupportTicket $ticket)
    {
        return $this->userShow($request, $ticket, 'school', 'school.tickets.show');
    }

    public function schoolReply(Request $request, SupportTicket $ticket)
    {
        return $this->userReply($request, $ticket, 'school');
    }

    // ========================
    // PARENT PANEL
    // ========================
    public function parentIndex(Request $request)
    {
        $tickets = SupportTicket::with('replies.user')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(20);

        return view('parent.tickets.index', compact('tickets'));
    }

    public function parentStore(Request $request)
    {
        return $this->createTicket($request, 'parent');
    }

    public function parentShow(Request $request, SupportTicket $ticket)
    {
        return $this->userShow($request, $ticket, 'parent', 'parent.tickets.show');
    }

    public function parentReply(Request $request, SupportTicket $ticket)
    {
        return $this->userReply($request, $ticket, 'parent');
    }

    private function userShow(Request $request, SupportTicket $ticket, string $role, string $view)
    {
        if ($ticket->user_id !== $request->user()->id || $ticket->role !== $role) {
            abort(403);
        }

        $ticket->load('replies.user');

        return view($view, compact('ticket'));
    }

    private function userReply(Request $request, SupportTicket $ticket, string $role)
    {
        if ($ticket->user_id !== $request->user()->id || $ticket->role !== $role) {
            abort(403);
        }

        if ($ticket->status === 'closed') {
            return back()->with('error', 'This ticket is closed and cannot receive new replies.');
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
        ]);

        SupportTicketReply::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'message' => $validated['message'],
        ]);

        $ticket->update([
            'status' => 'open',
            'last_reply_at' => now(),
        ]);

        return back()->with('success', "Reply sent to Ticket #{$ticket->ticket_number}.");
    }

    private function createTicket(Request $request, string $role)
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:50'],
            'priority' => ['required', 'in:low,medium,high'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $ticketNumber = 'TKT-' . strtoupper(substr(uniqid(), -6));

        $ticket = SupportTicket::create([
            'ticket_number' => $ticketNumber,
            'user_id' => $request->user()->id,
            'role' => $role,
            'category' => $validated['category'],
            'priority' => $validated['priority'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'open',
        ]);

        AdminNotification::create([
            'type' => 'support_ticket',
            'title' => 'New Support Ticket #' . $ticket->ticket_number,
            'message' => "{$request->user()->name} ({$role}) opened a ticket: {$ticket->subject}",
            'url' => route('admin.tickets.index'),
        ]);

        return back()->with('success', "Support Ticket #{$ticket->ticket_number} created successfully.");
    }
}
