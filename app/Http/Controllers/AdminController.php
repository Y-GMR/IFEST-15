<?php

namespace App\Http\Controllers;

use App\Exports\CtfExport;
use App\Exports\WdcExport;
use App\Exports\SandboxesExport;
use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Concerns\ManagesTeamOperations;
use App\Models\Announcement;
use App\Models\Member;
use App\Models\Team;
use App\Models\Sandbox;
use App\Notifications\TeamStatusUpdated;
use App\Notifications\SandboxStatusUpdated;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;

class AdminController extends Controller
{
    use HandlesUploads, ManagesTeamOperations;

    public function overview(Request $request)
    {
        $today = Carbon::today();

        $sandboxes = Sandbox::all();
        $teams = Team::with('members')->get()->groupBy('competition');
        $wdcTeams = $teams->get('wdc', collect());
        $ctfTeams = $teams->get('ctf', collect());

        $overview = [
            'sandbox' => [
                'total' => $sandboxes->count(),
                'today' => $sandboxes->where('created_at', '>=', $today)->count(),
                'status' => $this->statusBreakdown($sandboxes),
            ],
            'wdc' => $this->teamSummary($wdcTeams, $today),
            'ctf' => $this->teamSummary($ctfTeams, $today),
            'chart' => $this->buildSevenDayChart($sandboxes, $wdcTeams, $ctfTeams),
        ];

        return view('pages.admin.overview', compact('overview'));
    }

    // Sandbox
    public function sandbox(Request $request)
    {
        $sandboxes = Sandbox::with('user')->get();
        $announcements = Announcement::where('type', 'sandbox')->get();

        return view('pages.admin.sandbox', compact('sandboxes', 'announcements'));
    }

    public function sandbox_update_statusnote(Request $request, int $sandbox_id)
    {
        $data = $request->validate(['status_note' => 'required|string']);
        $sandbox = Sandbox::find($sandbox_id);

        if (!$sandbox) {
            return back()->with('error', 'Sandbox tidak ditemukan');
        }

        $sandbox->status_note = $data['status_note'];
        $sandbox->save();

        if ($sandbox->user) {
            $sandbox->user->notify(new SandboxStatusUpdated($sandbox));
        }

        return back()->with('success', 'Catatan admin berhasil diperbarui')->with('scrollTo', $sandbox_id);
    }

    public function sandbox_update_status(Request $request, int $sandbox_id)
    {
        $data = $request->validate(['status' => 'required|string|in:pending,verified,revision']);
        $sandbox = Sandbox::find($sandbox_id);

        if (!$sandbox) {
            return back()->with('error', 'Sandbox tidak ditemukan');
        }

        $sandbox->status = $data['status'];
        $sandbox->save();

        return back()->with('success', 'Status berhasil diperbarui')->with('scrollTo', $sandbox_id);
    }

    public function sandbox_update_presence(Request $request, int $sandbox_id)
    {
        $data = $request->validate(['presence' => 'required|string|in:present,absent']);
        $sandbox = Sandbox::find($sandbox_id);

        if (!$sandbox) {
            return back()->with('error', 'Sandbox tidak ditemukan');
        }

        $sandbox->presence = $data['presence'];
        $sandbox->save();

        return back()->with('success', 'Presensi berhasil diperbarui')->with('scrollTo', $sandbox_id);
    }

    public function sandbox_destroy(Request $request, int $sandbox_id)
    {
        $sandbox = Sandbox::find($sandbox_id);

        if (!$sandbox) {
            return back()->with('error', 'Sandbox tidak ditemukan');
        }

        $this->deleteStoredFiles([
            $sandbox->ktm,
            $sandbox->payment,
            $sandbox->twibbon,
            $sandbox->follow_story,
        ]);

        $sandbox->delete();

        return back()->with('success', 'Sandbox berhasil dihapus');
    }

    public function sandbox_edit_index(Request $request, int $sandbox_id)
    {
        $sandbox = Sandbox::findOrFail($sandbox_id);

        return view('pages.admin.sandbox-edit', compact('sandbox'));
    }

