<?php

namespace App\Http\Controllers;

use App\Models\Merchandise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MerchandiseController extends Controller
{
    public function index()
    {
        $merchandises = Merchandise::latest()->paginate(9);
        return view('merchandises.index', compact('merchandises'));
    }

    public function create()
    {
        return view('merchandises.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'description' => 'nullable|string',
            'image_merch' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['name','price','description']);

        if ($request->hasFile('image_merch')) {
            $data['image_merch'] = $request->file('image_merch')->store('merchandises', 'public');
        }

        Merchandise::create($data);

        return redirect()->route('merchandises.index')->with('success','Merchandise berhasil ditambahkan!');
    }

    public function edit(Merchandise $merchandise)
    {
        return view('merchandises.edit', compact('merchandise'));
    }

    public function update(Request $request, Merchandise $merchandise)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'description' => 'nullable|string',
            'image_merch' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['name','price','description']);

        if ($request->hasFile('image_merch')) {
            if ($merchandise->image_merch && Storage::disk('public')->exists($merchandise->image_merch)) {
                Storage::disk('public')->delete($merchandise->image_merch);
            }
            $data['image_merch'] = $request->file('image_merch')->store('merchandises', 'public');
        }

        $merchandise->update($data);

        return redirect()->route('merchandises.index')->with('success','Merchandise berhasil diupdate!');
    }

    public function destroy(Merchandise $merchandise)
    {
        if ($merchandise->image_merch && Storage::disk('public')->exists($merchandise->image_merch)) {
            Storage::disk('public')->delete($merchandise->image_merch);
        }
        $merchandise->delete();

        return redirect()->route('merchandises.index')->with('success','Merchandise berhasil dihapus!');
    }
}
