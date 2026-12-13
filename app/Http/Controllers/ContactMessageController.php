<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ContactMessageController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless($request->user()?->id === 1, 403);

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

    public function markAsRead(Request $request, ContactMessage $contactMessage): RedirectResponse
    {
        abort_unless($request->user()?->id === 1, 403);

        if (is_null($contactMessage->read_at)) {
            $contactMessage->update(['read_at' => now()]);
        }

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Message marked as read.',
        ]);
    }

    public function destroy(Request $request, ContactMessage $contactMessage): RedirectResponse
    {
        abort_unless($request->user()?->id === 1, 403);

        $contactMessage->delete();

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Message deleted.',
        ]);
    }
}
