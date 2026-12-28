<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingsRequest;
use App\Models\Setting;
use App\Support\PublicData;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $defaults = PublicData::profile();

        return view('admin.settings.edit', [
            'profile' => Setting::getGroup('profile', $defaults),
            'contact' => Setting::getGroup('contact', [
                'address' => 'Kampus Arunika Pascasarjana — pendidikan pascasarjana jenjang Magister (S2) dan Doktor (S3)',
                'email' => 'Sekretariat Akademik Arunika Pascasarjana melalui formulir kontak',
                'phone' => 'Layanan informasi akademik melalui formulir kontak',
                'map_label' => 'Peta lokasi kampus dapat dimintakan melalui sekretariat akademik Arunika Pascasarjana.',
            ]),
        ]);
    }

    public function update(SettingsRequest $request): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $data = $request->validated();

        Setting::setValue('profile', 'introduction_title', $data['introduction_title'] ?? null);
        Setting::setValue('profile', 'hero_image_alt', $data['hero_image_alt'] ?? null);
        Setting::setValue('profile', 'vision', $data['vision'] ?? null);
        Setting::setValue('profile', 'introduction_texts', $this->lines($data['introduction_texts'] ?? null));
        Setting::setValue('profile', 'history', $this->pipeLines($data['history_text'] ?? null, ['period', 'text']));
        Setting::setValue('profile', 'values', $this->pipeLines($data['values_text'] ?? null, ['title', 'text', 'icon'], ['flask', 'users', 'book', 'globe']));
        Setting::setValue('profile', 'leadership', $this->pipeLines($data['leadership_text'] ?? null, ['role', 'name', 'description']));

        Setting::setValue('contact', 'address', $data['contact_address'] ?? null);
        Setting::setValue('contact', 'email', $data['contact_email'] ?? null);
        Setting::setValue('contact', 'phone', $data['contact_phone'] ?? null);
        Setting::setValue('contact', 'map_label', $data['contact_map_label'] ?? null);

        return redirect()->route('cms.settings.edit')->with('success', 'Pengaturan institusi & kontak berhasil disimpan.');
    }

    private function lines(?string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $text))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    private function pipeLines(?string $text, array $keys, array $icons = []): array
    {
        return collect($this->lines($text))->map(function (string $line, int $index) use ($keys, $icons) {
            $parts = array_map('trim', explode('|', $line));
            $row = [];

            foreach ($keys as $i => $key) {
                $row[$key] = $parts[$i] ?? ($key === 'icon' ? ($icons[$index] ?? 'book') : '');
            }

            return $row;
        })->values()->all();
    }
}
