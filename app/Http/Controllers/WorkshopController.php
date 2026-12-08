<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Models\Workshop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkshopController extends Controller
{
    use HandlesUploads;

    private const PERSONAL_RULES = [
        'institution' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'gender' => 'required|in:pria,perempuan',
        'birth_date' => 'required|date|before:today',
    ];

    public function store(Request $request)
    {
        $now = now();
        $workshopStart = config('events.workshop.start');
        $workshopEnd = config('events.workshop.end');

        if ($now->lt($workshopStart)) {
            return back()->withErrors(['error' => 'Pendaftaran workshop belum dibuka.']);
        }

        if ($now->gt($workshopEnd)) {
            return back()->withErrors(['error' => 'Pendaftaran workshop sudah ditutup.']);
        }

        if (Workshop::where('user_id', Auth::id())->exists()) {
            return back()->withErrors(['error' => 'Anda sudah terdaftar pada workshop.']);
        }

        $data = $request->validate(self::PERSONAL_RULES);

        Workshop::create([
            'user_id' => Auth::id(),
            'institution' => $data['institution'],
            'phone' => $data['phone'],
            'gender' => $data['gender'],
            'birth_date' => $data['birth_date'],
        ]);

        return back()->with('success', 'Pendaftaran workshop berhasil!');
    }

    public function updatePersonal(Request $request)
    {
        $data = $request->validate(self::PERSONAL_RULES);

        if (now()->gt(config('events.workshop.end'))) {
            return back()->withErrors(['error' => 'Pendaftaran workshop sudah ditutup.']);
        }

        $registeredWorkshop = Workshop::where('user_id', Auth::id())->first();

        if (!$registeredWorkshop) {
            return back()->withErrors(['error' => 'Data workshop tidak ditemukan.']);
        }

        $registeredWorkshop->update($data);

        return back()->with('success', 'Informasi pribadi berhasil diperbarui.');
    }

    protected function upload(Request $request, string $category, string $msg)
    {
        if (now()->gt(config('events.workshop.end'))) {
            return back()->withErrors(['error' => 'Pendaftaran workshop sudah ditutup.']);
        }

        $workshop = Workshop::where('user_id', Auth::id())->firstOrFail();

        $path = $this->storeValidatedFile(
            $request,
            "docs/workshop/{$category}",
            disk: 'local',
            maxKb: 2048,
            mimes: 'pdf',
            oldPath: $workshop->$category
        );

        $workshop->$category = $path;
        $workshop->save();

        return back()->with('success', "$msg berhasil diupload.");
    }

    public function uploadKtm(Request $request)
    {
        return $this->upload($request, 'ktm', 'Kartu Tanda Mahasiswa');
    }

    public function uploadPayment(Request $request)
    {
        return $this->upload($request, 'payment', 'Bukti Pembayaran');
    }

    public function uploadTwibbon(Request $request)
    {
        return $this->upload($request, 'twibbon', 'Bukti Upload Twibbon');
    }

    public function uploadFollowStory(Request $request)
    {
        return $this->upload($request, 'follow_story', 'Bukti Follow dan Upload Story');
    }
}
