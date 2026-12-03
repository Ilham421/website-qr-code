@extends('layouts.app')

@section('title', 'Tambah Link Baru')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <a href="{{ route('links.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-indigo-600 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    <span>Kembali ke Daftar Link</span>
                </a>
                <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">
                    Tambah Link &amp; Generate QR Code
                </h1>
                <p class="mt-1 text-sm text-slate-600">
                    Domain akan diekstrak secara otomatis dari URL tujuan dan QR Code SVG langsung dibuat.
                </p>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
            <form action="{{ route('links.store') }}" method="POST" class="space-y-5">
                @csrf

                {{-- Title --}}
                <div>
                    <label for="title" class="block text-sm font-semibold text-slate-700">
                        Judul Website <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title') }}"
                        required
                        placeholder="Contoh: Tokopedia Official Marketplace"
                        class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 {{ $errors->has('title') ? 'border-rose-400 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 bg-white focus:border-indigo-500 focus:ring-indigo-500/20' }}"
                    >
                    @error('title')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Original URL --}}
                <div>
                    <label for="original_url" class="block text-sm font-semibold text-slate-700">
                        URL Tujuan <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="url"
                        id="original_url"
                        name="original_url"
                        value="{{ old('original_url') }}"
                        required
                        placeholder="https://www.contohwebsite.com/halaman"
                        class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 {{ $errors->has('original_url') ? 'border-rose-400 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 bg-white focus:border-indigo-500 focus:ring-indigo-500/20' }}"
                    >
                    <p class="mt-1 text-xs text-slate-500">Pastikan URL diawali dengan <code class="rounded bg-slate-100 px-1 py-0.5 font-mono">http://</code> atau <code class="rounded bg-slate-100 px-1 py-0.5 font-mono">https://</code>.</p>
                    @error('original_url')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Category --}}
                <div>
                    <div class="flex items-center justify-between">
                        <label for="category_id" class="block text-sm font-semibold text-slate-700">
                            Kategori <span class="text-rose-500">*</span>
                        </label>
                        <a href="{{ route('categories.index') }}" class="text-xs font-medium text-indigo-600 hover:underline">
                            + Kelola Kategori
                        </a>
                    </div>
                    <select
                        id="category_id"
                        name="category_id"
                        required
                        class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 {{ $errors->has('category_id') ? 'border-rose-400 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 bg-white focus:border-indigo-500 focus:ring-indigo-500/20' }}"
                    >
                        <option value="" disabled @selected(!old('category_id'))>-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div>
                    <label for="description" class="block text-sm font-semibold text-slate-700">
                        Deskripsi Singkat <span class="text-xs font-normal text-slate-400">(Opsional)</span>
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        placeholder="Tambahkan catatan atau keterangan singkat mengenai link ini..."
                        class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 {{ $errors->has('description') ? 'border-rose-400 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 bg-white focus:border-indigo-500 focus:ring-indigo-500/20' }}"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit Buttons --}}
                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
                    <a href="{{ route('links.index') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-200 transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        <span>Simpan &amp; Buat QR Code</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
