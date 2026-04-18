<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>MiJurnal - Konfirmasi Pembayaran</title>
</head>

<body style="margin:0;padding:0;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="padding:30px 0;">
<tr>
<td align="center">

<table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;border:1px solid #e5e7eb;overflow:hidden;">

    <!-- HEADER MERAH -->
    <tr>
        <td style="background:#dc2626;padding:18px 20px;color:#ffffff;text-align:center;">

            <!-- CENTER GROUP -->
            <table align="center" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="padding-right:10px;">
                        <img
                            src="https://mijurnal.com/assets/logo/logo_8.png"
                            width="40"
                            style="display:block;"
                            alt="Logo MiJurnal"
                        >
                    </td>
                    <td style="font-size:22px;font-weight:bold;">
                        Jurnal Mengajar
                    </td>
                </tr>
            </table>

        </td>
    </tr>

    <!-- BODY -->
    <tr>
        <td style="padding:25px;color:#111827;font-size:14px;line-height:1.6;">

            <!-- WELCOME + LOGO -->
            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:10px;">
                <tr>
                    <td>
                        <h2 style="margin:0;">Welcome to MiJurnal!!</h2>
                        <p style="margin:0;">Hello teman Min Madi</p>
                    </td>
                    <td align="right">
                        <img
                            src="{{ asset('assets/logo/logo_6.png') }}"
                            width="100"
                            height="100"
                            style="display:block;"
                            alt="Logo MiJurnal"
                        >
                    </td>
                </tr>
            </table>

            <p style="color:#dc2626;font-weight:bold;margin-bottom:10px;">
                Selamat Pembayaran Akun Premium Jurnal Mengajar telah berhasil dikonfirmasi oleh Admin
            </p>

            <!-- GARIS SETELAH TEKS MERAH -->
            <hr style="border:none;border-top:1px solid #e5e7eb;margin:10px 0 15px;">

            <p style="margin-bottom:15px;">
                Terima kasih telah melakukan pembayaran Akun Premium dan
                berlangganan di MiJurnal!!
            </p>

            <p style="margin-bottom:15px;">
                Kami menghargai setiap langkah Anda bersama MiJurnal. Berikut adalah
                detail transaksi pembayaran Anda
            </p>

            <!-- DETAIL -->
           <!-- DETAIL (TITIK DUA SEJAJAR) -->
<table width="100%" cellpadding="0" cellspacing="0" style="margin-top:10px;">

    <tr>
        <td width="160" style="padding:6px 0;font-weight:bold;">Nama</td>
        <td width="10"  style="padding:6px 0;font-weight:bold;">:</td>
        <td style="padding:6px 0;font-weight:bold;">
           {{ $transaction->customer_name }} 
        </td>
    </tr>

    <tr>
        <td style="padding:6px 0;font-weight:bold;">Jenis Paket</td>
        <td style="padding:6px 0;font-weight:bold;">:</td>
        <td style="padding:6px 0;font-weight:bold;">
            {{ $transaction->premiumPackage->name ?? 'Paket Premium' }}
        </td>
    </tr>

    <tr>
        <td style="padding:6px 0;font-weight:bold;">Nominal Pembayaran</td>
        <td style="padding:6px 0;font-weight:bold;">:</td>
        <td style="padding:6px 0;font-weight:bold;">
            Rp {{ number_format($transaction->amount, 0, ',', '.') }}
        </td>
    </tr>

    <tr>
        <td style="padding:6px 0;font-weight:bold;">Metode Pembayaran</td>
        <td style="padding:6px 0;font-weight:bold;">:</td>
        <td style="padding:6px 0;font-weight:bold;">
           {{ $transaction->payment_name }}
        </td>
    </tr>

    <tr>
        <td style="padding:6px 0;font-weight:bold;">Status Pembayaran</td>
        <td style="padding:6px 0;font-weight:bold;">:</td>
        <td style="padding:6px 0;font-weight:bold;color:#16a34a;">
            {{ strtoupper($transaction->status->value) }}
        </td>
    </tr>

</table>

            <!-- GARIS SETELAH STATUS -->
            <hr style="border:none;border-top:1px solid #e5e7eb;margin:12px 0 15px;">

            <p style="margin-top:10px;">
                Terus bersemangat bersama MiJurnal, ya! Tetap semangat dan sukses selalu
            </p>

            <p style="margin-top:15px;">
                Jika Anda mengalami kendala apapun, silakan menghubungi
                <span style="color:#dc2626;font-weight:bold;">Admin MiJurnal</span>
                melalui nomor telepon berikut
                <br>
                <span style="color:#2563eb;font-weight:bold;">+62 812-4562-8525</span>
            </p>

        </td>
    </tr>

    <!-- SOCIAL MEDIA -->
    <tr>
        <td align="center" style="padding:15px;">
            <table cellpadding="0" cellspacing="0">
                <tr>

                    @php
                        $socials = [
                            'https://img.icons8.com/ios-filled/50/ffffff/youtube-play.png',
                            'https://img.icons8.com/ios-filled/50/ffffff/facebook-new.png',
                            'https://img.icons8.com/ios-filled/50/ffffff/twitter.png',
                            'https://img.icons8.com/ios-filled/50/ffffff/instagram-new.png',
                            'https://img.icons8.com/ios-filled/50/ffffff/linkedin.png',
                        ];
                    @endphp

                    @foreach($socials as $icon)
                    <td style="padding:0 6px;">
                        <div style="
                            width:34px;
                            height:34px;
                            background:#dc2626;
                            border-radius:50%;
                            text-align:center;
                            line-height:34px;
                        ">
                            <img src="{{ $icon }}" width="18" style="vertical-align:middle;">
                        </div>
                    </td>
                    @endforeach

                </tr>
            </table>
        </td>
    </tr>

</table>

<p style="margin-top:15px;font-size:12px;color:#6b7280;">
    Email ini dikirim otomatis oleh sistem MiJurnal
</p>

</td>
</tr>
</table>

</body>
</html>