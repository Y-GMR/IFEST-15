<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Concerns\ManagesTeamOperations;
use App\Models\Member;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TeamController extends Controller
{
    use HandlesUploads, ManagesTeamOperations;

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required',
                Rule::unique('teams')->where(function ($query) use ($request) {
                    return $query->where('competition', $request->competition);
                }),
            ],
            'institution' => 'required|string',
            'competition' => 'required|in:wdc,ctf',
            'teacher_name' => 'nullable|string|max:255',
            'teacher_phone' => 'nullable|string|max:20',
        ]);

        $userId = Auth::id();
        $competition = $data['competition'];
        $now = now();

        if (Team::where('user_id', $userId)->where('competition', $competition)->exists()) {
            return back()->withErrors([
                'error' => 'Anda sudah terdaftar pada kompetisi ' . strtoupper($competition) . '.',
            ]);
        }

        $start = config("events.{$competition}.start");
        $end = config("events.{$competition}.end");

        if ($now->lt($start)) {
            return back()->withErrors([
                'error' => 'Pendaftaran ' . strtoupper($competition) . ' belum dibuka.',
            ]);
        }

        if ($now->gt($end)) {
            return back()->withErrors([
                'error' => 'Pendaftaran ' . strtoupper($competition) . ' sudah ditutup.',
            ]);
        }

        $team = Team::create([
            'name' => $data['name'],
            'institution' => $data['institution'],
            'competition' => $competition,
            'user_id' => $userId,
            'teacher_name' => $data['teacher_name'] ?? null,
            'teacher_phone' => $data['teacher_phone'] ?? null,
        ]);

        $team->members()->create([
            'name' => Auth::user()->name,
        ]);

        return back()->with(
            'success',
            'Tim berhasil terdaftar pada kompetisi ' . strtoupper($competition)
        );
    }

    protected function addMember(Request $request, string $competition)
    {
        $data = $request->validate(
            $this->memberRules() + ['team_id' => ['required', 'integer', 'exists:teams,id']],
            ['team_id.exists' => 'Tim tidak valid.']
        );

        if ($closed = $this->guardRegistrationOpen($competition)) {
            return $closed;
        }

        $team = Team::where('id', $data['team_id'])
            ->where('user_id', Auth::id())
            ->where('competition', $competition)
            ->first();

        if (!$team) {
            return back()->withErrors(['error' => 'Tim tidak valid.']);
        }

        if ($team->members()->count() >= $this->maxMembersFor($competition)) {
            return back()->withErrors(['error' => 'Jumlah anggota tim sudah penuh']);
        }

        $team->members()->create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'gender' => $data['gender'],
            'birth_date' => $data['birth_date'],
        ]);

        return back()->with('success', 'Anggota berhasil ditambahkan!');
    }

    public function addMemberWdc(Request $request)
    {
        return $this->addMember($request, 'wdc');
    }

    public function addMemberCtf(Request $request)
    {
        return $this->addMember($request, 'ctf');
    }

    protected function destroyMember(Request $request, string $competition)
    {
        $data = $request->validate(
            ['member_id' => 'required|integer|exists:members,id'],
            ['member_id.exists' => 'Anggota tidak valid.']
        );

        if ($closed = $this->guardRegistrationOpen($competition)) {
            return $closed;
        }

        $member = $this->findOwnedMember((int) $data['member_id'], $competition);

        if (!$member) {
            return back()->withErrors(['error' => 'Anggota tidak valid.']);
        }

        if ($this->isTeamLeader($member)) {
            return back()->withErrors(['error' => 'Ketua tim tidak dapat dihapus.']);
        }

        $member->delete();

        return back()->with('success', 'Anggota berhasil dihapus!');
    }

    public function destroyMemberWdc(Request $request)
    {
        return $this->destroyMember($request, 'wdc');
    }

    public function destroyMemberCtf(Request $request)
    {
        return $this->destroyMember($request, 'ctf');
    }

    protected function updateMember(Request $request, string $competition)
    {
        $data = $request->validate(
            $this->memberRules() + ['member_id' => 'required|integer|exists:members,id'],
            ['member_id.exists' => 'Anggota tidak valid.']
        );

        if ($closed = $this->guardRegistrationOpen($competition)) {
            return $closed;
        }

        $member = $this->findOwnedMember((int) $data['member_id'], $competition);

        if (!$member) {
            return back()->withErrors(['error' => 'Anggota tidak valid.']);
        }

        $member->update([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'gender' => $data['gender'],
            'birth_date' => $data['birth_date'],
        ]);

        return back()->with('success', 'Anggota berhasil diperbarui.');
    }

    public function updateMemberWdc(Request $request)
    {
        return $this->updateMember($request, 'wdc');
    }

    public function updateMemberCtf(Request $request)
    {
        return $this->updateMember($request, 'ctf');
    }

    protected function updateTeam(Request $request, string $competition)
    {
        $updateData = $this->validateTeamUpdate($request, $competition);

        if ($closed = $this->guardRegistrationOpen($competition)) {
            return $closed;
        }

        $team = Team::where('user_id', Auth::id())
            ->where('competition', $competition)
            ->first();

        if (!$team) {
            return back()->withErrors(['error' => 'Tim tidak ditemukan.']);
        }

        $team->update($updateData);

        return back()->with('success', 'Informasi tim berhasil diperbarui.');
    }

    public function updateTeamWdc(Request $request)
    {
        return $this->updateTeam($request, 'wdc');
    }

    public function updateTeamCtf(Request $request)
    {
        return $this->updateTeam($request, 'ctf');
    }

    protected function upload(Request $request, string $competition, string $category, string $msg)
    {
        if ($closed = $this->guardRegistrationOpen($competition)) {
            return $closed;
        }

        $team = Team::where('user_id', Auth::id())
            ->where('competition', $competition)
            ->firstOrFail();

        $this->uploadTeamDocument($request, $team, $competition, $category);

        return back()->with('success', "$msg berhasil diupload.");
    }

    public function uploadKtmWdc(Request $request)
    {
        return $this->upload($request, 'wdc', 'ktm', 'Kartu Tanda Mahasiswa');
    }

    public function uploadStudentCardCtf(Request $request)
    {
        return $this->upload($request, 'ctf', 'student_card', 'Kartu Tanda Mahasiswa');
    }

    public function uploadPaymentWdc(Request $request)
    {
        return $this->upload($request, 'wdc', 'payment', 'Bukti Pembayaran');
    }

    public function uploadPaymentCtf(Request $request)
    {
        return $this->upload($request, 'ctf', 'payment', 'Bukti Pembayaran');
    }

    public function uploadApprovalLetterWdc(Request $request)
    {
        return $this->upload($request, 'wdc', 'approval_letter', 'Surat Persetujuan Institusi');
    }

    public function uploadApprovalLetterCtf(Request $request)
    {
        return $this->upload($request, 'ctf', 'approval_letter', 'Surat Persetujuan Institusi');
    }

    public function uploadFollowStoryTwibbonWdc(Request $request)
    {
        return $this->upload($request, 'wdc', 'follow_story_twibbon', 'Bukti Follow, Upload Story, dan Twibbon');
    }

    public function uploadFollowStoryTwibbonCtf(Request $request)
    {
        return $this->upload($request, 'ctf', 'follow_story_twibbon', 'Bukti Follow, Upload Story, dan Twibbon');
    }

    public function uploadProjectCtf(Request $request)
    {
        return $this->upload($request, 'ctf', 'link_proj', 'Proyek');
    }

    private function guardRegistrationOpen(string $competition)
    {
        if (now()->gt(config("events.{$competition}.end"))) {
            return back()->withErrors([
                'error' => 'Pendaftaran ' . strtoupper($competition) . ' sudah ditutup.',
            ]);
        }

        return null;
    }

    private function findOwnedMember(int $memberId, string $competition): ?Member
    {
        return Member::with('team')
            ->where('id', $memberId)
            ->whereHas('team', function ($query) use ($competition) {
                $query->where('competition', $competition)
                    ->where('user_id', Auth::id());
            })
            ->first();
    }
}
