<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Link;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Linkxtr\QrCode\Facades\QrCode;
use Throwable;

class LinkController extends Controller
{
    /**
     * Display a listing of the authenticated user's links with multi-parameter filtering.
     */
    public function index(Request $request): View
    {
        $userId = Auth::id();
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category_id');
        $domain = trim((string) $request->query('domain', ''));

        $links = Link::query()
            ->where('user_id', $userId)
            ->with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('original_url', 'like', "%{$search}%");
                });
            })
            ->when($categoryId !== null && $categoryId !== '', function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($domain !== '', function ($query) use ($domain) {
                $query->where('domain', $domain);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->get();
        $domains = Link::query()
            ->where('user_id', $userId)
            ->select('domain')
            ->distinct()
            ->orderBy('domain')
            ->pluck('domain');

        $stats = [
            'total_links' => Link::where('user_id', $userId)->count(),
            'total_categories' => $categories->count(),
            'total_domains' => $domains->count(),
        ];

        return view('links.index', compact('links', 'categories', 'domains', 'stats', 'search', 'categoryId', 'domain'));
    }

    /**
     * Show the form for creating a new link.
     */
    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('links.create', compact('categories'));
    }

    /**
     * Store a newly created link in storage for the authenticated user.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateLink($request);
        $domain = $this->extractDomain($validated['original_url']);

        if ($domain === '') {
            return back()
                ->withInput()
                ->with('error', 'Domain tidak dapat diekstrak dari URL yang dimasukkan.');
        }

        try {
            Link::create([
                'user_id' => Auth::id(),
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'original_url' => $validated['original_url'],
                'domain' => $domain,
                'description' => $validated['description'] ?? null,
            ]);

            return redirect()
                ->route('links.index')
                ->with('success', 'Link berhasil ditambahkan dan QR Code SVG telah dibuat!');
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan link. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified link detail and large QR code.
     */
    public function show(Link $link): View
    {
        $this->authorizeOwnership($link);
        $link->load('category');

        return view('links.show', compact('link'));
    }

    /**
     * Show the form for editing the specified link.
     */
    public function edit(Link $link): View
    {
        $this->authorizeOwnership($link);
        $categories = Category::query()->orderBy('name')->get();

        return view('links.edit', compact('link', 'categories'));
    }

    /**
     * Update the specified link in storage.
     */
    public function update(Request $request, Link $link): RedirectResponse
    {
        $this->authorizeOwnership($link);

        $validated = $this->validateLink($request);
        $domain = $this->extractDomain($validated['original_url']);

        if ($domain === '') {
            return back()
                ->withInput()
                ->with('error', 'Domain tidak dapat diekstrak dari URL yang dimasukkan.');
        }

        try {
            $link->update([
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'original_url' => $validated['original_url'],
                'domain' => $domain,
                'description' => $validated['description'] ?? null,
            ]);

            return redirect()
                ->route('links.index')
                ->with('success', 'Link berhasil diperbarui dan QR Code telah disesuaikan!');
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui link. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified link from storage.
     */
    public function destroy(Link $link): RedirectResponse
    {
        $this->authorizeOwnership($link);

        try {
            $title = $link->title;
            $link->delete();

            return redirect()
                ->route('links.index')
                ->with('success', "Link \"{$title}\" berhasil dihapus.");
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', 'Gagal menghapus link. Silakan coba lagi.');
        }
    }

    /**
     * Download the QR Code for the specified link as an SVG file.
     */
    public function download(Link $link): Response
    {
        $this->authorizeOwnership($link);

        $svgContent = (string) QrCode::format('svg')
            ->size(400)
            ->margin(2)
            ->errorCorrection('M')
            ->generate($link->original_url);

        $slug = Str::slug($link->title);
        $filename = ($slug !== '' ? $slug : 'qr-code-' . $link->id) . '.svg';

        return response($svgContent, 200, [
            'Content-Type' => 'image/svg+xml; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    /**
     * Ensure the authenticated user owns the given link.
     */
    private function authorizeOwnership(Link $link): void
    {
        if ((int) $link->user_id !== (int) Auth::id()) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses link ini.');
        }
    }

    /**
     * Validate link request input with localized messages.
     *
     * @return array{title: string, original_url: string, category_id: int|string, description: string|null}
     */
    private function validateLink(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'original_url' => ['required', 'url', 'max:2048'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'title.required' => 'Judul website wajib diisi.',
            'title.max' => 'Judul website maksimal 255 karakter.',
            'original_url.required' => 'URL tujuan wajib diisi.',
            'original_url.url' => 'Format URL tidak valid. Pastikan diawali http:// atau https://.',
            'category_id.required' => 'Silakan pilih kategori terlebih dahulu.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'description.max' => 'Deskripsi maksimal 1000 karakter.',
        ]);
    }

    /**
     * Extract and normalize the domain name from a URL (strips leading "www.").
     */
    private function extractDomain(string $url): string
    {
        $host = parse_url($url, PHP_URL_HOST);

        if (! is_string($host) || $host === '') {
            return '';
        }

        return strtolower((string) preg_replace('/^www\./i', '', $host));
    }
}
