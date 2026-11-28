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

        return back()->with('success', 'Thanks! Pulsehaven will follow up shortly — for emergencies call 911.');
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
            'illness-visit' => [
                'title' => 'Illness Visit',
                'summary' => 'Colds, flu-like illness, UTI symptoms, and more.',
                'body' => 'Pulsehaven documents vitals and differentials so discharge instructions match the visit.',
                'image' => 'https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?auto=format&fit=crop&w=1600&q=80',
            ],
            'minor-injury' => [
                'title' => 'Minor Injury',
                'summary' => 'Sprains, cuts, and simple musculoskeletal complaints.',
                'body' => 'Wound and splint supplies are tracked against the encounter.',
                'image' => 'https://images.unsplash.com/photo-1581595220892-b24562b1b6b0?auto=format&fit=crop&w=1600&q=80',
            ],
            'occupational-visit' => [
                'title' => 'Occupational Visit',
                'summary' => 'Work-related basic visits and documentation.',
                'body' => 'Employer notes and invoices stay linked to the encounter file.',
                'image' => 'https://images.unsplash.com/photo-1584820927498-cfe5211fd8bf?auto=format&fit=crop&w=1600&q=80',
            ],
            'rapid-testing' => [
                'title' => 'Rapid Testing',
                'summary' => 'On-site rapid tests with result documentation.',
                'body' => 'Results attach to the chart before you leave when available.',
                'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80',
            ],
            'simple-procedure' => [
                'title' => 'Simple Procedure',
                'summary' => 'Sutures, I&D, and other clinic-appropriate procedures.',
                'body' => 'Consent, procedure note, and aftercare print from one record.',
                'image' => 'https://images.unsplash.com/photo-1666214280557-f1b5022eb634?auto=format&fit=crop&w=1600&q=80',
            ],
            'aftercare-follow-up' => [
                'title' => 'Aftercare Follow-up',
                'summary' => 'Wound checks and symptom rechecks.',
                'body' => 'Follow-ups inherit the prior plan so rechecks are fast.',
                'image' => 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
