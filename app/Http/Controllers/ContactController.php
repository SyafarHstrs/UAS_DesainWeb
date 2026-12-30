<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessageMail;
use App\Models\ContactMessage;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('contact', [
            'contact' => Setting::getGroup('contact', [
                'address' => 'Kampus Arunika Pascasarjana — pendidikan pascasarjana jenjang Magister (S2) dan Doktor (S3)',
                'email' => 'Sekretariat Akademik Arunika Pascasarjana melalui formulir kontak',
                'phone' => 'Layanan informasi akademik melalui formulir kontak',
                'map_label' => 'Peta lokasi kampus dapat dimintakan melalui sekretariat akademik Arunika Pascasarjana.',
            ]),
        ]);
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Simpan ke kotak masuk CMS (Pesanan Kontak, khusus Admin) — mail tetap dikirim di bawah.
        ContactMessage::query()->create($data);

        $contact = Setting::getGroup('contact');
        $recipient = filter_var($contact['email'] ?? '', FILTER_VALIDATE_EMAIL)
            ? $contact['email']
            : config('mail.from.address');

        if (filled($recipient)) {
            Mail::to($recipient)->send(new ContactMessageMail(
                $data['name'],
                $data['email'],
                $data['subject'],
                $data['message'],
            ));
        }

        return redirect()->route('contact.show')->with('success', 'Pesan Anda berhasil dikirim. Terima kasih telah menghubungi Arunika Pascasarjana.');
    }
}
