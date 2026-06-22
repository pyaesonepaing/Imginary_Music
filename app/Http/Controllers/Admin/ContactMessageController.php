<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function index()
    {
        $messages = ContactMessage::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.contact.index', compact('messages'));
    }

    public function show(ContactMessage $contactMessage)
    {
        $contactMessage->load('user');

        return view('admin.contact.show', compact('contactMessage'));
    }

    public function updateStatus(Request $request, ContactMessage $contactMessage)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,replied,closed'],
        ]);

        $data = [
            'status' => $validated['status'],
        ];

        if ($validated['status'] === 'replied' && !$contactMessage->replied_at) {
            $data['replied_at'] = now();
        }

        $contactMessage->update($data);

        return redirect()
            ->route('admin.contact.show', $contactMessage)
            ->with('success', 'Message status updated successfully.');
    }
}