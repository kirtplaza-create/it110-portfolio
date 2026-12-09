<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ContactMessageController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Inbox/Index', [
            'messages' => ContactMessage::latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'message' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        ContactMessage::create($validated);

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Message sent! Thanks for reaching out.',
        ]);
    }

    public function markAsRead(ContactMessage $contactMessage): RedirectResponse
    {
        if (is_null($contactMessage->read_at)) {
            $contactMessage->update(['read_at' => now()]);
        }

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Message marked as read.',
        ]);
    }

    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->delete();

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Message deleted.',
        ]);
    }
}
