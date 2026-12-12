@extends('layouts.app')

@section('title', 'Dashboard Link & QR Code')

@section('content')
    {{-- Header & Summary Stats --}}
    <div class="mb-8 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                Koleksi Link &amp; QR Code
            </h1>
            <p class="mt-1.5 text-sm text-slate-600">
                Kelola tautan website favorit Anda dan hasilkan QR Code berformat vektor SVG yang tajam serta siap unduh.
            </p>
        </div>

        <div class="grid grid-cols-3 gap-3 sm:gap-4">
            <div class="rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
                <span class="block text-xs font-medium text-slate-500">Total Link</span>
                <span class="mt-0.5 block text-xl font-bold text-slate-900">{{ $stats['total_links'] }}</span>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
                <span class="block text-xs font-medium text-slate-500">Kategori</span>
                <span class="mt-0.5 block text-xl font-bold text-indigo-600">{{ $stats['total_categories'] }}</span>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
                <span class="block text-xs font-medium text-slate-500">Domain Unik</span>
                <span class="mt-0.5 block text-xl font-bold text-emerald-600">{{ $stats['total_domains'] }}</span>
            </div>
        </div>
    </div>

    {{-- Multi-Parameter Filter Bar --}}
    <section class="mb-8 rounded-2xl border border-slate-200 bg-white p-4 sm:p-5 shadow-sm">
        <form action="{{ route('links.index') }}" method="GET" class="grid grid-cols-1 gap-4 md:grid-cols-12 md:items-end">
            {{-- Search Input --}}
            <div class="md:col-span-5">
                <label for="search" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Cari Judul atau URL
                </label>
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </div>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Ketik judul website atau URL..."
                        class="block w-full rounded-xl border border-slate-300 bg-slate-50/50 py-2.5 pl-10 pr-3.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    >
                </div>
            </div>

            {{-- Category Filter --}}
            <div class="md:col-span-3">
                <label for="category_id" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Kategori
                </label>
                <select
                    id="category_id"
                    name="category_id"
                    class="block w-full rounded-xl border border-slate-300 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Domain Filter --}}
            <div class="md:col-span-2">
                <label for="domain" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Domain
                </label>
                <select
                    id="domain"
                    name="domain"
                    class="block w-full rounded-xl border border-slate-300 bg-slate-50/50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
                    <option value="">Semua Domain</option>
                    @foreach ($domains as $domainOption)
                        <option value="{{ $domainOption }}" @selected($domain === $domainOption)>
                            {{ $domainOption }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Buttons --}}
            <div class="md:col-span-2 flex items-center gap-2">
                <button
                    type="submit"
                    class="flex-1 inline-flex items-center justify-center gap-1.5 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                    </svg>
                    <span>Filter</span>
                </button>
                <a
                    href="{{ route('links.index') }}"
                    title="Reset Filter"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-100"
                >
                    Reset
                </a>
            </div>
        </form>

        @if ($search !== '' || ($categoryId !== null && $categoryId !== '') || $domain !== '')
            <div class="mt-3.5 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-3 text-xs text-slate-500">
                <span class="font-medium text-slate-700">Filter aktif:</span>
                @if ($search !== '')
                    <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-1 font-medium text-indigo-700">
                        Kata kunci: "{{ $search }}"
                    </span>
                @endif
                @if ($categoryId !== null && $categoryId !== '')
                    @php
                        $selectedCategory = $categories->firstWhere('id', (int) $categoryId);
                    @endphp
                    @if ($selectedCategory)
                        <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-1 font-medium text-amber-700">
                            Kategori: {{ $selectedCategory->name }}
                        </span>
                    @endif
                @endif
                @if ($domain !== '')
                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 font-medium text-emerald-700">
                        Domain: {{ $domain }}
                    </span>
                @endif
                <span class="ml-auto text-slate-500">
                    Menampilkan <strong class="text-slate-700">{{ $links->total() }}</strong> hasil
                </span>
            </div>
        @endif
    </section>

    {{-- Grid Card List --}}
    @if ($links->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center shadow-sm">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />
                </svg>
            </div>
            <h2 class="mt-4 text-lg font-bold text-slate-900">Belum ada link yang cocok</h2>
            <p class="mt-1 text-sm text-slate-500">
                @if ($search !== '' || ($categoryId !== null && $categoryId !== '') || $domain !== '')
                    Coba ubah kata kunci atau reset filter pencarian Anda.
                @else
                    Mulai tambahkan link pertama Anda untuk menghasilkan QR Code SVG secara otomatis.
                @endif
            </p>
            <div class="mt-6 flex items-center justify-center gap-3">
                @if ($search !== '' || ($categoryId !== null && $categoryId !== '') || $domain !== '')
                    <a href="{{ route('links.index') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Reset Filter
                    </a>
                @endif
                <a href="{{ route('links.create') }}" class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                    + Tambah Link Baru
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($links as $link)
                <article class="group flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md">
                    <div>
                        {{-- Badges Row --}}
                        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                            <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-600/15">
                                {{ $link->category->name ?? 'Tanpa Kategori' }}
                            </span>
                            <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">
                                <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" />
                                </svg>
                                {{ $link->domain }}
                            </span>
                        </div>

                        {{-- QR Code SVG Preview --}}
                        <a href="{{ route('links.show', $link) }}" class="mb-4 flex items-center justify-center rounded-xl border border-slate-100 bg-slate-50/70 p-4 transition group-hover:bg-indigo-50/30" title="Lihat detail QR Code">
                            <div class="qr-svg-container h-44 w-44 rounded-lg bg-white p-2.5 shadow-sm ring-1 ring-slate-200/70">
                                {!! \Linkxtr\QrCode\Facades\QrCode::format('svg')->size(180)->margin(1)->errorCorrection('M')->generate($link->original_url)->toHtml() !!}
                            </div>
                        </a>

                        {{-- Title & Description --}}
                        <h2 class="text-lg font-bold leading-snug text-slate-900">
                            <a href="{{ route('links.show', $link) }}" class="hover:text-indigo-600 transition">
                                {{ $link->title }}
                            </a>
                        </h2>

                        @if ($link->description)
                            <p class="mt-1.5 text-sm text-slate-600 line-clamp-2">
                                {{ $link->description }}
                            </p>
                        @endif

                        {{-- Clickable URL --}}
                        <div class="mt-3 flex items-center gap-2 rounded-lg bg-slate-50 px-3 py-2 text-xs">
                            <svg class="h-3.5 w-3.5 shrink-0 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                            </svg>
                            <a href="{{ $link->original_url }}" target="_blank" rel="noopener noreferrer" class="truncate font-medium text-indigo-600 hover:text-indigo-800 hover:underline">
                                {{ $link->original_url }}
                            </a>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4">
                        <a
                            href="{{ route('links.download', $link) }}"
                            class="flex-1 inline-flex items-center justify-center gap-1.5 rounded-xl bg-indigo-600 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-indigo-700"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>
                            <span>Download QR (.svg)</span>
                        </a>

                        <a
                            href="{{ route('links.edit', $link) }}"
                            class="inline-flex items-center justify-center gap-1 rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                            title="Edit Link"
                        >
                            <svg class="h-4 w-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                            </svg>
                            <span>Edit</span>
                        </a>

                        <form
                            action="{{ route('links.destroy', $link) }}"
                            method="POST"
                            data-delete-form
                            data-link-title="{{ $link->title }}"
                        >
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                data-delete-trigger
                                class="inline-flex items-center justify-center gap-1 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-100"
                                title="Hapus Link"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                                <span>Hapus</span>
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if ($links->hasPages())
            <div class="mt-8">
                {{ $links->links() }}
            </div>
        @endif
    @endif

    <div
        id="deleteLinkModal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4 opacity-0 backdrop-blur-sm transition-opacity duration-200 hidden"
        aria-hidden="true"
    >
        <div
            class="w-full max-w-md scale-95 rounded-2xl bg-white p-6 text-center opacity-0 shadow-2xl transition duration-200"
            role="alertdialog"
            aria-modal="true"
            aria-labelledby="deleteLinkModalTitle"
            aria-describedby="deleteLinkModalDescription"
            tabindex="-1"
        >
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-red-100 text-red-600">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                </svg>
            </div>
            <h2 id="deleteLinkModalTitle" class="mt-4 text-xl font-bold text-slate-900">Hapus Link QR?</h2>
            <p id="deleteLinkModalDescription" class="mt-2 text-sm leading-6 text-slate-600">
                Apakah Anda yakin ingin menghapus link <span id="deleteLinkModalName" class="font-semibold text-slate-800"></span>? Tindakan ini tidak dapat dibatalkan.
            </p>
            <div class="mt-6 flex gap-3">
                <button
                    id="cancelDeleteLink"
                    type="button"
                    class="flex-1 rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2"
                >
                    Batal
                </button>
                <button
                    id="confirmDeleteLink"
                    type="button"
                    class="flex-1 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                >
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const modal = document.getElementById('deleteLinkModal');
            const dialog = modal.querySelector('[role="alertdialog"]');
            const linkName = document.getElementById('deleteLinkModalName');
            const cancelButton = document.getElementById('cancelDeleteLink');
            const confirmButton = document.getElementById('confirmDeleteLink');
            const deleteForms = document.querySelectorAll('[data-delete-form]');
            let pendingForm = null;
            let confirmedForm = null;
            let closeTimeout = null;

            function openModal(form) {
                if (closeTimeout !== null) {
                    window.clearTimeout(closeTimeout);
                    closeTimeout = null;
                }

                pendingForm = form;
                linkName.textContent = form.dataset.linkTitle;
                modal.classList.remove('hidden');
                modal.setAttribute('aria-hidden', 'false');

                window.requestAnimationFrame(() => {
                    modal.classList.remove('opacity-0');
                    dialog.classList.remove('scale-95', 'opacity-0');
                    dialog.classList.add('scale-100', 'opacity-100');
                });

                cancelButton.focus();
            }

            function closeModal() {
                if (pendingForm === null) {
                    return;
                }

                const trigger = pendingForm.querySelector('[data-delete-trigger]');
                pendingForm = null;
                modal.setAttribute('aria-hidden', 'true');
                modal.classList.add('opacity-0');
                dialog.classList.remove('scale-100', 'opacity-100');
                dialog.classList.add('scale-95', 'opacity-0');
                closeTimeout = window.setTimeout(() => {
                    modal.classList.add('hidden');
                    closeTimeout = null;
                }, 200);

                trigger.focus();
            }

            deleteForms.forEach((form) => {
                form.addEventListener('submit', (event) => {
                    if (form === confirmedForm) {
                        confirmedForm = null;
                        return;
                    }

                    event.preventDefault();
                    openModal(form);
                });
            });

            cancelButton.addEventListener('click', closeModal);
            confirmButton.addEventListener('click', () => {
                if (pendingForm === null) {
                    return;
                }

                const form = pendingForm;
                closeModal();
                confirmedForm = form;
                form.requestSubmit();
            });

            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });
        })();
    </script>
@endpush
