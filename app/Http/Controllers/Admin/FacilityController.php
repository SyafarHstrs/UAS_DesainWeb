<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    use ManagesMedia;

    public function __construct()
    {
        $this->authorizeResource(Facility::class, 'facility');
    }

    public function index(Request $request): View
    {
        $query = Facility::query()->orderBy('name');

        if (filled($q = $request->query('q'))) {
            $query->where(fn ($sub) => $sub->whereLike('name', \App\Support\SearchPattern::contains($q))->orWhereLike('description', \App\Support\SearchPattern::contains($q)));
        }

        return view('admin.facilities.index', [
            'facilities' => $query->paginate(10)->withQueryString(),
            'filters' => $request->only(['q']),
        ]);
    }

    public function create(): View
    {
        return view('admin.facilities.create', ['facility' => new Facility]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeMedia($request->file('image'), 'facilities');
        }

        Facility::query()->create($data);

        return redirect()->route('cms.facilities.index')->with('success', 'Fasilitas berhasil dibuat.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.edit', ['facility' => $facility]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeMedia($request->file('image'), 'facilities');
            $this->deleteMediaPath($facility->image);
        } else {
            unset($data['image']);
        }

        $facility->update($data);

        return redirect()->route('cms.facilities.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->deleteMediaPath($facility->image);
        $facility->delete();

        return redirect()->route('cms.facilities.index')->with('success', 'Fasilitas berhasil dihapus.');
    }
}
