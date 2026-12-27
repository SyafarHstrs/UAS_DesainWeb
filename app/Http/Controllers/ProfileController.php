<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Support\PublicData;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __invoke(): View
    {
        $defaults = PublicData::profile();
        $merged = array_merge($defaults, Setting::getGroup('profile'));

        return view('profile', [
            'profile' => $merged,
        ]);
    }
}
