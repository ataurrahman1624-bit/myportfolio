<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(): View
    {
        return view('admin.messages.index', [
            'messages' => ContactMessage::query()->latest()->paginate(15),
        ]);
    }

    public function show(ContactMessage $contactMessage): View
    {
        if (! $contactMessage->is_read) {
            $contactMessage->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        return view('admin.messages.show', [
            'message' => $contactMessage,
        ]);
    }

    public function toggleRead(ContactMessage $contactMessage): RedirectResponse
    {
        $markRead = ! $contactMessage->is_read;

        $contactMessage->update([
            'is_read' => $markRead,
            'read_at' => $markRead ? now() : null,
        ]);

        return back()->with('success', $markRead ? 'Message marked as read.' : 'Message marked as unread.');
    }

    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->delete();

        return redirect()
            ->route('admin.messages.index')
            ->with('success', 'Message deleted.');
    }
}
