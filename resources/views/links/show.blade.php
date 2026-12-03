@extends('layouts.app')

@section('title', $link->title . ' — Detail QR Code')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="mb-6">
            <a href="{{ route('links.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-indigo-600 transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali ke Daftar Link</span>
            </a>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-12">
                {{-- QR Code Panel --}}
                <div class="md:col-span-5 flex flex-col items-center justify-center border-b md:border-b-0 md:border-r border-slate-200 bg-slate-50/70 p-8">
                    <div class="qr-svg-container h-64 w-64 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
                        {!! \Linkxtr\QrCode\Facades\QrCode::format('svg')->size(260)->margin(1)->errorCorrection('M')->generate($link->original_url)->toHtml() !!}
                    </div>
                    <a
                        href="{{ route('links.download', $link) }}"
                        class="mt-6 w-full max-w-xs inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        <span>Download QR (.svg)</span>
                    </a>
                </div>

                {{-- Details Panel --}}
                <div class="md:col-span-7 flex flex-col justify-between p-6 sm:p-8">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                                {{ $link->category->name ?? 'Tanpa Kategori' }}
                            </span>
                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                {{ $link->domain }}
                            </span>
                        </div>

                        <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-slate-900">
                            {{ $link->title }}
                        </h1>

                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            {{ $link->description ?: 'Tidak ada deskripsi tambahan untuk tautan ini.' }}
                        </p>

                        <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <span class="block text-xs font-semibold uppercase tracking-wider text-slate-500">URL Tujuan</span>
                            <a href="{{ $link->original_url }}" target="_blank" rel="noopener noreferrer" class="mt-1 block break-all text-sm font-semibold text-indigo-600 hover:underline">
                                {{ $link->original_url }}
                            </a>
                        </div>

                        <dl class="mt-6 grid grid-cols-2 gap-4 border-t border-slate-100 pt-4 text-xs text-slate-500">
                            <div>
                                <dt class="font-medium text-slate-400">Dibuat pada</dt>
                                <dd class="mt-0.5 font-semibold text-slate-700">{{ $link->created_at?->format('d M Y, H:i') }}</dd>
                            </div>
                            <div>
                                <dt class="font-medium text-slate-400">Terakhir diperbarui</dt>
                                <dd class="mt-0.5 font-semibold text-slate-700">{{ $link->updated_at?->format('d M Y, H:i') }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-slate-100 pt-5">
                        <a
                            href="{{ $link->original_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800"
                        >
                            <span>Kunjungi Website</span>
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                            </svg>
                        </a>

                        <a
                            href="{{ route('links.edit', $link) }}"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                        >
                            Edit Link
                        </a>

                        <form
                            action="{{ route('links.destroy', $link) }}"
                            method="POST"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus link &quot;{{ addslashes($link->title) }}&quot;?')"
                            class="ml-auto"
                        >
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-sm font-semibold text-rose-700 transition hover:bg-rose-100"
                            >
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
