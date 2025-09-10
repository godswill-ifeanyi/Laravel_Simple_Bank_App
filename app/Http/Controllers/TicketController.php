<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use App\Helpers\ActivityLogger;

class TicketController extends Controller
{
    public function create() {
        return view('user.add-ticket');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // Default priority
        $priority = 'low';

        // Convert message to lowercase for easier keyword matching
        $text = strtolower($validated['subject'].' '.$validated['message']);

        if (str_contains($text, 'urgent') || str_contains($text, 'failed transaction') || str_contains($text, 'fraud') || str_contains($text, 'hacked')) {
            $priority = 'high';
        } elseif (str_contains($text, 'payment') || str_contains($text, 'delay') || str_contains($text, 'error')) {
            $priority = 'medium';
        }

        // Handle image upload if provided
        $imagePath = null;
        if ($request->hasFile('image')) {
            // $imagePath = $request->file('image')->store('tickets', 'public');
            // php artisan storage:link

            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/tickets'), $filename);
            $imagePath = 'uploads/tickets/'.$filename;
        }

        $ticket = Ticket::create([
            'ticket_id' => uniqid(),
            'user_id' => auth()->id(),
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'priority' => $priority,
            'status' => 'open',
            'image' => $imagePath,
        ]);

        ActivityLogger::log('Ticket Created', "Ticket #{$ticket->id} created by {$ticket->user->email}");

        return redirect('/user/support')->with('success', "Ticket created successfully.");
    }

    public function edit($id) {
        $ticket = Ticket::find($id);

        return view('admin.edit-ticket', compact('ticket'));
    }

    public function update(Request $request, $id) {
        $ticket = Ticket::find($id);
        $ticket->status = $request->status;
        $ticket->save();

        return redirect('/admin')->with('success', "Ticket edited successfully.");
    }
}
