<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Support\SearchPattern;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', ContactMessage::class);

        $status = $request->query('status');
        $status = in_array($status, ['unread', 'read'], true) ? $status : 'all';

        $query = ContactMessage::query()->latest();

        if ($status === 'unread') {
            $query->unread();
        } elseif ($status === 'read') {
            $query->read();
        }

        if (filled($q = $request->query('q'))) {
            $pattern = SearchPattern::contains($q);
            $query->where(fn ($sub) => $sub
                ->whereLike('name', $pattern)
                ->orWhereLike('email', $pattern)
                ->orWhereLike('subject', $pattern));
        }

        $messages = $query->paginate(10)->withQueryString();

        $selected = null;
        if ($id = $request->query('message')) {
            $selected = ContactMessage::query()->find($id);
            if ($selected) {
                $this->authorize('view', $selected);
            }
        }
        // Default detail = item pertama halaman ini (tanpa query duplikat).
        $selected ??= $messages->items()[0] ?? null;

        // Belum dibaca memakai cache badge yang sama; total = belum + sudah (tanpa query count ketiga).
        $countUnread = ContactMessage::unreadCountCached();
        $countRead = ContactMessage::query()->read()->count();

        return view('admin.contact-messages.index', [
            'messages' => $messages,
            'selected' => $selected,
            'status' => $status,
            'filters' => $request->only(['q', 'status']),
            'countAll' => $countUnread + $countRead,
            'countUnread' => $countUnread,
            'countRead' => $countRead,
        ]);
    }

    public function toggleRead(ContactMessage $contactMessage): RedirectResponse
    {
        $this->authorize('update', $contactMessage);

        $contactMessage->update([
            'read_at' => $contactMessage->isUnread() ? now() : null,
        ]);

        return back()->with('success', $contactMessage->isUnread()
            ? 'Pesan ditandai sebagai belum dibaca.'
            : 'Pesan ditandai sebagai sudah dibaca.');
    }

    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $this->authorize('delete', $contactMessage);

        $contactMessage->delete();

        return redirect()->route('cms.contact-messages.index')
            ->with('success', 'Pesan kontak berhasil dihapus.');
    }
}
