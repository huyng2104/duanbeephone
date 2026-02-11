<?php

namespace App\Http\Controllers\Admin;

use App\Models\Ticket;
use App\Models\UserNotification;
use App\Models\ActivityLog;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with('user')->orderByDesc('id')->paginate(15);
        $satisfactionAvg = Ticket::whereNotNull('satisfaction_rating')->avg('satisfaction_rating');
        $satisfactionCount = Ticket::whereNotNull('satisfaction_rating')->count();
        return view('admin.tickets.index', compact('tickets', 'satisfactionAvg', 'satisfactionCount'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('user');
        return view('admin.tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        $statuses = ['open', 'in_progress', 'closed'];
        $priorities = ['low', 'normal', 'high', 'urgent'];
        return view('admin.tickets.edit', compact('ticket', 'statuses', 'priorities'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:open,in_progress,closed',
            'priority' => 'required|in:low,normal,high,urgent',
            'admin_reply' => 'nullable|string',
            'forwarded_to' => 'nullable|string|max:191',
        ]);

        $ticket->update($validated);
        ActivityLog::create([
            'user_id' => $ticket->user_id,
            'actor_id' => session('admin_id'),
            'action' => 'ticket.update',
            'meta' => json_encode([
                'ticket_id' => $ticket->id,
                'status' => $validated['status'],
                'priority' => $validated['priority'],
                'forwarded_to' => $validated['forwarded_to'] ?? null,
            ]),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $reply = trim((string) ($validated['admin_reply'] ?? ''));
        $message = $reply !== '' ? $reply : ('Trạng thái mới: ' . $validated['status']);

        UserNotification::create([
            'user_id' => $ticket->user_id,
            'title' => 'Phản hồi yêu cầu hỗ trợ',
            'message' => $message,
            'type' => 'ticket',
            'data' => [
                'ticket_id' => $ticket->id,
                'status' => $validated['status'],
                'priority' => $validated['priority'],
            ],
        ]);
        return redirect('/admin/tickets')->with('success', 'Cập nhật yêu cầu hỗ trợ thành công');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect('/admin/tickets')->with('success', 'Xóa yêu cầu hỗ trợ thành công');
    }
}
