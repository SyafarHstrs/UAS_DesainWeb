<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        return view('programs.index', [
            'programs' => Program::query()->published()->orderBy('degree_level')->orderBy('name')->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $program = Program::query()->published()->where('slug', $slug)->firstOrFail();

        return view('programs.show', [
            'program' => $program,
            'relatedPrograms' => Program::query()->published()->where('slug', '!=', $slug)->orderBy('name')->get(),
        ]);
    }
}
