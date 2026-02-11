<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\UserNotification;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $tickets = Ticket::where('user_id', $user->id)->orderByDesc('id')->get();

        return response()->json([
            'items' => $tickets,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:191',
            'message' => 'required|string|max:2000',
            'priority' => 'nullable|in:low,normal,high',
        ]);

        $ticket = Ticket::create([
            'user_id' => $request->user()->id,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'priority' => $validated['priority'] ?? 'normal',
            'status' => 'pending',
        ]);

        UserNotification::create([
            'user_id' => $request->user()->id,
            'title' => 'Đã nhận yêu cầu hỗ trợ',
            'message' => 'Chúng tôi đã ghi nhận yêu cầu: ' . $ticket->subject,
            'type' => 'ticket',
            'data' => [
                'ticket_id' => $ticket->id,
                'status' => $ticket->status,
            ],
        ]);

        return response()->json([
            'ticket' => $ticket,
        ], 201);
    }
}
