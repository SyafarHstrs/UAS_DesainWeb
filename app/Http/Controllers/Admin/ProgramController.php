<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProgramRequest;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramController extends Controller
{
    use ManagesMedia;

    public function __construct()
    {
        $this->authorizeResource(Program::class, 'program');
    }

    public function index(Request $request): View
    {
        $query = Program::query()->orderBy('degree_level')->orderBy('name');

        if (filled($q = $request->query('q'))) {
            $query->whereLike('name', \App\Support\SearchPattern::contains($q));
        }

        if (filled($status = $request->query('status'))) {
            $query->where('status', $status);
        }

        return view('admin.programs.index', [
            'programs' => $query->paginate(10)->withQueryString(),
            'filters' => $request->only(['q', 'status']),
        ]);
    }

    public function create(): View
    {
        return view('admin.programs.create', ['program' => new Program]);
    }

    public function store(ProgramRequest $request): RedirectResponse
    {
        $data = $this->prepareData($request->validated());

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeMedia($request->file('image'), 'programs');
        }

        Program::query()->create($data);

        return redirect()->route('cms.programs.index')->with('success', 'Program studi berhasil dibuat.');
    }

    public function edit(Program $program): View
    {
        return view('admin.programs.edit', ['program' => $program]);
    }

    public function update(ProgramRequest $request, Program $program): RedirectResponse
    {
        $data = $this->prepareData($request->validated());

        if ($request->hasFile('image')) {
            $this->deleteMediaPath($program->image);
            $data['image'] = $this->storeMedia($request->file('image'), 'programs');
        } else {
            unset($data['image']);
        }

        $program->update($data);

        return redirect()->route('cms.programs.index')->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $this->deleteMediaPath($program->image);
        $program->delete();

        return redirect()->route('cms.programs.index')->with('success', 'Program studi berhasil dihapus.');
    }

    private function prepareData(array $data): array
    {
        $data['objectives'] = $this->lines($data['objectives_text'] ?? null);
        $data['graduate_profiles'] = $this->keyValueLines($data['graduate_profiles_text'] ?? null, 'title', 'text');
        $data['curriculum'] = $this->curriculumLines($data['curriculum_text'] ?? null);

        unset($data['objectives_text'], $data['graduate_profiles_text'], $data['curriculum_text']);

        return $data;
    }

    private function lines(?string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $text))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    private function keyValueLines(?string $text, string $key1, string $key2): array
    {
        return collect($this->lines($text))->map(function (string $line) use ($key1, $key2) {
            $parts = array_map('trim', explode('|', $line));

            return [
                $key1 => $parts[0] ?? '',
                $key2 => $parts[1] ?? '',
            ];
        })->values()->all();
    }

    private function curriculumLines(?string $text): array
    {
        return collect($this->lines($text))->map(function (string $line) {
            $parts = array_map('trim', explode('|', $line));

            return [
                'semester' => $parts[0] ?? '',
                'focus' => $parts[1] ?? '',
                'sks' => $parts[2] ?? '',
            ];
        })->values()->all();
    }
}
