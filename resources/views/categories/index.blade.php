@extends('layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                Manajemen Kategori
            </h1>
            <p class="mt-1 text-sm text-slate-600">
                Tambah, ubah, atau hapus kategori untuk mengelompokkan link QR Code Anda.
            </p>
        </div>
        <a href="{{ route('links.index') }}" class="inline-flex items-center gap-1.5 self-start rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            <span>Kembali ke Daftar Link</span>
        </a>
    </div>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
        {{-- Add Category Form --}}
        <div class="lg:col-span-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Tambah Kategori Baru</h2>
                <p class="mt-1 text-xs text-slate-500">Slug URL akan dibuat otomatis dari nama kategori.</p>

                <form action="{{ route('categories.store') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-semibold text-slate-700">
                            Nama Kategori <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            placeholder="Contoh: Teknologi & AI"
                            class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 {{ $errors->has('name') ? 'border-rose-400 bg-rose-50/40 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 bg-white focus:border-indigo-500 focus:ring-indigo-500/20' }}"
                        >
                        @error('name')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span>Simpan Kategori</span>
                    </button>
                </form>
            </div>
        </div>

        {{-- Categories List --}}
        <div class="lg:col-span-8">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 bg-slate-50/60 px-6 py-4 flex items-center justify-between">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-600">
                        Daftar Kategori ({{ $categories->count() }})
                    </h2>
                </div>

                @if ($categories->isEmpty())
                    <div class="p-10 text-center text-sm text-slate-500">
                        Belum ada kategori. Tambahkan kategori pertama melalui formulir di samping.
                    </div>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($categories as $category)
                            <li class="px-6 py-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-xs font-bold text-indigo-700">
                                        {{ $category->links_count }}
                                    </span>
                                    <div>
                                        <p class="text-sm font-bold text-slate-900">{{ $category->name }}</p>
                                        <p class="text-xs text-slate-500">
                                            Slug: <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-slate-600">{{ $category->slug }}</code>
                                            &bull; {{ $category->links_count }} link
                                        </p>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    {{-- Inline Edit Form --}}
                                    <form action="{{ route('categories.update', $category) }}" method="POST" class="flex items-center gap-1.5">
                                        @csrf
                                        @method('PUT')
                                        <input
                                            type="text"
                                            name="name"
                                            value="{{ $category->name }}"
                                            required
                                            aria-label="Ubah nama kategori {{ $category->name }}"
                                            class="w-36 sm:w-44 rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs text-slate-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                                        >
                                        <button
                                            type="submit"
                                            class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                                        >
                                            Ubah
                                        </button>
                                    </form>

                                    {{-- Delete Form --}}
                                    <form
                                        action="{{ route('categories.destroy', $category) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus kategori &quot;{{ addslashes($category->name) }}&quot;? Semua link di kategori ini ({{ $category->links_count }}) juga akan terhapus.')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
@endsection
