<?php

namespace App\Http\Controllers\Admin;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class AdminMessageController extends AdminController
{
    public function index(Request $request)
    {
        $request->validate(['status' => ['nullable', 'in:unread,read']]);

        $messages = ContactMessage::query()
            ->when($request->input('status') === 'unread', fn ($query) => $query->where('is_read', false))
            ->when($request->input('status') === 'read', fn ($query) => $query->where('is_read', true))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return $this->page('admin.messages.index', [
            'messages' => $messages,
            'unreadCount' => ContactMessage::where('is_read', false)->count(),
        ]);
    }

    public function toggle(ContactMessage $message)
    {
        $message->update(['is_read' => ! $message->is_read]);

        return response()->json($this->savedData($message->is_read ? 'Message marked as read.' : 'Message marked as unread.'));
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();

        return response()->json($this->savedData('Message deleted.'));
    }
}
