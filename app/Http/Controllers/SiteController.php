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

        return back()->with('success', 'Thanks! Shellora will follow up within one business day.');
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
            'boutique-assortment' => [
                'title' => 'Boutique Assortment',
                'summary' => 'Mixed shell flavors with rotating Back Bay counter selections.',
                'body' => 'Shellora labels allergens and filling notes on every assortment box.',
                'image' => 'https://images.unsplash.com/photo-1558326567-98ae2405596b?auto=format&fit=crop&w=1600&q=80',
            ],
            'seasonal-box' => [
                'title' => 'Seasonal Flavor Box',
                'summary' => 'Limited seasonal fillings tied to a published calendar.',
                'body' => 'Seasonal boxes close when the filling run ends — no phantom flavors.',
                'image' => 'https://images.unsplash.com/photo-1569864355282-5f072bf6c2bf?auto=format&fit=crop&w=1600&q=80',
            ],
            'gift-tin' => [
                'title' => 'Gift Tin',
                'summary' => 'Ribboned tins for corporate and personal gifts.',
                'body' => 'Gift tins include flavor cards and a confirmed Newbury pickup or courier slot.',
                'image' => 'https://images.unsplash.com/photo-1481391319762-47dff72954d9?auto=format&fit=crop&w=1600&q=80',
            ],
            'wedding-favor' => [
                'title' => 'Wedding Favor Pack',
                'summary' => 'Favor packs with custom tags and count guarantees.',
                'body' => 'Favor jobs lock piece counts and packaging so ceremony day is not short.',
                'image' => 'https://images.unsplash.com/photo-1599599810769-bcde5a160d32?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-tray' => [
                'title' => 'Wholesale Cafe Tray',
                'summary' => 'Cafe wholesale trays with lot labels and shelf guidance.',
                'body' => 'Wholesale partners get reorder reminders tied to tray inventory.',
                'image' => 'https://images.unsplash.com/photo-1612203985729-70726954388c?auto=format&fit=crop&w=1600&q=80',
            ],
            'pickup-hold' => [
                'title' => 'Cambridge Pickup Hold',
                'summary' => 'Named holds for Cambridge and Brookline pre-orders.',
                'body' => 'Holds keep tins chilled until the listed contact arrives.',
                'image' => 'https://images.unsplash.com/photo-1582058091505-f87a2e55a40f?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
