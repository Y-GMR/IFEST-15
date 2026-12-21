<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Models\Sandbox;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SandboxController extends Controller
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
        $sandboxStart = config('events.sandbox.start');
        $sandboxEnd = config('events.sandbox.end');

        if ($now->lt($sandboxStart)) {
            return back()->withErrors(['error' => 'Pendaftaran sandbox belum dibuka.']);
        }

        if ($now->gt($sandboxEnd)) {
            return back()->withErrors(['error' => 'Pendaftaran sandbox sudah ditutup.']);
        }

        if (Sandbox::where('user_id', Auth::id())->exists()) {
            return back()->withErrors(['error' => 'Anda sudah terdaftar pada sandbox.']);
        }

        $data = $request->validate(self::PERSONAL_RULES);

        Sandbox::create([
            'user_id' => Auth::id(),
            'institution' => $data['institution'],
            'phone' => $data['phone'],
            'gender' => $data['gender'],
            'birth_date' => $data['birth_date'],
        ]);

        return back()->with('success', 'Pendaftaran sandbox berhasil!');
    }

    public function updatePersonal(Request $request)
    {
        $data = $request->validate(self::PERSONAL_RULES);

        if (now()->gt(config('events.sandbox.end'))) {
            return back()->withErrors(['error' => 'Pendaftaran sandbox sudah ditutup.']);
        }

        $registeredSandbox = Sandbox::where('user_id', Auth::id())->first();

        if (!$registeredSandbox) {
            return back()->withErrors(['error' => 'Data sandbox tidak ditemukan.']);
        }

        $registeredSandbox->update($data);

        return back()->with('success', 'Informasi pribadi berhasil diperbarui.');
    }

    protected function upload(Request $request, string $category, string $msg)
    {
        if (now()->gt(config('events.sandbox.end'))) {
            return back()->withErrors(['error' => 'Pendaftaran sandbox sudah ditutup.']);
        }

        $sandbox = Sandbox::where('user_id', Auth::id())->firstOrFail();

        $path = $this->storeValidatedFile(
            $request,
            "docs/sandbox/{$category}",
            disk: 'local',
            maxKb: 2048,
            mimes: 'pdf',
            oldPath: $sandbox->$category
        );

        $sandbox->$category = $path;
        $sandbox->save();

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
