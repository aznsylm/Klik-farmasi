<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        $query = Testimonial::orderBy('created_at', 'desc');
        if ($request->filled('search')) {
            $s = trim((string) $request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('quote', 'like', "%{$s}%");
            });
        }
        $testimonials = $query->paginate(10)->withQueryString();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'quote' => 'required|string|max:500|unique:testimonials,quote',
            'name' => 'required|string|max:100',
        ], [
            'quote.unique' => 'Testimonial dengan kutipan yang sama sudah ada.'
        ]);

        $validated['quote'] = strip_tags($validated['quote']);
        $validated['name'] = strip_tags($validated['name']);

        Testimonial::create($validated);

        return redirect()->route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'testimoni.index')->with('success', 'Testimonial berhasil ditambahkan.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'quote' => 'required|string|max:500|unique:testimonials,quote,' . $testimonial->id,
            'name' => 'required|string|max:100',
        ], [
            'quote.unique' => 'Testimonial dengan kutipan yang sama sudah ada.'
        ]);

        $validated['quote'] = strip_tags($validated['quote']);
        $validated['name'] = strip_tags($validated['name']);

        $testimonial->update($validated);

        return redirect()->route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'testimoni.index')->with('success', 'Testimonial berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();

        return redirect()->route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'testimoni.index')->with('success', 'Testimonial berhasil dihapus.');
    }
}