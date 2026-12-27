<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SeminarRequest;
use App\Models\Seminar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SeminarController extends Controller
{
    use ManagesMedia;

    public function __construct()
    {
        $this->authorizeResource(Seminar::class, 'seminar');
    }

    public function index(Request $request): View
    {
        $query = Seminar::query()->with('creator')->latest('event_date');

        if (filled($q = $request->query('q'))) {
            $query->where(fn ($sub) => $sub->whereLike('title', \App\Support\SearchPattern::contains($q))->orWhereLike('speaker', \App\Support\SearchPattern::contains($q)));
        }

        if (filled($status = $request->query('status'))) {
            $query->where('status', $status);
        }

        if (filled($degree = $request->query('degree_level'))) {
            $query->where('degree_level', $degree);
        }

        return view('admin.seminars.index', [
            'seminars' => $query->paginate(10)->withQueryString(),
            'filters' => $request->only(['q', 'status', 'degree_level']),
            'categories' => Seminar::query()->distinct()->whereNotNull('category')->pluck('category'),
        ]);
    }

    public function create(): View
    {
        return view('admin.seminars.create', ['seminar' => new Seminar]);
    }

    public function store(SeminarRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->prepareData($data, $request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeMedia($request->file('image'), 'seminars');
        }

        $data['created_by'] = $request->user()->id;
        Seminar::query()->create($data);

        return redirect()->route('cms.seminars.index')->with('success', 'Seminar berhasil dibuat.');
    }

    public function edit(Seminar $seminar): View
    {
        return view('admin.seminars.edit', ['seminar' => $seminar]);
    }

    public function update(SeminarRequest $request, Seminar $seminar): RedirectResponse
    {
        $data = $request->validated();
        $this->prepareData($data, $request);

        if ($request->hasFile('image')) {
            $this->deleteMediaPath($seminar->image);
            $data['image'] = $this->storeMedia($request->file('image'), 'seminars');
        } else {
            unset($data['image']);
        }

        $seminar->update($data);

        return redirect()->route('cms.seminars.index')->with('success', 'Seminar berhasil diperbarui.');
    }

    public function destroy(Seminar $seminar): RedirectResponse
    {
        $this->deleteMediaPath($seminar->image);
        $seminar->delete();

        return redirect()->route('cms.seminars.index')->with('success', 'Seminar berhasil dihapus.');
    }

    private function prepareData(array &$data, SeminarRequest $request): void
    {
        if (blank($data['description'] ?? null) && filled($data['content'] ?? null)) {
            $data['description'] = Str::limit(strip_tags($data['content']), 300);
        }

        if (blank($data['degree_level'] ?? null)) {
            $data['degree_level'] = 'S2 & S3';
        }
    }
}
