<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Support\HtmlSanitizer;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index(Request $request)
    {
        $query = Faq::orderBy('created_at', 'desc');
        if ($request->filled('search')) {
            $s = trim((string) $request->search);
            $query->where(function ($q) use ($s) {
                $q->where('question', 'like', "%{$s}%")
                  ->orWhere('answer', 'like', "%{$s}%")
                  ->orWhere('category', 'like', "%{$s}%");
            });
        }
        $faqs = $query->paginate(10)->withQueryString();
        return view('admin.faqs.index', compact('faqs'));
    }

    public function create()
    {
        return view('admin.faqs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|string|max:255',
            'question' => 'required|string|max:255|unique:faqs,question',
            'answer' => 'required|string',
        ], [
            'question.unique' => 'Pertanyaan ini sudah ada. Silakan gunakan pertanyaan yang berbeda.'
        ]);

        $validated['question'] = strip_tags($validated['question']);
        $validated['answer'] = HtmlSanitizer::clean($validated['answer']);

        Faq::create($validated);
        return redirect()->route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'tanya-jawab.index')->with('success', 'Tanya Jawab berhasil ditambahkan.');
    }

    public function edit(Faq $faq)
    {
        return view('admin.faqs.edit', compact('faq'));
    }

    public function update(Request $request, Faq $faq)
    {
        $validated = $request->validate([
            'category' => 'required|string|max:255',
            'question' => 'required|string|max:255|unique:faqs,question,' . $faq->id,
            'answer' => 'required|string',
        ], [
            'question.unique' => 'Pertanyaan ini sudah ada. Silakan gunakan pertanyaan yang berbeda.'
        ]);

        $validated['question'] = strip_tags($validated['question']);
        $validated['answer'] = HtmlSanitizer::clean($validated['answer']);

        $faq->update($validated);
        return redirect()->route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'tanya-jawab.index')->with('success', 'Tanya Jawab berhasil diperbarui.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();
        return redirect()->route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'tanya-jawab.index')->with('success', 'Tanya Jawab berhasil dihapus.');
    }
}