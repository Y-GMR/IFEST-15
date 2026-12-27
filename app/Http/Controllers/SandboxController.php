<?php

namespace App\Http\Controllers;

use App\Models\Sandbox;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SandboxController extends Controller
{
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

        $data = $request->validate(Sandbox::PERSONAL_RULES);

        Sandbox::create(['user_id' => Auth::id()] + $data);

        return back()->with('success', 'Pendaftaran sandbox berhasil!');
    }

    public function updatePersonal(Request $request)
    {
        $data = $request->validate(Sandbox::PERSONAL_RULES);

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
}
