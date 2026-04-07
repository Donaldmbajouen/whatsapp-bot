<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\FaqMedia;
use App\Services\FaqService;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function __construct(private FaqService $faqService) {}

    public function index()
    {
        $faqs = Faq::with('media')->latest()->get();
        return view('faq.index', compact('faqs'));
    }

    public function create()
    {
        return view('faq.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'question' => 'required|string|max:500',
            'answer' => 'required|string',
            'active' => 'boolean',
        ]);

        $faq = Faq::create($data + ['active' => $request->boolean('active', true)]);
        $this->faqService->generateEmbedding($faq);

        return redirect()->route('faq.index')->with('success', 'FAQ ajoutée avec succès.');
    }

    public function edit(Faq $faq)
    {
        return view('faq.edit', compact('faq'));
    }

    public function update(Request $request, Faq $faq)
    {
        $data = $request->validate([
            'question' => 'required|string|max:500',
            'answer' => 'required|string',
            'active' => 'boolean',
        ]);

        $questionChanged = $faq->question !== $data['question'];
        $faq->update($data + ['active' => $request->boolean('active', true)]);

        if ($questionChanged) {
            $this->faqService->generateEmbedding($faq);
        }

        return redirect()->route('faq.index')->with('success', 'FAQ mise à jour.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();
        return redirect()->route('faq.index')->with('success', 'FAQ supprimée.');
    }

    // --- Gestion des médias ---

    public function storeMedia(Request $request, Faq $faq)
    {
        $data = $request->validate([
            'type'          => 'required|in:image,video,audio,location',
            'url'           => 'nullable|string|max:2048',
            'file'          => 'nullable|file|max:20480',
            'caption'       => 'nullable|string|max:255',
            'latitude'      => 'nullable|numeric',
            'longitude'     => 'nullable|numeric',
            'location_name' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('file')) {
            $data['path'] = $request->file('file')->store('faq-media', 'public');
            unset($data['url']); // priorité au fichier
        }

        // Vérifie qu'on a au moins une source
        if (empty($data['path']) && empty($data['url']) && $data['type'] !== 'location') {
            return back()->withErrors(['url' => 'Veuillez fournir un fichier ou une URL.'])->withInput();
        }

        if (empty($data['latitude']) && $data['type'] === 'location') {
            return back()->withErrors(['latitude' => 'Latitude et longitude requises pour une position.'])->withInput();
        }

        $faq->media()->create($data);

        return back()->with('success', 'Média ajouté.');
    }

    public function destroyMedia(FaqMedia $media)
    {
        if ($media->path) {
            \Storage::disk('public')->delete($media->path);
        }
        $media->delete();
        return back()->with('success', 'Média supprimé.');
    }
}
