<?php

return [
    'workshop' => [
        'start' => \Carbon\Carbon::create(2026, 1, 1, 0, 0, 0, 'Asia/Jakarta'),
        'end'   => \Carbon\Carbon::create(2026, 4, 30, 23, 59, 59, 'Asia/Jakarta'),
        'timeline' => [
            [
                'title' => 'Pendaftaran Dibuka',
                'desc' => 'Peserta mendaftar workshop.',
                'end_date' => \Carbon\Carbon::create(2026, 4, 30, 23, 59, 59, 'Asia/Jakarta'),
            ],
            [
                'title' => 'Pelaksanaan Workshop',
                'desc' => 'Peserta melaksanakan kegiatan workshop.',
                'end_date' => \Carbon\Carbon::create(2026, 5, 9, 17, 0, 0, 'Asia/Jakarta'),
            ],
            [
                'title' => 'Penyebaran Sertifikat Peserta',
                'desc' => 'Sertifikat peserta disebarkan melalui WhatsApp',
                'end_date' => \Carbon\Carbon::create(2026, 6, 1, 23, 59, 0, 'Asia/Jakarta'),
            ],
        ],
    ],
    'wdc' => [
        'start' => \Carbon\Carbon::create(2026, 1, 22, 0, 0, 0, 'Asia/Jakarta'),
        'end'   => \Carbon\Carbon::create(2026, 2, 7, 23, 59, 59, 'Asia/Jakarta'),
        'timeline' => [
            [
                'title' => 'Pendaftaran dan Pengumpulan Karya',
                'desc'  => 'Peserta mendaftar dan mengirim karya.',
                'end_date' => \Carbon\Carbon::create(2026, 3, 7, 23, 59, 59, 'Asia/Jakarta'),
            ],
            [
                'title' => 'Seleksi & Penilaian',
                'desc'  => 'Juri menilai karya peserta.',
                'end_date' => \Carbon\Carbon::create(2026, 3, 16, 23, 59, 59, 'Asia/Jakarta'),
            ],
            [
                'title' => 'Pengumuman Finalis',
                'desc'  => 'Finalis diumumkan secara online melalui Instagram @ifest_uajy.',
                'end_date' => \Carbon\Carbon::create(2026, 3, 17, 12, 0, 0, 'Asia/Jakarta'),
            ],
            [
                'title' => 'Technical Meeting',
                'desc'  => 'Technical meeting finalis via Zoom.',
                'end_date' => \Carbon\Carbon::create(2026, 3, 17, 19, 0, 0, 'Asia/Jakarta'),
            ],
            [
                'title' => 'Presentasi Finalis',
                'desc'  => 'Finalis mempresentasikan karya secara langsung.',
                'end_date' => \Carbon\Carbon::create(2026, 4, 11, 17, 0, 0, 'Asia/Jakarta'),
            ],
        ],
    ],
    'muc' => [
        'start' => \Carbon\Carbon::create(2026, 1, 9, 0, 0, 0, 'Asia/Jakarta'),
        'end'   => \Carbon\Carbon::create(2026, 10, 4, 23, 59, 59, 'Asia/Jakarta'),
        'timeline' => [
            [
                'title' => 'Pendaftaran dan Pengumpulan Karya',
                'desc'  => 'Peserta mendaftar dan mengirim karya.',
                'end_date' => \Carbon\Carbon::create(2026, 3, 4, 23, 59, 59, 'Asia/Jakarta'),
            ],
            [
                'title' => 'Seleksi & Penilaian',
                'desc'  => 'Juri menilai karya peserta.',
                'end_date' => \Carbon\Carbon::create(2026, 3, 13, 23, 59, 59, 'Asia/Jakarta'),
            ],
            [
                'title' => 'Pengumuman Finalis',
                'desc'  => 'Finalis diumumkan secara online melalui Instagram @ifest_uajy.',
                'end_date' => \Carbon\Carbon::create(2026, 3, 15, 12, 0, 0, 'Asia/Jakarta'),
            ],
            [
                'title' => 'Technical Meeting',
                'desc'  => 'Technical meeting finalis via Teams.',
                'end_date' => \Carbon\Carbon::create(2026, 3, 15, 19, 0, 0, 'Asia/Jakarta'),
            ],
            [
                'title' => 'Pameran Produk',
                'desc'  => 'Finalis menampilkan dan memamerkan produk/karya mereka.',
                'end_date' => \Carbon\Carbon::create(2026, 3, 27, 17, 0, 0, 'Asia/Jakarta'),
            ],
        ],
    ],

];
