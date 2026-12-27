<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessageMail;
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
                'address' => '[Alamat Kampus Placeholder]',
                'email' => '[Email Resmi Placeholder]',
                'phone' => '[Nomor Telepon Placeholder]',
                'map_label' => '[Embed Peta Lokasi Placeholder]',
            ]),
        ]);
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        $data = $request->validated();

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
