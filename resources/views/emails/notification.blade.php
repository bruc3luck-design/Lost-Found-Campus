<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $heading ?? 'Notifikasi Lost & Found Campus' }}</title>
</head>
<body style="margin:0;padding:0;background-color:#F3F5F4;font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#12261C;">
@php
    $tone = $tone ?? 'info';
    $badgeStyles = match ($tone) {
        'success' => ['bg' => '#E6F4EE', 'color' => '#08432C', 'border' => '#B7DFCC', 'label' => $badgeText ?? 'Disetujui'],
        'danger'  => ['bg' => '#FFF1F2', 'color' => '#BE123C', 'border' => '#FECDD3', 'label' => $badgeText ?? 'Perlu Perhatian'],
        'warning' => ['bg' => '#FEF9E7', 'color' => '#926418', 'border' => '#F3DFA6', 'label' => $badgeText ?? 'Menunggu Tindakan'],
        default   => ['bg' => '#E6F2EC', 'color' => '#0B5D3B', 'border' => '#C5E1D4', 'label' => $badgeText ?? 'Pemberitahuan'],
    };
@endphp

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#F3F5F4;padding:28px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;background-color:#FFFFFF;border-radius:16px;overflow:hidden;border:1px solid #E2E8E5;">
                <!-- Header Resmi UIN SSC -->
                <tr>
                    <td style="background:linear-gradient(135deg,#08432C 0%,#0B5D3B 100%);background-color:#08432C;padding:24px 28px;border-bottom:4px solid #B88830;">
                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                            <tr>
                                <td>
                                    <div style="font-size:11px;font-weight:700;letter-spacing:1.4px;text-transform:uppercase;color:#F6EBD2;margin-bottom:4px;">
                                        UIN Siber Syekh Nurjati Cirebon
                                    </div>
                                    <div style="font-size:20px;font-weight:800;color:#FFFFFF;line-height:1.25;">
                                        Lost &amp; Found Campus
                                    </div>
                                </td>
                                <td align="right" valign="middle">
                                    <span style="display:inline-block;padding:6px 12px;border-radius:999px;background-color:rgba(246,235,210,0.16);border:1px solid rgba(246,235,210,0.35);color:#F6EBD2;font-size:11px;font-weight:700;">
                                        Notifikasi Resmi
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Konten Utama -->
                <tr>
                    <td style="padding:28px 28px 20px 28px;">
                        <div style="margin-bottom:16px;">
                            <span style="display:inline-block;padding:5px 12px;border-radius:999px;background-color:{{ $badgeStyles['bg'] }};color:{{ $badgeStyles['color'] }};border:1px solid {{ $badgeStyles['border'] }};font-size:12px;font-weight:700;">
                                {{ $badgeStyles['label'] }}
                            </span>
                        </div>

                        <h1 style="margin:0 0 12px 0;font-size:20px;font-weight:800;color:#12261C;line-height:1.35;">
                            {{ $heading }}
                        </h1>

                        <p style="margin:0 0 14px 0;font-size:14px;line-height:1.6;color:#374151;">
                            Assalamu'alaikum, <strong>{{ $recipientName ?? 'Civitas Akademika' }}</strong>.
                        </p>

                        <p style="margin:0 0 20px 0;font-size:14px;line-height:1.65;color:#374151;">
                            {{ $bodyMessage }}
                        </p>

                        @if (!empty($details))
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#FAFAF6;border:1px solid #E5E7EB;border-radius:12px;margin-bottom:22px;">
                                <tr>
                                    <td style="padding:16px 18px;">
                                        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#0B5D3B;margin-bottom:10px;">
                                            Ringkasan Informasi
                                        </div>
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                            @foreach ($details as $label => $value)
                                                @if (filled($value))
                                                    <tr>
                                                        <td style="padding:5px 0;font-size:13px;color:#6B7280;width:36%;vertical-align:top;">
                                                            {{ $label }}
                                                        </td>
                                                        <td style="padding:5px 0;font-size:13px;color:#12261C;font-weight:600;vertical-align:top;">
                                                            {{ $value }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        @endif

                        @if (!empty($note))
                            <div style="background-color:#FEF9E7;border-left:4px solid #B88830;border-radius:8px;padding:12px 14px;margin-bottom:22px;font-size:13px;line-height:1.55;color:#5A3F11;">
                                <strong>Catatan:</strong> {{ $note }}
                            </div>
                        @endif

                        @if (!empty($actionUrl))
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin:0 0 20px 0;">
                                <tr>
                                    <td align="center" style="border-radius:10px;background-color:#0B5D3B;">
                                        <a href="{{ $actionUrl }}" target="_blank" style="display:inline-block;padding:12px 24px;font-size:14px;font-weight:700;color:#FFFFFF;text-decoration:none;border-radius:10px;">
                                            {{ $actionText ?? 'Buka di Portal Lost & Found' }} &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0;font-size:12px;line-height:1.5;color:#6B7280;word-break:break-all;">
                                Jika tombol di atas tidak berfungsi, salin dan buka tautan berikut di browser Anda:<br>
                                <a href="{{ $actionUrl }}" style="color:#0B5D3B;text-decoration:underline;">{{ $actionUrl }}</a>
                            </p>
                        @endif
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="background-color:#F8FAF9;padding:18px 28px;border-top:1px solid #E5E7EB;">
                        <p style="margin:0 0 6px 0;font-size:12px;color:#4B5563;line-height:1.5;">
                            Email ini dikirim otomatis oleh sistem <strong>Lost &amp; Found Campus</strong> — Pusat Teknologi Informasi dan Komunikasi (PUSTIKOM) UIN Siber Syekh Nurjati Cirebon.
                        </p>
                        <p style="margin:0;font-size:11px;color:#9CA3AF;line-height:1.4;">
                            Anda dapat mengubah alamat email atau menonaktifkan notifikasi email kapan saja melalui menu <strong>Notifikasi</strong> di portal.
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
