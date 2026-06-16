{{-- resources/views/pembayaran/bukti-pdf.blade.php --}}
{{--
    Layout struk 1/4 F4 ≈ 107.5×165 mm (305×468 pt).
    Semua styling pakai inline / <style> — DomPDF tidak support external CSS.
    Tidak pakai flexbox — DomPDF gunakan render engine CSS 2.1 / partial 3.
    QR Code dikirim sebagai SVG base64 (tidak butuh imagick extension).
    Logo diletakkan di sebelah kiri (table 2-kolom, DomPDF-safe).
--}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    * { margin:0; padding:0; box-sizing:border-box; }

    body {
        font-family: 'DejaVu Sans', sans-serif;
        font-size: 8pt;
        color: #0f172a;
        background: #fff;
        padding: 12pt 14pt 16pt;
    }

    /* ── Header kop: logo kiri, teks kanan ── */
    table.kop { width: 100%; border-collapse: collapse; margin-bottom: 8pt; }
    table.kop td { vertical-align: middle; padding: 0; }
    table.kop td.kop-logo {
        width: 42pt;
        padding-right: 8pt;
    }
    table.kop td.kop-logo img {
        width: 38pt;
        height: 38pt;
        display: block;
    }
    table.kop td.kop-text { vertical-align: middle; }
    .kop-yayasan { font-size: 6.5pt; color: #64748b; font-family: 'DejaVu Sans', sans-serif; }
    .kop-sekolah { font-size: 10pt; font-weight: bold; color: #0c1e3e; line-height: 1.3; font-family: 'DejaVu Sans', sans-serif; }
    .kop-tagline { font-size: 6pt; color: #94a3b8; margin-top: 1pt; font-family: 'DejaVu Sans', sans-serif; }

    .divider-double {
        border: none;
        border-top: 2pt solid #0c1e3e;
        border-bottom: 0.5pt solid #0c1e3e;
        margin: 6pt 0;
        height: 3pt;
    }
    .divider { border: none; border-top: 0.5pt dashed #cbd5e1; margin: 5pt 0; }

    /* ── Judul struk ── */
    .title-wrap { text-align: center; margin-bottom: 6pt; }
    .title      { font-size: 9pt; font-weight: bold; letter-spacing: .06em; color: #0c1e3e; font-family: 'DejaVu Sans', sans-serif; }
    .kode-badge {
        display: inline-block;
        background: #0c1e3e; color: #fff;
        font-size: 7.5pt; font-weight: bold;
        font-family: 'DejaVu Sans', sans-serif;
        padding: 2pt 10pt; border-radius: 3pt;
        margin-top: 3pt; letter-spacing: .1em;
    }

    /* ── Tabel data siswa ── */
    table.info { width: 100%; border-collapse: collapse; }
    table.info td { padding: 2pt 0; vertical-align: top; font-size: 7.5pt; font-family: 'DejaVu Sans', sans-serif; }
    table.info td.lbl { width: 76pt; color: #64748b; font-weight: normal; }
    table.info td.sep { width: 8pt;  color: #94a3b8; text-align: center; }
    table.info td.val { color: #1e293b; font-weight: 600; }

    /* ── Rincian nominal ── */
    table.nominal { width: 100%; border-collapse: collapse; }
    table.nominal td { padding: 2.5pt 0; font-size: 7.5pt; vertical-align: middle; font-family: 'DejaVu Sans', sans-serif; }
    table.nominal td.n-lbl   { color: #64748b; font-family: 'DejaVu Sans', sans-serif; }
    table.nominal td.n-val   { text-align: right; color: #334155;  font-family: 'DejaVu Sans Mono', monospace; }
    table.nominal td.n-minus { color: #dc2626;  text-align: right; font-family: 'DejaVu Sans Mono', monospace; }
    table.nominal td.n-plus  { color: #0369a1;  text-align: right; font-family: 'DejaVu Sans Mono', monospace; }
    table.nominal td.n-kredit{ color: #d97706;  text-align: right; font-family: 'DejaVu Sans Mono', monospace; }

    /* ── Subtotal separator ── */
    .sep-row td { border-top: 0.5pt solid #e2e8f0; padding-top: 3pt; }

    /* ── Baris total ── */
    .total-row td { padding-top: 4pt; font-weight: bold; font-family: 'DejaVu Sans', sans-serif; }
    .total-row .t-lbl { font-size: 8pt;  color: #0c1e3e; font-family: 'DejaVu Sans', sans-serif; }
    .total-row .t-val { font-size: 10pt; color: #16a34a; text-align: right; font-family: 'DejaVu Sans Mono', monospace; }

    /* ── Stempel Lunas ── */
    .lunas-stamp {
        text-align: center; margin: 7pt 0 5pt;
        font-size: 11pt; font-weight: bold;
        font-family: 'DejaVu Sans', sans-serif;
        color: #16a34a; letter-spacing: .2em;
        border: 1.5pt solid #16a34a; border-radius: 3pt;
        padding: 4pt 0;
    }

    /* ── QR + footer ── */
    .qr-wrap  { text-align: center; margin-top: 7pt; }
    .qr-wrap img.qr { width: 70pt; height: 70pt; }
    .qr-label { font-size: 6pt; color: #94a3b8; margin-top: 3pt; font-family: 'DejaVu Sans', sans-serif; }

    .footer { text-align: center; margin-top: 8pt; font-size: 6pt; color: #94a3b8; line-height: 1.6; font-family: 'DejaVu Sans', sans-serif; }
</style>
</head>
<body>

{{-- ── Header kop: logo kiri, nama sekolah kanan ─────────────── --}}
<table class="kop">
    <tr>
        {{-- Kolom logo (hanya tampil jika ada) --}}
        @if($logoBase64)
        <td class="kop-logo">
            <img src="{{ $logoBase64 }}" alt="{{ $namaSekolah }}">
        </td>
        @endif

        {{-- Kolom teks sekolah --}}
        <td class="kop-text">
            @if($namaYayasan)
                <div class="kop-yayasan">{{ $namaYayasan }}</div>
            @endif
            <div class="kop-sekolah">{{ $namaSekolah }}</div>
        </td>
    </tr>
</table>

<div class="divider-double"></div>

{{-- ── Judul ────────────────────────────────────────────────────── --}}
<div class="title-wrap">
    <div class="title">BUKTI PEMBAYARAN SPP</div>
    <div><span class="kode-badge">{{ $pembayaran->kode_bayar }}</span></div>
</div>

<div class="divider"></div>

{{-- ── Info siswa ──────────────────────────────────────────────── --}}
<table class="info">
    <tr>
        <td class="lbl">Nama Siswa</td>
        <td class="sep">:</td>
        <td class="val">{{ $siswa->nama }}</td>
    </tr>
    <tr>
        <td class="lbl">Kelas</td>
        <td class="sep">:</td>
        <td class="val">{{ $namaKelas }}</td>
    </tr>
    <tr>
        <td class="lbl">Tanggal Bayar</td>
        <td class="sep">:</td>
        <td class="val">{{ $pembayaran->tanggal_bayar->isoFormat('D MMMM Y') }}</td>
    </tr>
    <tr>
        <td class="lbl">Periode</td>
        <td class="sep">:</td>
        <td class="val">{{ $bulanList }}</td>
    </tr>
    <tr>
        <td class="lbl">Metode Bayar</td>
        <td class="sep">:</td>
        <td class="val">
            @if(($pembayaran->kredit_digunakan ?? 0) > 0)
                Kredit Rp {{ number_format($pembayaran->kredit_digunakan, 0, ',', '.') }}
                &nbsp;+&nbsp;
                Cash Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}
            @else
                Cash
            @endif
        </td>
    </tr>
</table>

<div class="divider"></div>

{{-- ── Rincian nominal ─────────────────────────────────────────── --}}
<table class="nominal">
    {{-- SPP --}}
    <tr>
        <td class="n-lbl">
            SPP
            @if($pembayaran->jumlah_bulan > 1)
                <span style="font-size:6.5pt; color:#94a3b8;">
                    ({{ $pembayaran->jumlah_bulan }} bln × Rp {{ number_format($pembayaran->nominal_per_bulan, 0, ',', '.') }})
                </span>
            @endif
        </td>
        <td class="n-val">
            Rp {{ number_format($pembayaran->nominal_per_bulan * $pembayaran->jumlah_bulan, 0, ',', '.') }}
        </td>
    </tr>

    {{-- Donatur --}}
    <tr>
        <td class="n-lbl">
            Donatur
            @if($pembayaran->jumlah_bulan > 1)
                <span style="font-size:6.5pt; color:#94a3b8;">
                    ({{ $pembayaran->jumlah_bulan }} bln × Rp {{ number_format($pembayaran->nominal_donator / $pembayaran->jumlah_bulan, 0, ',', '.') }})
                </span>
            @endif
        </td>
        <td class="n-minus">−Rp {{ number_format($pembayaran->nominal_donator, 0, ',', '.') }}</td>
    </tr>

    {{-- Mamin (jika ada) --}}
    @if(($pembayaran->nominal_mamin ?? 0) > 0)
    <tr>
        <td class="n-lbl">
            Mamin
            @if($pembayaran->jumlah_bulan > 1)
                <span style="font-size:6.5pt; color:#94a3b8;">
                    ({{ $pembayaran->jumlah_bulan }} bln × Rp {{ number_format($pembayaran->nominal_mamin / $pembayaran->jumlah_bulan, 0, ',', '.') }})
                </span>
            @endif
        </td>
        <td class="n-plus">+Rp {{ number_format($pembayaran->nominal_mamin, 0, ',', '.') }}</td>
    </tr>
    @endif

    {{-- Kredit (jika ada) --}}
    @if(($pembayaran->kredit_digunakan ?? 0) > 0)
    <tr>
        <td class="n-lbl">Kredit Digunakan</td>
        <td class="n-kredit">−Rp {{ number_format($pembayaran->kredit_digunakan, 0, ',', '.') }}</td>
    </tr>
    @endif

    {{-- Separator + Total --}}
    <tr class="sep-row"><td colspan="2"></td></tr>
    <tr class="total-row">
        <td class="t-lbl">TOTAL DIBAYAR</td>
        <td class="t-val">Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}</td>
    </tr>
</table>

{{-- ── Stempel Lunas ───────────────────────────────────────────── --}}
<div class="lunas-stamp">✓ &nbsp; L U N A S</div>

<div class="divider"></div>

{{-- ── QR Code ─────────────────────────────────────────────────── --}}
<div class="qr-wrap">
    @if($qrBase64)
        <img class="qr" src="{{ $qrBase64 }}" alt="QR Code">
    @endif
    <div class="qr-label">Scan untuk melihat riwayat lengkap</div>
</div>

{{-- ── Footer ──────────────────────────────────────────────────── --}}
<div class="footer">
    Dicetak {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB<br>
    Dokumen ini sah tanpa tanda tangan basah
</div>

</body>
</html>