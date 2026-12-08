<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Models\Merch;
use Illuminate\Http\Request;

class MerchController extends Controller
{
    use HandlesUploads;

    private const BASE_RULES = [
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|integer|min:1',
        'link' => 'required|url',
    ];

    public function merch()
    {
        $merchs = Merch::latest()->get();
        return view('pages.admin.merch', compact('merchs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(self::BASE_RULES);
        $imagePath = $this->storeValidatedFile(
            $request,
            'merch',
            disk: 'public',
            maxKb: 2048,
            mimes: 'jpg,jpeg,png',
            field: 'image'
        );

        Merch::create([
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => $data['price'],
            'image' => $imagePath,
            'link' => $data['link'],
        ]);

        return back()->with('success', 'Merch berhasil ditambahkan!');
    }

    public function destroy(int $id)
    {
        $merch = Merch::findOrFail($id);
        $this->deleteStoredFiles([$merch->image], 'public');
        $merch->delete();

        return back()->with('success', 'Merch berhasil dihapus!');
    }

    public function update(Request $request, int $id)
    {
        $merch = Merch::findOrFail($id);
        $data = $request->validate(self::BASE_RULES + [
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $merch->image = $this->storeValidatedFile(
                $request,
                'merch',
                disk: 'public',
                maxKb: 2048,
                mimes: 'jpg,jpeg,png',
                oldPath: $merch->image,
                field: 'image'
            );
        }

        $merch->update([
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => $data['price'],
            'link' => $data['link'],
        ]);

        return back()->with('success', 'Merch berhasil diperbarui!');
    }
}
