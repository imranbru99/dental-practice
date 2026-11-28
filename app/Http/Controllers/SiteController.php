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

        return back()->with('success', 'Thanks! Brightfen will follow up within one business day — sooner for dental emergencies.');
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
            'new-patient-exam' => [
                'title' => 'New Patient Exam',
                'summary' => 'Comprehensive exam with digital imaging and a written care plan.',
                'body' => 'Brightfen walks through findings chairside, stores images on your record, and quotes next steps before you leave.',
                'image' => 'https://images.unsplash.com/photo-1606811841689-23dfddce3e95?auto=format&fit=crop&w=1600&q=80',
            ],
            'hygiene-cleaning' => [
                'title' => 'Hygiene / Cleaning',
                'summary' => 'Preventive cleanings with recall reminders and soft-tissue checks.',
                'body' => 'Hygiene visits include polish, fluoride options when appropriate, and a booked recall so gum health stays on track.',
                'image' => 'https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?auto=format&fit=crop&w=1600&q=80',
            ],
            'fillings-crowns' => [
                'title' => 'Fillings & Crowns',
                'summary' => 'Tooth-colored restorations and crown work coordinated with the lab.',
                'body' => 'Restorative cases track shade, temp seats, and lab due dates so you are not guessing when the permanent arrives.',
                'image' => 'https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80',
            ],
            'teeth-whitening' => [
                'title' => 'Teeth Whitening',
                'summary' => 'In-office and take-home whitening guided by shade photos.',
                'body' => 'Whitening starts with a baseline shade and sensitivity plan so results look even — not blotchy.',
                'image' => 'https://images.unsplash.com/photo-1598256989800-fe5f95da9787?auto=format&fit=crop&w=1600&q=80',
            ],
            'emergency-dental' => [
                'title' => 'Emergency Dental Visit',
                'summary' => 'Same-day triage for pain, broken teeth, and lost temps when chairs allow.',
                'body' => 'Emergency slots prioritize pain control and a clear next-visit plan stored on your case record.',
                'image' => 'https://images.unsplash.com/photo-1609840114035-3c981b782dfe?auto=format&fit=crop&w=1600&q=80',
            ],
            'aligner-consult' => [
                'title' => 'Aligner Consult',
                'summary' => 'Smile assessment and clear-aligner candidacy with photo records.',
                'body' => 'Consults cover goals, timing, and whether aligners fit your bite — without pressure to start the same day.',
                'image' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
