<?php

namespace App\Http\Controllers;

use App\Models\Download;
use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\ArticleRead;
use App\Models\DownloadRead;
use App\Models\Testimonial;
use App\Models\News;
use App\Models\Faq;
use App\Models\User;
use App\Models\WhatsappLog;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function berandaMedicio()
    {
        $articles = Article::latest()->take(3)->get();
        $testimonials = Testimonial::latest()->take(20)->get();
        $faqs = Faq::inRandomOrder()->take(5)->get();
        $months = \App\Models\KelasMonth::where('status', 'published')
            ->orderBy('month_number')
            ->get(['month_number', 'title']);
        $mitraPuskesmas = \App\Models\Puskesmas::active()
            ->orderBy('name')
            ->pluck('name');

        $stats = [
            'users' => User::where('role', 'pasien')->count(),
            'articles' => Article::count(),
            'reminders' => WhatsappLog::count(),
            'testimonials' => Testimonial::count(),
        ];

        return view('pages.beranda-medicio', compact('articles', 'testimonials', 'faqs', 'stats', 'months', 'mitraPuskesmas'));
    }

    public function artikel()
    {
        return redirect()->route('artikel.non-kehamilan');
    }

    public function artikelDetail($slug)
    {
        // Tentukan article_type berdasarkan URL
        $currentRoute = request()->route()->getName();
        $articleType = $currentRoute === 'artikel.detail.kehamilan' ? 'kehamilan' : 'non-kehamilan';

        // Cari artikel berdasarkan slug dan article_type
        $article = Article::where('slug', $slug)
                         ->where('article_type', $articleType)
                         ->firstOrFail();

        // Hitung kunjungan publik per sesi agar refresh berulang tidak menggandakan views
        $viewedKey = 'viewed_article_' . $article->id;
        if (!session()->has($viewedKey)) {
            $article->increment('views');
            session()->put($viewedKey, true);
        }

        // Track article read untuk pasien yang login
        if (Auth::check() && Auth::user()->role === 'pasien') {
            $existingRead = ArticleRead::where('article_id', $article->id)
                                     ->where('user_id', Auth::id())
                                     ->first();
            
            if ($existingRead) {
                // Increment access count for existing reader
                $existingRead->increment('access_count');
            } else {
                // Create new record for first-time reader
                ArticleRead::create([
                    'article_id' => $article->id,
                    'user_id' => Auth::id(),
                    'access_count' => 1
                ]);
            }
        }

        // Ambil artikel terkait berdasarkan article_type yang sama
        $relatedArticles = Article::where('article_type', $article->article_type)
            ->where('id', '!=', $article->id)
            ->latest()
            ->take(10)
            ->get();

        // Ambil artikel sebelumnya dan selanjutnya untuk navigasi (dalam kategori yang sama)
        $previousArticle = Article::where('article_type', $article->article_type)
            ->where('id', '<', $article->id)
            ->orderBy('id', 'desc')
            ->first();
        $nextArticle = Article::where('article_type', $article->article_type)
            ->where('id', '>', $article->id)
            ->orderBy('id', 'asc')
            ->first();

        return view('pages.artikel-detail-medicio', compact('article', 'relatedArticles', 'previousArticle', 'nextArticle'));
    }

    public function trackDownload($id)
    {
        $download = Download::findOrFail($id);

        $download->increment('views');

        if (Auth::check() && Auth::user()->role === 'pasien') {
            $existingRead = DownloadRead::where('download_id', $download->id)
                                      ->where('user_id', Auth::id())
                                      ->first();

            if ($existingRead) {
                $existingRead->increment('access_count');
            } else {
                DownloadRead::create([
                    'download_id' => $download->id,
                    'user_id' => Auth::id(),
                    'access_count' => 1
                ]);
            }
        }

        $targetUrl = trim((string) $download->file_link);
        if (!preg_match('/^https?:\/\//i', $targetUrl)) {
            abort(404, 'Tautan unduhan tidak valid.');
        }

        return redirect()->away($targetUrl);
    }

    // Halaman Publik (Navy Klinis)
    public function artikelKehamilanMedicio(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $latestArticle = $search === ''
            ? Article::where('article_type', 'kehamilan')->latest()->first()
            : null;

        $otherArticles = Article::where('article_type', 'kehamilan')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->when($latestArticle, fn($q) => $q->where('id', '!=', $latestArticle->id))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('pages.artikel-kehamilan-medicio', compact('latestArticle', 'otherArticles'));
    }

    public function artikelNonKehamilanMedicio(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $latestArticle = $search === ''
            ? Article::where('article_type', 'non-kehamilan')->latest()->first()
            : null;

        $otherArticles = Article::where('article_type', 'non-kehamilan')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->when($latestArticle, fn($q) => $q->where('id', '!=', $latestArticle->id))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('pages.artikel-non-kehamilan-medicio', compact('latestArticle', 'otherArticles'));
    }

    public function tanyaJawabKehamilanMedicio(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $faqs = Faq::where('category', 'Hipertensi Kehamilan')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('question', 'like', "%{$search}%")
                        ->orWhere('answer', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('pages.tanya-jawab-kehamilan-medicio', compact('faqs'));
    }

    public function tanyaJawabNonKehamilanMedicio(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $faqs = Faq::where('category', 'Hipertensi Non-Kehamilan')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('question', 'like', "%{$search}%")
                        ->orWhere('answer', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('pages.tanya-jawab-non-kehamilan-medicio', compact('faqs'));
    }

    public function unduhanMedicio(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $downloads = Download::when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(9)
            ->withQueryString();

        return view('pages.unduhan-medicio', compact('downloads'));
    }

    public function timPengelolaMedicio()
    {
        return view('pages.tim-pengelola-medicio');
    }

    public function beritaMedicio(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $news = News::when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('source', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->paginate(9)
            ->withQueryString();

        return view('pages.berita-medicio', compact('news'));
    }

    public function petunjukMedicio()
    {
        return view('pages.petunjuk-medicio');
    }

    /**
     * Sitemap XML dinamis: otomatis mencakup seluruh halaman publik aktif & artikel terbit.
     */
    public function sitemap()
    {
        $staticUrls = [
            ['loc' => route('beranda'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('kelas.preview'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('artikel.non-kehamilan'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => route('artikel.kehamilan'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => route('tanya-jawab.non-kehamilan'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('tanya-jawab.kehamilan'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('unduhan'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('berita'), 'priority' => '0.8', 'changefreq' => 'daily'],
            ['loc' => route('petunjuk'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('tim-pengelola'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('privacy-policy'), 'priority' => '0.4', 'changefreq' => 'yearly'],
            ['loc' => route('terms'), 'priority' => '0.4', 'changefreq' => 'yearly'],
        ];

        $articles = Article::orderByDesc('updated_at')->get(['slug', 'article_type', 'updated_at']);

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($staticUrls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e($u['loc']) . "</loc>\n";
            $xml .= '    <changefreq>' . $u['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $u['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }
        foreach ($articles as $art) {
            $routeName = $art->article_type === 'kehamilan' ? 'artikel.detail.kehamilan' : 'artikel.detail.non-kehamilan';
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e(route($routeName, $art->slug)) . "</loc>\n";
            if ($art->updated_at) {
                $xml .= '    <lastmod>' . $art->updated_at->toAtomString() . "</lastmod>\n";
            }
            $xml .= "    <changefreq>monthly</changefreq>\n";
            $xml .= "    <priority>0.7</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= "</urlset>\n";

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