    protected function upload(Request $request, string $category, string $msg, int $sandbox_id)
    {
        $sandbox = Sandbox::findOrFail($sandbox_id);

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

    public function uploadKtm(Request $request, int $sandbox_id)
    {
        return $this->upload($request, 'ktm', 'Kartu Tanda Mahasiswa', $sandbox_id);
    }

    public function uploadPayment(Request $request, int $sandbox_id)
    {
        return $this->upload($request, 'payment', 'Bukti Pembayaran', $sandbox_id);
    }

    public function uploadTwibbon(Request $request, int $sandbox_id)
    {
        return $this->upload($request, 'twibbon', 'Bukti Upload Twibbon', $sandbox_id);
    }

    public function uploadFollowStory(Request $request, int $sandbox_id)
    {
        return $this->upload($request, 'follow_story', 'Bukti Follow dan Upload Story', $sandbox_id);
    }

    public function updatePersonal(Request $request, int $sandbox_id)
    {
        $data = $request->validate([
            'institution' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'gender' => 'required|in:pria,perempuan',
            'birth_date' => 'required|date|before:today',
        ]);

        $registeredSandbox = Sandbox::find($sandbox_id);

        if (!$registeredSandbox) {
            return back()->withErrors(['error' => 'Data sandbox tidak ditemukan.']);
        }

        $registeredSandbox->update($data);

        return back()->with('success', 'Informasi pribadi berhasil diperbarui.');
    }

    // Teams (WDC & CTF)
    protected function team(Request $request, string $competition)
    {
        $teams = Team::with(['user', 'members'])
            ->where('competition', $competition)
            ->get();

        $announcements = Announcement::where('type', $competition)->get();

        return view('pages.admin.team', compact('teams', 'announcements'));
    }

    public function wdc(Request $request)
    {
        return $this->team($request, 'wdc');
    }

    public function ctf(Request $request)
    {
        return $this->team($request, 'ctf');
    }

    public function team_update_statusnote(Request $request, int $team_id)
    {
        $data = $request->validate(['status_note' => 'required|string']);
        $team = Team::find($team_id);

        if (!$team) {
            return back()->with('error', 'Tim tidak ditemukan');
        }

        $team->status_note = $data['status_note'];
        $team->save();

        if ($team->user) {
            $team->user->notify(new TeamStatusUpdated($team));
        }

        return back()->with('success', 'Catatan admin berhasil diperbarui')->with('scrollTo', $team_id);
    }

    public function team_update_status(Request $request, int $team_id)
    {
        $data = $request->validate(['status' => 'required|string|in:pending,verified,revision']);
        $team = Team::find($team_id);

        if (!$team) {
            return back()->with('error', 'Tim tidak ditemukan');
        }

        $team->status = $data['status'];
        $team->save();

        return back()->with('success', 'Status berhasil diperbarui')->with('scrollTo', $team_id);
    }

    public function team_update_presence(Request $request, int $team_id)
    {
        $data = $request->validate(['presence' => 'required|string|in:present,absent']);
        $team = Team::find($team_id);

        if (!$team) {
            return back()->with('error', 'Tim tidak ditemukan');
        }

        $team->presence = $data['presence'];
        $team->save();

        return back()->with('success', 'Presensi berhasil diperbarui')->with('scrollTo', $team_id);
    }

    public function team_destroy(Request $request, int $team_id)
    {
        $team = Team::find($team_id);

        if (!$team) {
            return back()->with('error', 'Tim tidak ditemukan');
        }

        $files = [
            $team->ktm,
            $team->student_card,
            $team->payment,
            $team->approval_letter,
            $team->follow_story_twibbon,
        ];

        if ($team->competition === 'ctf' && $team->link_proj) {
            $files[] = $team->link_proj;
        }

        $this->deleteStoredFiles($files);
        $team->delete();

        return back()->with('success', 'Tim berhasil dihapus');
    }

    public function team_edit_index(Request $request, int $team_id)
    {
        $team = Team::with('members')->findOrFail($team_id);

        return view('pages.admin.team-edit', compact('team'));
    }

    protected function team_upload(Request $request, string $competition, string $category, string $msg, int $team_id)
    {
        $team = Team::where('id', $team_id)
            ->where('competition', $competition)
            ->firstOrFail();

        $this->uploadTeamDocument($request, $team, $competition, $category);

        return back()->with('success', "$msg berhasil diupload.");
    }

    public function uploadKtmWdc(Request $request, int $team_id)
    {
        return $this->team_upload($request, 'wdc', 'ktm', 'Kartu Tanda Mahasiswa', $team_id);
    }

    public function uploadStudentCardCtf(Request $request, int $team_id)
    {
        return $this->team_upload($request, 'ctf', 'student_card', 'Kartu Tanda Mahasiswa', $team_id);
    }

    public function uploadPaymentWdc(Request $request, int $team_id)
    {
        return $this->team_upload($request, 'wdc', 'payment', 'Bukti Pembayaran', $team_id);
    }

    public function uploadPaymentCtf(Request $request, int $team_id)
    {
        return $this->team_upload($request, 'ctf', 'payment', 'Bukti Pembayaran', $team_id);
    }

    public function uploadApprovalLetterWdc(Request $request, int $team_id)
    {
        return $this->team_upload($request, 'wdc', 'approval_letter', 'Surat Persetujuan Institusi', $team_id);
    }

    public function uploadApprovalLetterCtf(Request $request, int $team_id)
    {
        return $this->team_upload($request, 'ctf', 'approval_letter', 'Surat Persetujuan Institusi', $team_id);
    }

    public function uploadFollowStoryTwibbonWdc(Request $request, int $team_id)
    {
        return $this->team_upload($request, 'wdc', 'follow_story_twibbon', 'Bukti Follow, Upload Story, dan Twibbon', $team_id);
    }

    public function uploadFollowStoryTwibbonCtf(Request $request, int $team_id)
    {
        return $this->team_upload($request, 'ctf', 'follow_story_twibbon', 'Bukti Follow, Upload Story, dan Twibbon', $team_id);
    }

    public function uploadProjectCtf(Request $request, int $team_id)
    {
        return $this->team_upload($request, 'ctf', 'link_proj', 'Proyek', $team_id);
    }

    public function updateTeam(Request $request, int $team_id)
    {
        $team = Team::findOrFail($team_id);
        $updateData = $this->validateTeamUpdate($request, $team->competition);
        $team->update($updateData);

        return back()->with('success', 'Informasi tim berhasil diperbarui.');
    }

    public function updateMember(Request $request)
    {
        $data = $request->validate(
            $this->memberRules() + ['member_id' => 'required|integer|exists:members,id'],
            ['member_id.exists' => 'Anggota tidak valid.']
        );

        $member = Member::with('team')->find($data['member_id']);

        if (!$member || !$member->team) {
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

    public function destroyMember(Request $request)
    {
        $data = $request->validate(
            ['member_id' => 'required|integer|exists:members,id'],
            ['member_id.exists' => 'Anggota tidak valid.']
        );

        $member = Member::with('team')->find($data['member_id']);

        if (!$member || !$member->team) {
            return back()->withErrors(['error' => 'Anggota tidak valid.']);
        }

        if ($this->isTeamLeader($member)) {
            return back()->withErrors(['error' => 'Ketua tim tidak dapat dihapus.']);
        }

        $member->delete();

        return back()->with('success', 'Anggota berhasil dihapus!');
    }

    public function addMember(Request $request)
    {
        $data = $request->validate(
            $this->memberRules() + ['team_id' => ['required', 'integer', 'exists:teams,id']],
            ['team_id.exists' => 'Tim tidak valid.']
        );

        $team = Team::find($data['team_id']);

        if (!$team) {
            return back()->withErrors(['error' => 'Tim tidak valid.']);
        }

        if ($team->members()->count() >= $this->maxMembersFor($team->competition)) {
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

    public function exportSandboxExcel()
    {
        return Excel::download(new SandboxesExport, 'sandbox-' . now()->format('Y-m-d_H-i-s') . '.xlsx');
    }

    public function exportWdcExcel()
    {
        return Excel::download(new WdcExport, 'wdc-' . now()->format('Y-m-d_H-i-s') . '.xlsx');
    }

    public function exportCtfExcel()
    {
        return Excel::download(new CtfExport, 'ctf-' . now()->format('Y-m-d_H-i-s') . '.xlsx');
    }

    /** @return array{verified:int, pending:int, revision:int} */
    private function statusBreakdown(Collection $items): array
    {
        return [
            'verified' => $items->where('status', 'verified')->count(),
            'pending' => $items->where('status', 'pending')->count(),
            'revision' => $items->where('status', 'revision')->count(),
        ];
    }

    /** @return array<string, mixed> */
    private function teamSummary(Collection $teams, Carbon $today): array
    {
        return [
            'total_team' => $teams->count(),
            'total_member' => $teams->sum(fn($team) => $team->members->count()),
            'today_team' => $teams->where('created_at', '>=', $today)->count(),
            'today_member' => $teams->where('created_at', '>=', $today)->sum(fn($team) => $team->members->count()),
            'status' => $this->statusBreakdown($teams),
        ];
    }

    /** @return array<string, array<int, mixed>> */
    private function buildSevenDayChart(Collection $sandboxes, Collection $wdcTeams, Collection $ctfTeams): array
    {
        $days = collect(range(6, 0, -1))->map(fn($i) => Carbon::today()->subDays($i));
        $groupByDay = fn(Collection $items) => $items->groupBy(fn($row) => $row->created_at?->format('Y-m-d'));

        $wByDay = $groupByDay($sandboxes);
        $wdcByDay = $groupByDay($wdcTeams);
        $ctfByDay = $groupByDay($ctfTeams);

        return [
            'labels' => $days->map(fn($d) => $d->format('d M'))->toArray(),
            'sandbox' => $days->map(fn($d) => ($wByDay->get($d->format('Y-m-d')) ?? collect())->count())->toArray(),
            'wdc' => $days->map(fn($d) => ($wdcByDay->get($d->format('Y-m-d')) ?? collect())->count())->toArray(),
            'ctf' => $days->map(fn($d) => ($ctfByDay->get($d->format('Y-m-d')) ?? collect())->count())->toArray(),
        ];
    }
}
