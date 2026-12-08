<?php

namespace App\Exports;

use App\Models\Team;
use Carbon\Carbon;

class MucExport extends BaseTeamExport
{
    protected function competition(): string
    {
        return 'muc';
    }

    protected function sheetTitle(): string
    {
        return 'IFEST #14 - MUC Team & Member Data';
    }

    protected function lastColumn(): string
    {
        return 'R';
    }

    protected function linkColumns(): array
    {
        return ['K', 'L', 'M', 'N', 'R'];
    }

    protected function textPhoneColumns(): array
    {
        return ['F', 'J'];
    }

    protected function wrapColumns(): array
    {
        return ['R'];
    }

    protected function buildPrimaryRow(int $no, Team $team, ?array $firstMember): array
    {
        return [
            $no,
            $this->safeCell($team->name),
            $this->safeCell($team->institution),
            $this->safeCell($firstMember['name'] ?? ''),
            $this->safeCell($team->user->email ?? ''),
            $this->safeCell($firstMember['phone'] ?? ''),
            ucfirst($firstMember['gender'] ?? ''),
            isset($firstMember['birth_date'])
                ? Carbon::parse($firstMember['birth_date'])->format('d-m-Y')
                : '',
            $this->safeCell($team->teacher_name ?? ''),
            $this->safeCell($team->teacher_phone ?? ''),
            $this->safeFileHyperlink($team->student_card),
            $this->safeFileHyperlink($team->payment),
            $this->safeFileHyperlink($team->approval_letter),
            $this->safeFileHyperlink($team->follow_story_twibbon),
            ucfirst($team->status),
            $team->created_at->format('d-m-Y H:i'),
            $team->updated_at->format('d-m-Y H:i'),
            $this->safeFileHyperlink($team->link_proj),
        ];
    }

    public function headings(): array
    {
        return [
            'No.',
            'Nama Tim',
            'Institusi',
            'Nama',
            'Email',
            'Telepon',
            'Gender',
            'Tanggal Lahir',
            'Nama Pendamping',
            'Telepon Pendamping',
            'Kartu Tanda Mahasiswa',
            'Pembayaran',
            'Surat Persetujuan',
            'Follow, Story & Twibbon',
            'Status',
            'Registered At',
            'Updated At',
            'Proyek',
        ];
    }
}
