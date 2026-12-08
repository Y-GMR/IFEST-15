<?php

namespace App\Http\Controllers;

use App\Exports\MucExport;
use App\Exports\WdcExport;
use App\Exports\WorkshopsExport;
use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Concerns\ManagesTeamOperations;
use App\Models\Announcement;
use App\Models\Member;
use App\Models\Team;
use App\Models\Workshop;
use App\Notifications\TeamStatusUpdated;
use App\Notifications\WorkshopStatusUpdated;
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

        $workshops = Workshop::all();
        $teams = Team::with('members')->get()->groupBy('competition');
        $wdcTeams = $teams->get('wdc', collect());
        $mucTeams = $teams->get('muc', collect());

        $overview = [
            'workshop' => [
                'total' => $workshops->count(),
                'today' => $workshops->where('created_at', '>=', $today)->count(),
                'status' => $this->statusBreakdown($workshops),
            ],
            'wdc' => $this->teamSummary($wdcTeams, $today),
            'muc' => $this->teamSummary($mucTeams, $today),
            'chart' => $this->buildSevenDayChart($workshops, $wdcTeams, $mucTeams),
        ];

        return view('pages.admin.overview', compact('overview'));
    }

    // Workshop
    public function workshop(Request $request)
    {
        $workshops = Workshop::with('user')->get();
        $announcements = Announcement::where('type', 'workshop')->get();

        return view('pages.admin.workshop', compact('workshops', 'announcements'));
    }

    public function workshop_update_statusnote(Request $request, int $workshop_id)
    {
        $data = $request->validate(['status_note' => 'required|string']);
        $workshop = Workshop::find($workshop_id);

        if (!$workshop) {
            return back()->with('error', 'Workshop tidak ditemukan');
        }

        $workshop->status_note = $data['status_note'];
        $workshop->save();

        if ($workshop->user) {
            $workshop->user->notify(new WorkshopStatusUpdated($workshop));
        }

        return back()->with('success', 'Catatan admin berhasil diperbarui')->with('scrollTo', $workshop_id);
    }

    public function workshop_update_status(Request $request, int $workshop_id)
    {
        $data = $request->validate(['status' => 'required|string|in:pending,verified,revision']);
        $workshop = Workshop::find($workshop_id);

        if (!$workshop) {
            return back()->with('error', 'Workshop tidak ditemukan');
        }

        $workshop->status = $data['status'];
        $workshop->save();

        return back()->with('success', 'Status berhasil diperbarui')->with('scrollTo', $workshop_id);
    }

    public function workshop_update_presence(Request $request, int $workshop_id)
    {
        $data = $request->validate(['presence' => 'required|string|in:present,absent']);
        $workshop = Workshop::find($workshop_id);

        if (!$workshop) {
            return back()->with('error', 'Workshop tidak ditemukan');
        }

        $workshop->presence = $data['presence'];
        $workshop->save();

        return back()->with('success', 'Presensi berhasil diperbarui')->with('scrollTo', $workshop_id);
    }

    public function workshop_destroy(Request $request, int $workshop_id)
    {
        $workshop = Workshop::find($workshop_id);

        if (!$workshop) {
            return back()->with('error', 'Workshop tidak ditemukan');
        }

        $this->deleteStoredFiles([
            $workshop->ktm,
            $workshop->payment,
            $workshop->twibbon,
            $workshop->follow_story,
        ]);

        $workshop->delete();

        return back()->with('success', 'Workshop berhasil dihapus');
    }

    public function workshop_edit_index(Request $request, int $workshop_id)
    {
        $workshop = Workshop::findOrFail($workshop_id);

        return view('pages.admin.workshop-edit', compact('workshop'));
    }

    protected function upload(Request $request, string $category, string $msg, int $workshop_id)
    {
        $workshop = Workshop::findOrFail($workshop_id);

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

    public function uploadKtm(Request $request, int $workshop_id)
    {
        return $this->upload($request, 'ktm', 'Kartu Tanda Mahasiswa', $workshop_id);
    }

    public function uploadPayment(Request $request, int $workshop_id)
    {
        return $this->upload($request, 'payment', 'Bukti Pembayaran', $workshop_id);
    }

    public function uploadTwibbon(Request $request, int $workshop_id)
    {
        return $this->upload($request, 'twibbon', 'Bukti Upload Twibbon', $workshop_id);
    }

    public function uploadFollowStory(Request $request, int $workshop_id)
    {
        return $this->upload($request, 'follow_story', 'Bukti Follow dan Upload Story', $workshop_id);
    }

    public function updatePersonal(Request $request, int $workshop_id)
    {
        $data = $request->validate([
            'institution' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'gender' => 'required|in:pria,perempuan',
            'birth_date' => 'required|date|before:today',
        ]);

        $registeredWorkshop = Workshop::find($workshop_id);

        if (!$registeredWorkshop) {
            return back()->withErrors(['error' => 'Data workshop tidak ditemukan.']);
        }

        $registeredWorkshop->update($data);

        return back()->with('success', 'Informasi pribadi berhasil diperbarui.');
    }

    // Teams (WDC & MUC)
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

    public function muc(Request $request)
    {
        return $this->team($request, 'muc');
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

        if ($team->competition === 'muc' && $team->link_proj) {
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

    public function uploadStudentCardMuc(Request $request, int $team_id)
    {
        return $this->team_upload($request, 'muc', 'student_card', 'Kartu Tanda Mahasiswa', $team_id);
    }

    public function uploadPaymentWdc(Request $request, int $team_id)
    {
        return $this->team_upload($request, 'wdc', 'payment', 'Bukti Pembayaran', $team_id);
    }

    public function uploadPaymentMuc(Request $request, int $team_id)
    {
        return $this->team_upload($request, 'muc', 'payment', 'Bukti Pembayaran', $team_id);
    }

    public function uploadApprovalLetterWdc(Request $request, int $team_id)
    {
        return $this->team_upload($request, 'wdc', 'approval_letter', 'Surat Persetujuan Institusi', $team_id);
    }

    public function uploadApprovalLetterMuc(Request $request, int $team_id)
    {
        return $this->team_upload($request, 'muc', 'approval_letter', 'Surat Persetujuan Institusi', $team_id);
    }

    public function uploadFollowStoryTwibbonWdc(Request $request, int $team_id)
    {
        return $this->team_upload($request, 'wdc', 'follow_story_twibbon', 'Bukti Follow, Upload Story, dan Twibbon', $team_id);
    }

    public function uploadFollowStoryTwibbonMuc(Request $request, int $team_id)
    {
        return $this->team_upload($request, 'muc', 'follow_story_twibbon', 'Bukti Follow, Upload Story, dan Twibbon', $team_id);
    }

    public function uploadProjectMuc(Request $request, int $team_id)
    {
        return $this->team_upload($request, 'muc', 'link_proj', 'Proyek', $team_id);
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

    public function exportWorkshopExcel()
    {
        return Excel::download(new WorkshopsExport, 'workshop-' . now()->format('Y-m-d_H-i-s') . '.xlsx');
    }

    public function exportWdcExcel()
    {
        return Excel::download(new WdcExport, 'wdc-' . now()->format('Y-m-d_H-i-s') . '.xlsx');
    }

    public function exportMucExcel()
    {
        return Excel::download(new MucExport, 'muc-' . now()->format('Y-m-d_H-i-s') . '.xlsx');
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
    private function buildSevenDayChart(Collection $workshops, Collection $wdcTeams, Collection $mucTeams): array
    {
        $days = collect(range(6, 0, -1))->map(fn($i) => Carbon::today()->subDays($i));
        $groupByDay = fn(Collection $items) => $items->groupBy(fn($row) => $row->created_at?->format('Y-m-d'));

        $wByDay = $groupByDay($workshops);
        $wdcByDay = $groupByDay($wdcTeams);
        $mucByDay = $groupByDay($mucTeams);

        return [
            'labels' => $days->map(fn($d) => $d->format('d M'))->toArray(),
            'workshop' => $days->map(fn($d) => ($wByDay->get($d->format('Y-m-d')) ?? collect())->count())->toArray(),
            'wdc' => $days->map(fn($d) => ($wdcByDay->get($d->format('Y-m-d')) ?? collect())->count())->toArray(),
            'muc' => $days->map(fn($d) => ($mucByDay->get($d->format('Y-m-d')) ?? collect())->count())->toArray(),
        ];
    }
}
