<?php

namespace App\Exports;

use App\Models\Team;
use Carbon\Carbon;

class WdcExport extends BaseTeamExport
{
    protected function competition(): string
    {
        return 'wdc';
    }

    protected function sheetTitle(): string
    {
        return 'IFEST #14 - WDC Team & Member Data';
    }

    protected function lastColumn(): string
    {
        return 'Q';
    }

    protected function linkColumns(): array
    {
        return ['I', 'J', 'K', 'L', 'P', 'Q'];
    }

    protected function textPhoneColumns(): array
    {
        return ['F'];
    }

    protected function wrapColumns(): array
    {
        return ['P:Q'];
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
            $this->safeFileHyperlink($team->ktm),
            $this->safeFileHyperlink($team->payment),
            $this->safeFileHyperlink($team->approval_letter),
            $this->safeFileHyperlink($team->follow_story_twibbon),
            ucfirst($team->status),
            $team->created_at->format('d-m-Y H:i'),
            $team->updated_at->format('d-m-Y H:i'),
            $this->safeUrlHyperlink($team->link_proj),
            $this->safeUrlHyperlink($team->link_deploy),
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
            'Kartu Tanda Mahasiswa',
            'Pembayaran',
            'Surat Persetujuan',
            'Follow, Story & Twibbon',
            'Status',
            'Registered At',
            'Updated At',
            'Link Project',
            'Link Deploy',
        ];
    }
}
