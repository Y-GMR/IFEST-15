<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Member;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

trait ManagesTeamOperations
{
    /** @return array<string, string> */
    protected function memberRules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'gender' => 'required|in:pria,perempuan',
            'birth_date' => 'required|date|before:today',
        ];
    }

    protected function appendTeamMember(Team $team, array $data): RedirectResponse
    {
        // Serialisasi penambahan oleh peserta dan admin agar kuota tidak terlampaui.
        return DB::transaction(function () use ($team, $data) {
            $team = Team::lockForUpdate()->findOrFail($team->id);
            $limit = $team->competition === 'ctf' ? Team::CTF_SIZE : 3;
            if ($team->members()->count() >= $limit) {
                return back()->withErrors(['error' => 'Jumlah anggota tim sudah penuh']);
            }

            $team->members()->create(array_intersect_key($data, $this->memberRules()));

            return back()->with('success', 'Anggota berhasil ditambahkan!');
        });
    }

    protected function isTeamLeader(Member $member): bool
    {
        $firstMember = $member->team?->members()->orderBy('created_at')->first();

        return $firstMember !== null && $member->id === $firstMember->id;
    }

    /** @return array<string, mixed> */
    protected function validateTeamUpdate(Request $request, string $competition): array
    {
        $data = $request->validate([
            'institution' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'link_proj' => 'nullable|string|max:255|url',
            'link_deploy' => 'nullable|string|max:255|url',
            'teacher_name' => 'nullable|string|max:255',
            'teacher_phone' => 'nullable|string|max:20',
        ]);

        $updateData = [
            'institution' => $data['institution'],
            'address' => $data['address'],
            'link_deploy' => $data['link_deploy'] ?? null,
            'teacher_name' => $data['teacher_name'] ?? null,
            'teacher_phone' => $data['teacher_phone'] ?? null,
        ];

        if ($competition !== 'ctf') {
            $updateData['link_proj'] = $data['link_proj'] ?? null;
        }

        return $updateData;
    }

    protected function uploadTeamDocument(
        Request $request,
        Team $team,
        string $competition,
        string $category
    ): void {
        $path = $this->storeValidatedFile(
            $request,
            "docs/{$competition}/{$category}",
            disk: 'local',
            maxKb: 2048,
            mimes: 'pdf',
            oldPath: $team->$category
        );

        $team->$category = $path;
        $team->save();
    }
}
