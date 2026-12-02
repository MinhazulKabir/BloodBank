<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $onlyUnread = $request->boolean('unread');

        $messages = ContactMessage::query()
            ->when($onlyUnread, static fn ($query) => $query->where('is_read', false))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.messages.index', compact('messages', 'onlyUnread'));
    }

    public function show(int $id): View
    {
        $message = ContactMessage::findOrFail($id);

        if (! $message->is_read) {
            $message->update(['is_read' => true]);
        }

        return view('admin.messages.show', compact('message'));
    }

    public function destroy(int $id): RedirectResponse
    {
        ContactMessage::findOrFail($id)->delete();

        return redirect()
            ->route('admin.messages.index')
            ->with('message', 'Message deleted.');
    }
}
