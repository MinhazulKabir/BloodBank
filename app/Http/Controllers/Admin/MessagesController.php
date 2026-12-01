<?php

namespace App\Http\Controllers\Admin;

use App\ContactMessage;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MessagesController extends Controller
{
    public function index(): View
    {
        abort_unless(Gate::allows('message_access'), 403);

        $messages = ContactMessage::latest('id')->get();

        return view('admin.messages.index', compact('messages'));
    }

    public function show(int $id): View
    {
        abort_unless(Gate::allows('message_access'), 403);

        $message = ContactMessage::findOrFail($id);
        if (! $message->is_read) {
            $message->update(['is_read' => true]);
        }

        return view('admin.messages.show', compact('message'));
    }

    public function destroy(int $id): RedirectResponse
    {
        abort_unless(Gate::allows('message_delete'), 403);

        $message = ContactMessage::findOrFail($id);
        $message->delete();

        return redirect()
            ->route('admin.messages.index')
            ->with('message', 'Message deleted.');
    }
}
