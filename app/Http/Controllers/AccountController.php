<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Team;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AccountController extends Controller
{
    private const DOC_FOLDERS = [
        'docs/muc/approval_letter',
        'docs/muc/follow_story_twibbon',
        'docs/muc/payment',
        'docs/muc/student_card',
        'docs/muc/link_proj',
        'docs/wdc/approval_letter',
        'docs/wdc/follow_story_twibbon',
        'docs/wdc/payment',
        'docs/wdc/ktm',
        'docs/workshop/follow_story',
        'docs/workshop/twibbon',
        'docs/workshop/ktm',
        'docs/workshop/payment',
    ];

    public function dashboard(Request $request)
    {
        $announcements = Announcement::whereIn('type', ['workshop', 'wdc', 'muc'])
            ->get()
            ->groupBy('type');

        $workshopAnnouncements = $announcements->get('workshop', collect());
        $wdcAnnouncements = $announcements->get('wdc', collect());
        $mucAnnouncements = $announcements->get('muc', collect());

        return view('pages.participant.dashboard', compact('workshopAnnouncements', 'wdcAnnouncements', 'mucAnnouncements'));
    }

    public function edit(Request $request)
    {
        return view('pages.auth.account');
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $user->name = $request->name;
        $user->save();

        return back()->with('success', 'Informasi pribadi berhasil diperbarui.');
    }

    public function show($filename)
    {
        /** @var User $user */
        $user = Auth::user();
        $safeName = basename($filename);

        foreach (self::DOC_FOLDERS as $folder) {
            $path = $folder . '/' . $safeName;
            foreach (['local', 'public'] as $disk) {
                if (!Storage::disk($disk)->exists($path)) {
                    continue;
                }

                if (!$user->isAdmin() && !$this->userOwnsDocument($user->id, $path)) {
                    abort(403, 'Unauthorized');
                }

                return response()->file(Storage::disk($disk)->path($path));
            }
        }

        abort(404);
    }

    private function userOwnsDocument(int $userId, string $path): bool
    {
        $ownsTeamDoc = Team::where('user_id', $userId)
            ->where(function ($query) use ($path) {
                foreach (['ktm', 'student_card', 'payment', 'approval_letter', 'follow_story_twibbon', 'link_proj'] as $col) {
                    $query->orWhere($col, $path);
                }
            })
            ->exists();

        if ($ownsTeamDoc) {
            return true;
        }

        return Workshop::where('user_id', $userId)
            ->where(function ($query) use ($path) {
                foreach (['ktm', 'payment', 'twibbon', 'follow_story'] as $col) {
                    $query->orWhere($col, $path);
                }
            })
            ->exists();
    }

    public function change_pass(Request $request)
    {
        $request->validate([
            'current_pass' => ['required'],
            'new_pass' => ['required', 'min:8'],
            'confirm_new_pass' => ['required', 'same:new_pass'],
        ], [
            'new_pass.min' => 'Password baru minimal 8 karakter.',
            'confirm_new_pass.same' => 'Konfirmasi password tidak cocok.',
        ]);

        /** @var User $user */
        $user = Auth::user();

        if (!Hash::check($request->current_pass, $user->password)) {
            throw ValidationException::withMessages([
                'current_pass' => 'Password saat ini salah.',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->new_pass),
        ]);

        return back()->with('success', 'Password berhasil diubah.');
    }
}
