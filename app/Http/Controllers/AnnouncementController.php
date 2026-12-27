<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function create(Request $request)
    {
        $data = $request->validate([
            'content' => 'required|string',
            'type' => 'required|in:wdc,ctf,sandbox',
        ]);

        Announcement::create($data);

        return redirect()->back()->with('success', 'Pengumuman berhasil dibuat!');
    }

    public function destroy($id)
    {
        $announcement = Announcement::findOrFail($id);
        $announcement->delete();

        return redirect()->back()->with('success', 'Pengumuman berhasil dihapus!');
    }
}
