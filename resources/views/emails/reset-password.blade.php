<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
</head>

<body style="margin:0;padding:0;font-family:Arial,sans-serif;background:#f4f6f8;">
    <table align="center" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f8;">
        <tr>
            <td align="center" style="padding-top:30px;">
                <img src="https://himaforka-uajy.org/assets/logo-ifest14.png" alt="Logo IFEST"
                    style="max-width:120px; display:block; margin-bottom:24px;">

                <table width="600" cellpadding="0" cellspacing="0"
                    style="background:#fff;margin:0 auto;box-shadow:0 2px 8px rgba(0,0,0,0.1);overflow:hidden;">
                    <tr>
                        <td
                            style="background:#030841;background:linear-gradient(135deg, #030841 0%, #4f46e5 100%);
                                   padding:20px;text-align:center;">
                            <h2 style="color:#fff;margin:0;font-size:20px;">Reset Password IFEST #14</h2>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px;color:#333;font-size:14px;line-height:1.5;">
                            <p style="margin:0 0 12px 0;">Hai <strong>{{ $user->name }}</strong>,</p>
                            <p style="margin:0 0 12px 0;">Kami menerima permintaan untuk mereset password akun Anda.
                                Silakan tekan tombol di bawah ini untuk mengganti password Anda.</p>
                            <p style="margin:0 0 12px 0;font-weight:600;color:#d14343;">
                                Tautan reset password ini akan kedaluwarsa dalam 60 menit.
                            </p>
                            <p style="text-align:center;margin:20px 0">
                                <a href="{{ $url }}"
                                    style="background:#030841;color:#ffffff;padding:12px 32px;text-decoration:none;border-radius:6px;font-weight:600;display:inline-block;font-size:14px;">
                                    Reset Password
                                </a>
                            </p>
                            <p style="font-size:13px;color:#666;margin:20px 0 6px 0;">Jika tombol di atas tidak
                                berfungsi,
                                salin dan tempel URL berikut ke browser Anda:</p>
                            <p
                                style="font-size:12px;color:#555;word-break:break-all;margin:0;background:#f9fafb;padding:12px;border-radius:4px;border:1px solid #e5e7eb;">
                                {{ $url }}</p>
                            <p style="margin:20px 0 0 0;">
                                Salam,<br><strong style="color:#7c3aed;">💜 Tim IFEST #14</strong>
                            </p>
                        </td>
                    </tr>
                    <tr style="background:#f4f6f8;">
                        <td style="padding:40px 40px 40px 40px;text-align:center;border-top:1px solid #e5e7eb;">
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
