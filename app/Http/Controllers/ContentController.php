<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Faq;
use App\Models\Instructor;
use App\Services\ReliabilityCatalog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function inHouse(): View
    {
        return view('pages.in-house', [
            'pageTitle' => 'Pelatihan In-House',
        ]);
    }

    public function instructors(Request $request): View
    {
        $selectedId = $request->integer('id');

        $instructors = Instructor::query()
            ->published()
            ->when($selectedId > 0, fn ($q) => $q->whereKey($selectedId))
            ->orderBy('name')
            ->get();

        return view('pages.instructors', [
            'pageTitle' => 'Instruktur Praktisi',
            'instructors' => $instructors,
            'selectedId' => $selectedId,
        ]);
    }

    public function insights(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedCategory = trim((string) $request->query('category', ''));

        $allPublished = Article::query()->published()->latest('published_at')->get();
        $categories = $allPublished->pluck('category')->unique()->values();

        $articles = $allPublished->filter(function (Article $article) use ($search, $selectedCategory) {
            $matchesSearch = $search === ''
                || mb_stripos($article->title.' '.$article->excerpt, $search) !== false;
            $matchesCategory = $selectedCategory === '' || $article->category === $selectedCategory;

            return $matchesSearch && $matchesCategory;
        });

        $proposedTopics = [
            ['category' => 'Reliability', 'title' => 'Apa itu Reliability Centered Maintenance?'],
            ['category' => 'Diagnostics', 'title' => 'Kapan Vibration Analysis dilakukan?'],
            ['category' => 'Diagnostics', 'title' => 'Analisis pelumas dan kondisi mesin'],
        ];

        return view('pages.insights', [
            'pageTitle' => 'Artikel Industri',
            'articles' => $articles,
            'categories' => $categories,
            'search' => $search,
            'selectedCategory' => $selectedCategory,
            'proposedTopics' => $proposedTopics,
        ]);
    }

    public function article(Article $article): View
    {
        abort_unless($article->published_at !== null && $article->published_at->lte(now()), 404);

        $related = Article::query()
            ->published()
            ->where('category', $article->category)
            ->whereKeyNot($article->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('pages.article', [
            'pageTitle' => $article->title,
            'article' => $article,
            'related' => $related,
        ]);
    }

    public function about(): View
    {
        $faqs = Faq::query()->published()->get();

        if ($faqs->isEmpty()) {
            $faqs = collect([
                (object) [
                    'question' => 'Apa perbedaan daftar minat dan pendaftaran?',
                    'answer' => 'Daftar minat adalah permintaan untuk dihubungi. Pendaftaran kelas dilakukan pada batch resmi dan masih memerlukan verifikasi admin.',
                ],
                (object) [
                    'question' => 'Kapan materi dapat diakses?',
                    'answer' => 'Materi yang diterbitkan instruktur dapat diakses melalui Pusat Belajar setelah pendaftaran disetujui.',
                ],
                (object) [
                    'question' => 'Apakah membuka materi langsung menyelesaikan pelatihan?',
                    'answer' => 'Tidak. Materi ditandai selesai secara sadar oleh peserta. Tugas, kehadiran, evaluasi, dan persetujuan sertifikat diperiksa terpisah.',
                ],
            ]);
        }

        return view('pages.about', [
            'pageTitle' => 'Tentang MIGAS Training',
            'faqs' => $faqs,
        ]);
    }

    public function privacy(): View
    {
        return view('pages.privacy', [
            'pageTitle' => 'Kebijakan Privasi & Data Peserta',
        ]);
    }

    public function services(Request $request, ReliabilityCatalog $catalog): View
    {
        $categoryKey = (string) $request->query('category', 'services');
        $categories = $catalog->categories();
        $category = $categories[$categoryKey] ?? null;

        if (! $category) {
            abort(404);
        }

        return view('pages.services', [
            'pageTitle' => $category['title'],
            'reliabilityCategory' => $categoryKey,
            'category' => $category,
            'categories' => $categories,
            'items' => $catalog->items(),
            'catalog' => $catalog,
        ]);
    }

    public function serviceDetail(string $slug, ReliabilityCatalog $catalog): View
    {
        $service = $catalog->find($slug);
        abort_if(! $service, 404);

        $categoryKey = $service['category'];
        $category = $catalog->categories()[$categoryKey];
        $related = collect($catalog->items())
            ->filter(fn ($item) => $item['category'] === $categoryKey && $item['slug'] !== $slug)
            ->take(3);

        return view('pages.service-detail', [
            'pageTitle' => $service['title'],
            'reliabilityCategory' => $categoryKey,
            'category' => $category,
            'service' => $service,
            'related' => $related,
            'catalog' => $catalog,
        ]);
    }
}
