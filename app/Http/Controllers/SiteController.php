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

        return back()->with('success', 'Thanks! Sleightgrove will follow up within one business day.');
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
            'close-up-walkaround' => [
                'title' => 'Close-Up Walkaround',
                'summary' => 'Tableside magic for cocktails and networking hours.',
                'body' => 'Sleightgrove times sets against guest flow so hosts keep conversation moving.',
                'image' => 'https://images.unsplash.com/photo-1478146896981-b80fe463b330?auto=format&fit=crop&w=1600&q=80',
            ],
            'parlor-show' => [
                'title' => 'Parlor Show',
                'summary' => 'Seated shows for 30–80 guests with a clear arc.',
                'body' => 'Parlor kits include table, sound note, and runtime map.',
                'image' => 'https://images.unsplash.com/photo-1507676184812-d8277238a8f4?auto=format&fit=crop&w=1600&q=80',
            ],
            'stage-illusion' => [
                'title' => 'Stage Illusion',
                'summary' => 'Larger stage pieces for galas and theaters.',
                'body' => 'Stage jobs include load-in windows and wing space notes.',
                'image' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=1600&q=80',
            ],
            'kids-magic' => [
                'title' => 'Kids Magic',
                'summary' => 'Birthday and school shows with participation bits.',
                'body' => 'Kids menus keep language age-banded and runtime tight.',
                'image' => 'https://images.unsplash.com/photo-1514320291840-b9a56d3a4c3a?auto=format&fit=crop&w=1600&q=80',
            ],
            'corporate-mentalism' => [
                'title' => 'Corporate Mentalism',
                'summary' => 'Brand-safe mind-reading bits for dinners and kickoffs.',
                'body' => 'Corporate briefs capture talking points without revealing methods.',
                'image' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1600&q=80',
            ],
            'virtual-show' => [
                'title' => 'Virtual Show',
                'summary' => 'Camera-ready sets for remote all-hands and clients.',
                'body' => 'Virtual jobs include tech check and backup stream notes.',
                'image' => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
