<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Bloomnest will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'fertility-consult' => [
                'title' => 'Fertility Consult',
                'summary' => 'Intake consults with history review and a staged testing plan.',
                'body' => 'Bloomnest documents goals, prior treatments, and next diagnostics so patients leave with a calendar, not confusion.',
                'image' => 'https://images.unsplash.com/photo-1516589178581-6cd7833ae3b2?auto=format&fit=crop&w=1600&q=80',
            ],
            'diagnostic-panel' => [
                'title' => 'Diagnostic Panel',
                'summary' => 'Hormone and imaging panels coordinated with the care job.',
                'body' => 'Lab orders and results attach to the cycle so nothing is orphaned in a portal.',
                'image' => 'https://images.unsplash.com/photo-1576765608535-5f04d1e3d045?auto=format&fit=crop&w=1600&q=80',
            ],
            'cycle-monitoring' => [
                'title' => 'Cycle Monitoring',
                'summary' => 'Ultrasound and lab mornings with same-day guidance notes.',
                'body' => 'Monitoring slots include timing windows so patients know when to arrive and what comes next.',
                'image' => 'https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=1600&q=80',
            ],
            'iui-cycle' => [
                'title' => 'IUI Cycle',
                'summary' => 'Intrauterine insemination cycles with kit inventory and timing logs.',
                'body' => 'IUI cases track meds, monitoring, and procedure day on one ERP record.',
                'image' => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1600&q=80',
            ],
            'ivf-pathway-planning' => [
                'title' => 'IVF Pathway Planning',
                'summary' => 'IVF readiness planning with cost clarity and staging notes.',
                'body' => 'We map stimulation, retrieval, and transfer stages before you commit to a calendar.',
                'image' => 'https://images.unsplash.com/photo-1631217868264-e5b90bb7e629?auto=format&fit=crop&w=1600&q=80',
            ],
            'male-fertility-workup' => [
                'title' => 'Male Fertility Workup',
                'summary' => 'Semen analysis pathways with clear retest guidance.',
                'body' => 'Male workups stay linked to the couple case so plans stay coordinated.',
                'image' => 'https://images.unsplash.com/photo-1493894473891-10fc1e36dbf2?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
