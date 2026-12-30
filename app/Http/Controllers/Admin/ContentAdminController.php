<?php

namespace App\Http\Controllers\Admin;

use App\Models\Article;
use App\Models\Certificate;
use App\Models\Faq;
use App\Models\Instructor;
use App\Models\Testimonial;
use App\Services\CertificateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContentAdminController extends BaseAdminController
{
    public function certificates(): View
    {
        $certificates = Certificate::query()
            ->with('enrollment.registration.user')
            ->orderByDesc('issued_at')
            ->paginate(15);

        return $this->renderAdmin('certificates', 'Sertifikat Terbit', compact('certificates'));
    }

    public function revokeCertificate(
        Request $request,
        Certificate $certificate,
        CertificateService $certificates,
    ): RedirectResponse {
        $certificates->revoke($request->user(), $certificate);

        return back()->with('admin_flash', "Sertifikat {$certificate->certificate_number} berhasil dicabut.");
    }

    public function instructors(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $instructors = Instructor::query()
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('name', 'like', "%{$search}%")
                ->orWhere('expertise', 'like', "%{$search}%")
            ))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return $this->renderAdmin('instructors', 'Instruktur', compact('instructors', 'search'));
    }

    public function storeInstructor(Request $request): RedirectResponse
    {
        $data = $this->validateInstructor($request);
        $data['is_published'] = $request->boolean('is_published');
        Instructor::create($data);

        return back()->with('admin_flash', "Instruktur {$data['name']} ditambahkan.");
    }

    public function updateInstructor(Request $request, Instructor $instructor): RedirectResponse
    {
        $data = $this->validateInstructor($request);
        $data['is_published'] = $request->boolean('is_published');
        $instructor->update($data);

        return back()->with('admin_flash', "Profil {$instructor->name} diperbarui.");
    }

    public function destroyInstructor(Instructor $instructor): RedirectResponse
    {
        $instructor->delete();

        return back()->with('admin_flash', 'Instruktur dihapus.');
    }

    public function articles(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $articles = Article::query()
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('title', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%")
                ->orWhere('category', 'like', "%{$search}%")
            ))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return $this->renderAdmin('articles', 'Artikel', compact('articles', 'search'));
    }

    public function storeArticle(Request $request): RedirectResponse
    {
        $data = $this->validateArticle($request);
        Article::create($data);

        return back()->with('admin_flash', "Artikel {$data['title']} ditambahkan.");
    }

    public function updateArticle(Request $request, Article $article): RedirectResponse
    {
        $data = $this->validateArticle($request, $article);
        $article->update($data);

        return back()->with('admin_flash', "Artikel {$article->title} diperbarui.");
    }

    public function destroyArticle(Article $article): RedirectResponse
    {
        $article->delete();

        return back()->with('admin_flash', 'Artikel dihapus.');
    }

    public function testimonials(): View
    {
        $testimonials = Testimonial::query()->latest()->paginate(15);

        return $this->renderAdmin('testimonials', 'Testimoni', compact('testimonials'));
    }

    public function storeTestimonial(Request $request): RedirectResponse
    {
        $data = $this->validateTestimonial($request);
        $data['is_published'] = $request->boolean('is_published');
        Testimonial::create($data);

        return back()->with('admin_flash', "Testimoni dari {$data['name']} ditambahkan.");
    }

    public function updateTestimonial(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $this->validateTestimonial($request);
        $data['is_published'] = $request->boolean('is_published');
        $testimonial->update($data);

        return back()->with('admin_flash', "Testimoni dari {$testimonial->name} diperbarui.");
    }

    public function destroyTestimonial(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return back()->with('admin_flash', 'Testimoni dihapus.');
    }

    public function faqs(): View
    {
        $faqs = Faq::query()->orderBy('sort_order')->orderBy('id')->paginate(20);

        return $this->renderAdmin('faqs', 'Pertanyaan Umum (FAQ)', compact('faqs'));
    }

    public function storeFaq(Request $request): RedirectResponse
    {
        $data = $this->validateFaq($request);
        $data['is_published'] = $request->boolean('is_published');
        Faq::create($data);

        return back()->with('admin_flash', 'FAQ berhasil ditambahkan.');
    }

    public function updateFaq(Request $request, Faq $faq): RedirectResponse
    {
        $data = $this->validateFaq($request);
        $data['is_published'] = $request->boolean('is_published');
        $faq->update($data);

        return back()->with('admin_flash', 'FAQ berhasil diperbarui.');
    }

    public function destroyFaq(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return back()->with('admin_flash', 'FAQ dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateInstructor(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'photo' => ['nullable', 'string', 'max:500', 'regex:/^(https:\/\/|\/?assets\/)/i'],
            'bio' => ['required', 'string', 'max:5000'],
            'expertise' => ['nullable', 'string', 'max:2000'],
            'experience' => ['nullable', 'string', 'max:4000'],
            'certifications' => ['nullable', 'string', 'max:2000'],
            'training_history' => ['nullable', 'string', 'max:4000'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateArticle(Request $request, ?Article $article = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => [
                'required',
                'string',
                'max:140',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('articles', 'slug')->ignore($article?->id),
            ],
            'category' => ['required', 'string', 'max:80'],
            'published_at' => ['nullable', 'date'],
            'image' => ['nullable', 'string', 'max:500', 'regex:/^(https:\/\/|\/?assets\/)/i'],
            'excerpt' => ['nullable', 'string', 'max:1500'],
            'body' => ['required', 'string', 'max:100000'],
        ]);

        $data['published_at'] = $data['published_at'] ?: null;

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function validateTestimonial(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'organization' => ['nullable', 'string', 'max:180'],
            'quote' => ['required', 'string', 'max:2000'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateFaq(Request $request): array
    {
        return $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:5000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65000'],
        ]);
    }
}
