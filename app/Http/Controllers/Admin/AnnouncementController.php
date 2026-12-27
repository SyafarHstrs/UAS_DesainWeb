<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    use ManagesMedia;

    public function __construct()
    {
        $this->authorizeResource(Announcement::class, 'announcement');
    }

    public function index(Request $request): View
    {
        $query = Announcement::query()->with('creator')->latest('published_at')->latest('id');

        if (filled($q = $request->query('q'))) {
            $query->whereLike('title', \App\Support\SearchPattern::contains($q));
        }

        if (filled($status = $request->query('status'))) {
            $query->where('status', $status);
        }

        return view('admin.announcements.index', [
            'announcements' => $query->paginate(10)->withQueryString(),
            'filters' => $request->only(['q', 'status']),
        ]);
    }

    public function create(): View
    {
        return view('admin.announcements.create', ['announcement' => new Announcement]);
    }

    public function store(AnnouncementRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $this->storeMedia($request->file('attachment'), 'announcements');
        }

        $data['created_by'] = $request->user()->id;
        Announcement::query()->create($data);

        return redirect()->route('cms.announcements.index')->with('success', 'Pengumuman berhasil dibuat.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', ['announcement' => $announcement]);
    }

    public function update(AnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('attachment')) {
            $this->deleteMediaPath($announcement->attachment);
            $data['attachment'] = $this->storeMedia($request->file('attachment'), 'announcements');
        } else {
            unset($data['attachment']);
        }

        $announcement->update($data);

        return redirect()->route('cms.announcements.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $this->deleteMediaPath($announcement->attachment);
        $announcement->delete();

        return redirect()->route('cms.announcements.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
