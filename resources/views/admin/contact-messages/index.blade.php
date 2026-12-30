@extends('layouts.admin')

@section('title', 'Pesan Kontak — CMS Arunika Pascasarjana')
@section('breadcrumb', 'CMS / Pesan Kontak (Khusus Admin)')

@section('content')
    @php
        $tabClass = fn (bool $active) => 'inline-flex min-h-11 items-center px-3.5 py-2 rounded-lg font-display text-sm font-semibold transition '.
            ($active ? 'bg-deep-brown text-white' : 'border border-outline-variant bg-white text-deep-brown hover:border-terracotta hover:text-terracotta');
        $listParams = fn ($id) => array_merge($filters, ['message' => $id]);
        $showingDetailMobile = filled(request('message'));
    @endphp

    {{-- Judul & ringkasan belum dibaca (desain 24_admin_inbox) --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="font-display text-3xl font-bold">Pesan Kontak</h1>
            <p class="mt-1 font-body text-base text-on-surface-variant">Kelola pesan masuk dari formulir Kontak website publik Arunika Pascasarjana.</p>
        </div>
        <span class="self-start rounded-full bg-tertiary-container px-3 py-1.5 font-mono text-xs tracking-wider text-on-tertiary-container uppercase tabular-nums sm:self-auto">{{ $countUnread }} Belum Dibaca</span>
    </div>

    {{-- Pencarian & filter status --}}
    <div class="mt-7 flex flex-col justify-between gap-4 rounded-xl border border-outline-variant bg-white p-4 md:flex-row md:items-center">
        <form method="GET" action="{{ route('cms.contact-messages.index') }}" class="flex flex-1 items-center gap-2" role="search">
            @if ($status !== 'all') <input type="hidden" name="status" value="{{ $status }}"> @endif
            <label class="relative flex-1">
                <span class="sr-only">Cari pesan kontak</span>
                <svg class="pointer-events-none absolute top-1/2 left-3 h-5 w-5 -translate-y-1/2 text-on-surface-variant" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari pengirim, email, atau subjek pesan..." class="form-input pl-10">
            </label>
            <button type="submit" class="btn-outline shrink-0">Cari</button>
        </form>
        <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter Status Pesan">
            <a href="{{ route('cms.contact-messages.index', array_merge($filters, ['status' => 'all'])) }}" role="tab" aria-selected="{{ $status === 'all' }}" class="{{ $tabClass($status === 'all') }}">Semua ({{ $countAll }})</a>
            <a href="{{ route('cms.contact-messages.index', array_merge($filters, ['status' => 'unread'])) }}" role="tab" aria-selected="{{ $status === 'unread' }}" class="{{ $tabClass($status === 'unread') }}">Belum Dibaca ({{ $countUnread }})</a>
            <a href="{{ route('cms.contact-messages.index', array_merge($filters, ['status' => 'read'])) }}" role="tab" aria-selected="{{ $status === 'read' }}" class="{{ $tabClass($status === 'read') }}">Sudah Dibaca ({{ $countRead }})</a>
        </div>
    </div>

    {{-- Master–detail: daftar (kiri) & detail (kanan); mobile bergantian --}}
    <div class="mt-6 grid items-start gap-6 lg:grid-cols-12">

        <section aria-label="Daftar Pesan Masuk" class="{{ $showingDetailMobile ? 'hidden lg:block' : '' }} overflow-hidden rounded-xl border border-outline-variant bg-white lg:col-span-5">
            <div class="flex items-center justify-between border-b border-outline-variant bg-soft-sand px-4 py-3">
                <span class="font-mono text-[11px] tracking-wider text-on-surface-variant uppercase">Kotak Masuk</span>
                <span class="font-mono text-[11px] tracking-wider text-on-surface-variant tabular-nums">{{ $messages->total() }} pesan</span>
            </div>
            <div class="divide-y divide-outline-variant">
                @forelse ($messages as $message)
                    @php $isSelected = $selected && $selected->id === $message->id; @endphp
                    <a href="{{ route('cms.contact-messages.index', $listParams($message->id)) }}"
                       class="flex min-h-11 flex-col gap-1.5 p-4 transition-colors {{ $isSelected ? 'border-l-4 border-terracotta bg-soft-sand/60' : 'hover:bg-soft-sand/40' }}"
                       @if ($isSelected) aria-current="true" @endif>
                        <span class="flex items-center justify-between gap-2">
                            <span class="font-display text-base font-bold">{{ $message->name }}</span>
                            @if ($message->isUnread())
                                <span class="shrink-0 rounded-full bg-tertiary-container px-2 py-0.5 font-mono text-[11px] tracking-wider text-on-tertiary-container uppercase">Belum Dibaca</span>
                            @else
                                <span class="shrink-0 rounded-full bg-soft-sand px-2 py-0.5 font-mono text-[11px] tracking-wider text-on-surface-variant uppercase">Sudah Dibaca</span>
                            @endif
                        </span>
                        <span class="font-mono text-sm break-all text-on-surface-variant">{{ $message->email }}</span>
                        <span class="font-display text-[15px] font-semibold">{{ $message->subject }}</span>
                        <span class="font-mono text-xs text-on-surface-variant tabular-nums">{{ \App\Support\IndonesianDate::format($message->created_at) }}</span>
                    </a>
                @empty
                    <div class="flex flex-col items-center gap-2 p-8 text-center">
                        <svg class="h-10 w-10 text-on-surface-variant" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16v12H4z"/><path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8 6 8-6"/></svg>
                        <p class="font-display text-base font-bold">Tidak ada pesan ditemukan</p>
                        <p class="font-body text-sm text-on-surface-variant">Coba ubah filter status atau kata kunci pencarian.</p>
                    </div>
                @endforelse
            </div>
            @if ($messages->hasPages())
                <div class="border-t border-outline-variant p-4">{{ $messages->links() }}</div>
            @endif
        </section>

        <section aria-label="Detail Pesan" class="{{ $showingDetailMobile ? '' : 'hidden' }} flex flex-col gap-6 rounded-xl border border-outline-variant bg-white p-6 lg:col-span-7 lg:flex lg:p-8">
            @if ($selected)
                <a href="{{ route('cms.contact-messages.index', $filters) }}" class="inline-flex min-h-11 items-center gap-2 self-start font-display text-sm font-semibold text-terracotta lg:hidden">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m0 0 6-6m-6 6 6 6"/></svg>
                    Kembali ke Daftar Pesan
                </a>

                <div class="flex flex-col gap-3 border-b border-outline-variant pb-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        @if ($selected->isUnread())
                            <span class="rounded-full bg-tertiary-container px-2.5 py-1 font-mono text-[11px] tracking-wider text-on-tertiary-container uppercase">Belum Dibaca</span>
                        @else
                            <span class="rounded-full bg-secondary-container px-2.5 py-1 font-mono text-[11px] tracking-wider text-on-secondary-container uppercase">Sudah Dibaca</span>
                        @endif
                        <span class="font-mono text-xs text-on-surface-variant tabular-nums">{{ \App\Support\IndonesianDate::format($selected->created_at) }} • {{ $selected->created_at?->format('H:i') }} WIB</span>
                    </div>
                    <h2 class="font-display text-2xl font-bold break-words">{{ $selected->subject }}</h2>
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                        <span class="font-display text-base font-bold">{{ $selected->name }}</span>
                        <a href="mailto:{{ $selected->email }}" class="font-body text-sm break-all text-terracotta hover:underline">{{ $selected->email }}</a>
                    </div>
                </div>

                <div class="flex max-w-prose flex-col gap-4 whitespace-pre-line">
                    @foreach (preg_split("/\n{2,}/", $selected->message) as $paragraph)
                        <p class="font-body text-[15px] leading-relaxed">{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-outline-variant pt-4" x-data="{ confirmDelete: false }">
                    <form method="POST" action="{{ route('cms.contact-messages.toggle-read', $selected) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn-primary">
                            @if ($selected->isUnread())
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16v12H4z"/><path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8 6 8-6"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 15 2 2 4-4"/></svg>
                                Tandai Sudah Dibaca
                            @else
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16v12H4z"/><path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8 6 8-6"/></svg>
                                Tandai Belum Dibaca
                            @endif
                        </button>
                    </form>

                    <template x-if="!confirmDelete">
                        <button type="button" @click="confirmDelete = true" class="inline-flex min-h-11 items-center gap-2 rounded-lg border border-error px-4 py-2.5 font-display text-sm font-semibold text-error transition hover:bg-error hover:text-white">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M9 7V5h6v2m-8 0 1 13h8l1-13M10 11v6m4-6v6"/></svg>
                            Hapus Pesan
                        </button>
                    </template>
                    <template x-if="confirmDelete">
                        <form method="POST" action="{{ route('cms.contact-messages.destroy', $selected) }}" class="flex flex-wrap items-center gap-2 rounded-lg bg-red-50 px-3 py-2">
                            @csrf @method('DELETE')
                            <span class="font-body text-sm">Hapus pesan ini?</span>
                            <button type="submit" class="inline-flex min-h-11 items-center rounded-lg bg-error px-3 py-2 font-display text-sm font-semibold text-white">Ya, Hapus</button>
                            <button type="button" @click="confirmDelete = false" class="btn-outline">Batal</button>
                        </form>
                    </template>
                </div>
            @else
                <div class="flex flex-col items-center gap-2 py-12 text-center">
                    <svg class="h-12 w-12 text-on-surface-variant" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16v12H4z"/><path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8 6 8-6"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 15 2 2 4-4"/></svg>
                    <p class="font-display text-lg font-bold">Pilih pesan untuk membaca isi lengkap</p>
                    <p class="font-body text-sm text-on-surface-variant">Klik salah satu pesan pada daftar di sebelah kiri.</p>
                </div>
            @endif
        </section>
    </div>
@endsection
