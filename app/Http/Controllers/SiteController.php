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

        return back()->with('success', 'Thanks! Pulsehaven will follow up within one business day.');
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
            'new-patient-consult' => [
                'title' => 'New Patient Consult',
                'summary' => 'Intake consults with risk review and a clear testing plan.',
                'body' => 'Pulsehaven documents history, meds, and next diagnostics so patients leave knowing what happens next.',
                'image' => 'https://images.unsplash.com/photo-1628348068343-c6a848dcebbc?auto=format&fit=crop&w=1600&q=80',
            ],
            'echocardiogram' => [
                'title' => 'Echocardiogram',
                'summary' => 'Transthoracic echo with structured reads tied to the care job.',
                'body' => 'Echo slots include tech notes and clinician reads so results do not float in a disconnected inbox.',
                'image' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80',
            ],
            'stress-test' => [
                'title' => 'Stress Test',
                'summary' => 'Exercise or pharmacologic stress testing with prep coaching.',
                'body' => 'We confirm med holds, arrival timing, and recovery guidance on the appointment record.',
                'image' => 'https://images.unsplash.com/photo-1505751172876-fa1943b75258?auto=format&fit=crop&w=1600&q=80',
            ],
            'holter-monitor' => [
                'title' => 'Holter Monitor',
                'summary' => 'Ambulatory rhythm monitoring with device checkout and return windows.',
                'body' => 'Holter kits are inventory-tracked so devices return on time for the next patient.',
                'image' => 'https://images.unsplash.com/photo-1530026405186-ed1f139313f8?auto=format&fit=crop&w=1600&q=80',
            ],
            'device-clinic' => [
                'title' => 'Device Clinic',
                'summary' => 'Pacemaker and ICD interrogations with scheduled follow-ups.',
                'body' => 'Device clinics log battery status and next check dates on the same ERP case.',
                'image' => 'https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1600&q=80',
            ],
            'lipid-pathway' => [
                'title' => 'Lipid Pathway',
                'summary' => 'Cholesterol management visits with lab timing and lifestyle notes.',
                'body' => 'Lipid pathways keep targets and recheck dates visible for patients and staff.',
                'image' => 'https://images.unsplash.com/photo-1579684453423-f84349ef60b0?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
