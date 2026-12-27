<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Download;
use Illuminate\Http\Request;

class DownloadController extends Controller
{
    public function index(Request $request)
    {
        $isSuperAdmin = auth()->user()->hasCrossPuskesmasAccess();
        $puskesmas = auth()->user()->puskesmas;

        $query = Download::withCount(['reads as views' => function ($query) use ($isSuperAdmin, $puskesmas) {
                $query->whereHas('user', function ($q) use ($isSuperAdmin, $puskesmas) {
                    $q->where('role', 'pasien');
                    if (!$isSuperAdmin) {
                        $q->where('puskesmas', $puskesmas);
                    }
                });
            }]);

        if ($request->filled('search')) {
            $s = trim((string) $request->search);
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%");
            });
        }

        $downloads = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.downloads.index', compact('downloads'));
    }

    public function create()
    {
        return view('admin.downloads.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255|unique:downloads,title',
            'description' => 'required|string',
            'file_link' => 'required|url',
            'image' => 'nullable|image|mimes:webp|max:2048',
        ], [
            'title.unique' => 'Judul unduhan sudah ada. Silakan gunakan judul yang berbeda.',
            'image.mimes' => 'Format gambar harus webp.'
        ]);
    
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('downloads', 'public');
        }
    
        Download::create($data);
    
        return redirect()->route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'unduhan.index')->with('success', 'Unduhan berhasil ditambahkan. Silahkan Reload Halaman ini untuk menambahkan kembali !!!');
    }

    public function edit(Download $download)
    {
        return view('admin.downloads.edit', compact('download'));
    }

    public function update(Request $request, Download $download)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255|unique:downloads,title,' . $download->id,
            'description' => 'required|string',
            'file_link' => 'required|url',
            'image' => 'nullable|image|mimes:webp|max:2048',
        ], [
            'title.unique' => 'Judul unduhan sudah ada. Silakan gunakan judul yang berbeda.',
            'image.mimes' => 'Format gambar harus webp.'
        ]);
    
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('downloads', 'public');
        }
    
        $download->update($data);
    
        return redirect()->route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'unduhan.index')->with('success', 'Unduhan berhasil diperbarui.');
    }

    public function destroy(Download $download)
    {
        if ($download->image) {
            \Storage::delete('public/' . $download->image); // Hapus gambar dari storage
        }

        $download->delete();

        return redirect()->route((auth()->user()->isSuperAdmin() ? 'superadmin.' : 'admin.') . 'unduhan.index')->with('success', 'Unduhan berhasil dihapus.');
    }
}