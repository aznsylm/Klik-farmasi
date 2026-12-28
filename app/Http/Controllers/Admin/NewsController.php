<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::orderByDesc('published_at')->orderByDesc('created_at');
        if ($request->filled('search')) {
            $s = trim((string) $request->search);
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('source', 'like', "%{$s}%");
            });
        }
        $news = $query->paginate(10)->withQueryString();
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $request->merge(['link' => $this->cleanTrackingParams((string) $request->input('link', ''))]);

        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:news,title',
            'source' => 'nullable|string|max:255',
            'link' => ['required', 'url', 'max:2000', 'regex:/^https?:\/\//i'],
            'thumbnail_url' => ['nullable', 'url', 'max:1000', 'regex:/^https?:\/\//i'],
            'thumbnail_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'excerpt' => 'nullable|string|max:500',
            'published_at' => 'required|date',
        ], [
            'title.unique' => 'Judul berita sudah ada. Silakan gunakan judul yang berbeda.',
            'link.regex' => 'Link berita harus diawali http:// atau https://.',
            'thumbnail_url.regex' => 'URL thumbnail harus diawali http:// atau https://.',
            'thumbnail_file.image' => 'File thumbnail harus berupa gambar (JPG, PNG, atau WEBP).',
            'thumbnail_file.max' => 'Ukuran file thumbnail maksimal 3 MB.',
        ]);

        unset($validated['thumbnail_file']);
        if ($request->hasFile('thumbnail_file')) {
            $validated['thumbnail_url'] = $request->file('thumbnail_file')->store('news', 'public');
        }

        News::create($validated);
        return redirect()->route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'berita.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        $request->merge(['link' => $this->cleanTrackingParams((string) $request->input('link', ''))]);

        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:news,title,' . $news->id,
            'source' => 'nullable|string|max:255',
            'link' => ['required', 'url', 'max:2000', 'regex:/^https?:\/\//i'],
            'thumbnail_url' => ['nullable', 'url', 'max:1000', 'regex:/^https?:\/\//i'],
            'thumbnail_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'excerpt' => 'nullable|string|max:500',
            'published_at' => 'required|date',
        ], [
            'title.unique' => 'Judul berita sudah ada. Silakan gunakan judul yang berbeda.',
            'link.regex' => 'Link berita harus diawali http:// atau https://.',
            'thumbnail_url.regex' => 'URL thumbnail harus diawali http:// atau https://.',
            'thumbnail_file.image' => 'File thumbnail harus berupa gambar (JPG, PNG, atau WEBP).',
            'thumbnail_file.max' => 'Ukuran file thumbnail maksimal 3 MB.',
        ]);

        unset($validated['thumbnail_file']);

        if ($request->hasFile('thumbnail_file')) {
            if ($news->hasLocalThumbnail()) {
                Storage::disk('public')->delete($news->thumbnail_url);
            }
            $validated['thumbnail_url'] = $request->file('thumbnail_file')->store('news', 'public');
        } elseif (empty($validated['thumbnail_url']) && $news->hasLocalThumbnail() && !$request->boolean('remove_thumbnail')) {
            // Pertahankan file lokal yang sudah diunggah jika admin tidak mengubah thumbnail
            $validated['thumbnail_url'] = $news->thumbnail_url;
        } elseif ($request->boolean('remove_thumbnail')) {
            if ($news->hasLocalThumbnail()) {
                Storage::disk('public')->delete($news->thumbnail_url);
            }
            $validated['thumbnail_url'] = null;
        }

        $news->update($validated);
        return redirect()->route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news)
    {
        if ($news->hasLocalThumbnail()) {
            Storage::disk('public')->delete($news->thumbnail_url);
        }
        $news->delete();
        return redirect()->route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'berita.index')->with('success', 'Berita berhasil dihapus.');
    }

    /**
     * Ambil metadata Open Graph / JSON-LD (judul, sumber, thumbnail, ringkasan) dari URL berita publik.
     * Dilengkapi proteksi anti-SSRF agar hanya bisa mengakses host publik.
     */
    public function fetchMetadata(Request $request)
    {
        $request->validate([
            'url' => ['required', 'url', 'max:1000', 'regex:/^https?:\/\//i'],
        ]);

        $url = trim((string) $request->input('url'));
        $host = parse_url($url, PHP_URL_HOST);

        if (!$host || in_array(strtolower($host), ['localhost', '127.0.0.1', '::1'], true)) {
            return response()->json(['success' => false, 'message' => 'URL tidak valid atau tidak diizinkan.'], 422);
        }

        $ip = gethostbyname($host);
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            return response()->json(['success' => false, 'message' => 'Alamat tujuan tidak diizinkan.'], 422);
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
                    'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                    'Accept-Language' => 'id-ID,id;q=0.9,en-US;q=0.8,en;q=0.7',
                ])
                ->get($url);

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sumber tidak dapat diakses otomatis (HTTP ' . $response->status() . '). Silakan isi judul & unggah thumbnail manual.',
                ], 422);
            }

            $html = substr((string) $response->body(), 0, 350000);
            $meta = $this->parseOpenGraph($html, $url, $host);

            return response()->json([
                'success' => true,
                'data' => $meta,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil info dari link sumber (timeout/blokir firewall). Silakan isi judul & unggah thumbnail manual.',
            ], 422);
        }
    }

    private function parseOpenGraph(string $html, string $url, string $host): array
    {
        $extractMeta = function (array $keys) use ($html): ?string {
            foreach ($keys as $key) {
                $quoted = preg_quote($key, '/');
                if (preg_match('/<meta[^>]+(?:property|name)=["\']' . $quoted . '["\'][^>]+content=["\']([^"\']+)["\']/i', $html, $m)) {
                    return html_entity_decode(trim($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                }
                if (preg_match('/<meta[^>]+content=["\']([^"\']+)["\'][^>]+(?:property|name)=["\']' . $quoted . '["\']/i', $html, $m)) {
                    return html_entity_decode(trim($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                }
            }
            return null;
        };

        $title = $extractMeta(['og:title', 'twitter:title']);
        if (!$title && preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $m)) {
            $title = html_entity_decode(trim(preg_replace('/\s+/', ' ', $m[1])), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        $source = $extractMeta(['og:site_name']) ?: preg_replace('/^www\./i', '', $host);
        $excerpt = $extractMeta(['og:description', 'description', 'twitter:description']);
        $image = $extractMeta(['og:image', 'og:image:secure_url', 'twitter:image', 'twitter:image:src']);

        // Cadangan 1: <link rel="image_src" href="...">
        if (!$image && preg_match('/<link[^>]+rel=["\']image_src["\'][^>]+href=["\']([^"\']+)["\']/i', $html, $m)) {
            $image = trim($m[1]);
        }

        // Cadangan 2: JSON-LD "image"
        if (!$image && preg_match('/"image"\s*:\s*(?:\[\s*)?"(https?:\/\/[^"]+)"/i', $html, $m)) {
            $image = stripslashes(trim($m[1]));
        }

        if ($image && str_starts_with($image, '//')) {
            $image = 'https:' . $image;
        } elseif ($image && str_starts_with($image, '/')) {
            $scheme = parse_url($url, PHP_URL_SCHEME) ?: 'https';
            $image = $scheme . '://' . $host . $image;
        }
        if ($image && !preg_match('/^https?:\/\//i', $image)) {
            $image = null;
        }

        return [
            'title' => $title ? mb_substr($title, 0, 255) : null,
            'source' => $source ? mb_substr($source, 0, 120) : null,
            'excerpt' => $excerpt ? mb_substr($excerpt, 0, 320) : null,
            'thumbnail_url' => $image,
        ];
    }

    /**
     * Hapus parameter pelacak panjang (_gl, utm_*, fbclid, gclid) agar URL berita lebih bersih.
     */
    private function cleanTrackingParams(string $url): string
    {
        $url = trim($url);
        $parts = parse_url($url);
        if (!$parts || empty($parts['query'])) {
            return $url;
        }

        parse_str($parts['query'], $params);
        foreach (array_keys($params) as $key) {
            $lower = strtolower((string) $key);
            if (
                str_starts_with($lower, 'utm_') ||
                str_starts_with($lower, '_gl') ||
                str_starts_with($lower, '_ga') ||
                in_array($lower, ['fbclid', 'gclid', 'igshid', 'mc_cid', 'mc_eid'], true)
            ) {
                unset($params[$key]);
            }
        }

        $clean = ($parts['scheme'] ?? 'https') . '://' . ($parts['host'] ?? '');
        if (!empty($parts['port'])) {
            $clean .= ':' . $parts['port'];
        }
        $clean .= $parts['path'] ?? '';
        if (!empty($params)) {
            $clean .= '?' . http_build_query($params);
        }
        if (!empty($parts['fragment'])) {
            $clean .= '#' . $parts['fragment'];
        }

        return $clean;
    }
}
