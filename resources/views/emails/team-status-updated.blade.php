<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Status Tim IFEST #14</title>
    <style>
        @media only screen and (max-width: 600px) {
            .email-container {
                width: 100% !important;
                min-width: 100% !important;
            }

            .content-table {
                width: 100% !important;
            }

            .mobile-padding {
                padding: 12px 16px !important;
            }
        }
    </style>
</head>

<body style="margin:0;padding:0;font-family:Arial,sans-serif;background:#f4f6f8;">
    <table align="center" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f8;">
        <tr>
            <td align="center" style="padding-top:30px;padding-left:10px;padding-right:10px;">
                <img src="https://himaforka-uajy.org/assets/logo-ifest14.png" alt="Logo IFEST"
                    style="max-width:120px; display:block; margin-bottom:24px;">

                <table class="email-container" width="600" cellpadding="0" cellspacing="0"
                    style="background:#fff;margin:0 auto;box-shadow:0 2px 8px rgba(0,0,0,0.1);overflow:hidden;max-width:600px;width:100%;">

                    {{-- Header --}}
                    <tr>
                        <td
                            style="background:#030841;background:linear-gradient(135deg, #030841 0%, #4f46e5 100%);
                                   padding:20px;text-align:center;">
                            <h2 style="color:#fff;margin:0;font-size:20px;">
                                Update Status Tim IFEST #14
                            </h2>
                        </td>
                    </tr>

                    {{-- Content --}}
                    <tr>
                        <td class="mobile-padding" style="padding:20px;color:#333;font-size:14px;line-height:1.6;">
                            <p style="margin:0 0 12px 0;">
                                Hai Tim <strong>{{ $team->name }}</strong>,
                            </p>

                            <p style="margin:0 0 12px 0;">
                                Status tim Anda telah diperbarui oleh admin.
                            </p>

                            <table class="content-table" width="100%" cellpadding="0" cellspacing="0"
                                style="margin:16px 0;background:#f9fafb;border:1px solid #e5e7eb;border-radius:6px;
                                       table-layout:fixed;width:100%;">
                                @php
                                    $statusText = ucfirst($status);

                                    $statusColor = match ($status) {
                                        'verified' => '#16a34a', // green
                                        'revision' => '#dc2626', // red
                                        'pending' => '#f97316', // orange
                                        default => '#030841',
                                    };
                                @endphp
                                <tr>
                                    <td style="padding:12px;font-size:13px;word-wrap:break-word;">
                                        <strong>Status Saat Ini:</strong><br>
                                        <span style="color:{{ $statusColor }}; font-weight:600;">
                                            {{ $statusText }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:12px;font-size:13px;word-wrap:break-word;">
                                        <strong>Catatan Admin:</strong>
                                        <div
                                            style="margin-top:8px;background:#ffffff;border:1px solid #e5e7eb;
                                                   padding:12px;border-radius:4px;color:#444;
                                                   word-wrap:break-word;overflow-wrap:break-word;">
                                            {{ $status_note }}
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:16px 0 0 0;">
                                Jika Anda memiliki pertanyaan atau membutuhkan bantuan lebih lanjut, silakan hubungi
                                kami melalui
                                @if ($competition === 'muc')
                                    <strong>CP: 081279776676 (Rhexsen)</strong>.
                                @else
                                    <strong>CP: 081231162826 (Cindy)</strong>.
                                @endif
                            </p>

                            <p style="margin:20px 0 0 0;">
                                Salam,<br>
                                <strong style="color:#7c3aed;">💜 Tim IFEST #14</strong>
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr style="background:#f4f6f8;">
                        <td style="padding:40px;text-align:center;border-top:1px solid #e5e7eb;">
                            <p style="margin:0;font-size:12px;color:#999;">
                                &copy; 2026 IFEST #14. All rights reserved.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>

</html>
