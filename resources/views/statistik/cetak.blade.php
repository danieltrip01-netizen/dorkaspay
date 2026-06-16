<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Statistik Tutup Buku Tahunan</title>
    <style>
        @page { margin: 22px 28px; }
        body {
            font-family: 'Helvetica', Arial, sans-serif;
            font-size: 9.5px;
            color: #222;
        }

        /* ── Kop ─────────────────────────────────────────────────── */
        .kop { width: 100%; border-bottom: 2.5px solid #1f3a5f; padding-bottom: 8px; margin-bottom: 10px; }
        .kop table { width: 100%; }
        .kop .logo { width: 70px; text-align: center; }
        .kop .logo img { width: 58px; height: 58px; object-fit: contain; }
        .kop .teks { text-align: center; }
        .kop .nama-instansi { font-size: 15px; font-weight: bold; color: #1f3a5f; margin: 0; }
        .kop .nama-yayasan  { font-size: 9px; margin: 2px 0 0 0; }
        .kop .alamat        { font-size: 8px; margin: 2px 0 0 0; color: #555; }

        /* ── Judul ───────────────────────────────────────────────── */
        .judul { text-align: center; margin-bottom: 12px; }
        .judul h2 { margin: 0; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; }
        .judul .sub { font-size: 8.5px; color: #555; margin-top: 3px; }

        /* ── Kartu ───────────────────────────────────────────────── */
        .kartu-tbl { width: 100%; border-collapse: separate; border-spacing: 5px; margin-bottom: 12px; }
        .kartu {
            padding: 6px 10px;
            vertical-align: top;
            border-radius: 3px;
        }
        .kartu.biru   { background: #e8f0fb; border-left: 3px solid #2e6fdb; }
        .kartu.hijau  { background: #e8f7ee; border-left: 3px solid #2e9e5b; }
        .kartu.kuning { background: #fdf6e3; border-left: 3px solid #d4a017; }
        .kartu.navy   { background: #e4eaf3; border-left: 3px solid #1f3a5f; }
        .k-label { font-size: 7px; text-transform: uppercase; color: #666; letter-spacing: .4px; }
        .k-nilai { font-size: 12.5px; font-weight: bold; margin: 2px 0; }
        .kartu.biru   .k-nilai { color: #2e6fdb; }
        .kartu.hijau  .k-nilai { color: #1a7d45; }
        .kartu.kuning .k-nilai { color: #b8860b; }
        .kartu.navy   .k-nilai { color: #1f3a5f; }
        .k-sub { font-size: 7px; color: #888; }

        /* ── Section title ───────────────────────────────────────── */
        h4.stitle {
            background: #1f3a5f;
            color: #fff;
            padding: 4px 8px;
            font-size: 9px;
            margin: 12px 0 0 0;
            text-transform: uppercase;
            letter-spacing: .5px;
        }
        h4.stitle .stitle-sub { font-size: 7.5px; font-weight: normal; opacity: .8; float: right; margin-top: 1px; }

        /* ── Tabel umum ──────────────────────────────────────────── */
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
        table.data th, table.data td { border: 1px solid #d0d0d0; padding: 3px 5px; font-size: 8.5px; }
        table.data th { background: #eef2f7; text-align: center; font-weight: bold; }
        table.data td.r  { text-align: right; }
        table.data td.c  { text-align: center; }
        table.data tfoot td { font-weight: bold; background: #f0f3f7; }
        tr.alt { background: #fafafa; }
        .danger  { color: #c0392b; }
        .success { color: #1a7d45; }
        .muted   { color: #777; }

        /* ── Progress bar ────────────────────────────────────────── */
        .bar-wrap { width: 100%; background: #e0e0e0; border-radius: 4px; height: 7px; overflow: hidden; }
        .bar-fill  { height: 7px; border-radius: 4px; }
        .bar-blue  { background: #2e6fdb; }
        .bar-green { background: #2e9e5b; }
        .bar-warn  { background: #d4a017; }
        .bar-red   { background: #c0392b; }

        /* ── Badge bulan ─────────────────────────────────────────── */
        .bl {
            display: inline-block;
            background: #fde8e8;
            color: #c0392b;
            border-radius: 2px;
            padding: 0 3px;
            font-size: 7px;
            margin: 1px 1px 0 0;
        }

        /* ── Tanda Tangan ────────────────────────────────────────── */
        .ttd { width: 100%; margin-top: 28px; }
        .ttd td { width: 50%; text-align: center; vertical-align: top; font-size: 8.5px; }
        .ttd .ttd-img { height: 48px; }
        .ttd .nama { font-weight: bold; text-decoration: underline; margin-top: 40px; }
        .ttd .nip  { font-size: 7.5px; }

        .page-break { page-break-before: always; }
    </style>
</head>
<body>

{{-- ══ KOP ══════════════════════════════════════════════════════════ --}}
<div class="kop">
    <table>
        <tr>
            <td class="logo">
                @if(!empty($settingData['logo_b64']))
                    <img src="{{ $settingData['logo_b64'] }}" alt="logo">
                @endif
            </td>
            <td class="teks">
                <p class="nama-instansi">{{ $settingData['nama_instansi'] }}</p>
                @if(!empty($settingData['sub_instansi']))
                    <p class="nama-yayasan">{{ $settingData['sub_instansi'] }}</p>
                @endif
                <p class="alamat">
                    {{ $settingData['alamat'] }}
                    @if(!empty($settingData['telepon'])) &middot; Telp. {{ $settingData['telepon'] }} @endif
                </p>
            </td>
            <td class="logo"></td>
        </tr>
    </table>
</div>

{{-- ══ JUDUL ════════════════════════════════════════════════════════ --}}
<div class="judul">
    <h2>Laporan Statistik Tutup Buku Tahunan</h2>
    <div class="sub">
        Tahun Pelajaran {{ $tahunPelajaran->nama }}
        @if(!empty($filter['jenjang'])) &middot; Jenjang {{ $filter['jenjang'] }} @else &middot; Semua Jenjang @endif
        &middot; Dicetak: {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y, HH:mm') }}
    </div>
</div>

{{-- ══ A. KARTU ════════════════════════════════════════════════════ --}}
@php
    $isTK       = ($filter['jenjang'] === 'TK');
    $pendapatan = $grandTotal['total_spp'] - $grandTotal['total_donator'];
    if ($isTK) $pendapatan += $grandTotal['total_mamin'];
@endphp

<table class="kartu-tbl">
    <tr>
        {{-- 1. SPP --}}
        <td class="kartu biru">
            <div class="k-label">Total SPP Terkumpul</div>
            <div class="k-nilai">Rp {{ number_format($grandTotal['total_spp'], 0, ',', '.') }}</div>
            <div class="k-sub">{{ $grandTotal['total_transaksi'] }} transaksi &middot; {{ $totalSiswaAktif }} siswa aktif</div>
        </td>

        {{-- 2. Mamin — hanya TK --}}
        @if($isTK)
        <td class="kartu hijau">
            <div class="k-label">Total Mamin</div>
            <div class="k-nilai">Rp {{ number_format($grandTotal['total_mamin'], 0, ',', '.') }}</div>
            <div class="k-sub">Uang makan &amp; minum</div>
        </td>
        @endif

        {{-- 3. Donatur --}}
        <td class="kartu kuning">
            <div class="k-label">Total Donatur</div>
            <div class="k-nilai">Rp {{ number_format($grandTotal['total_donator'], 0, ',', '.') }}</div>
            <div class="k-sub">Potongan dari donatur</div>
        </td>

        {{-- 4. Pendapatan --}}
        <td class="kartu navy">
            <div class="k-label">Total Pendapatan</div>
            <div class="k-nilai">Rp {{ number_format($pendapatan, 0, ',', '.') }}</div>
            <div class="k-sub">SPP − Donatur{{ $isTK ? ' + Mamin' : '' }}</div>
        </td>
    </tr>
</table>

{{-- ══ B. REKAP SETORAN (TARGET vs REALISASI) ════════════════════════ --}}
<h4 class="stitle">
    Rekap Setoran — {{ !empty($filter['jenjang']) ? 'per Kelas ('.$filter['jenjang'].')' : 'per Jenjang' }}
    <span class="stitle-sub">Target = Σ tagihan tiap siswa × bulan aktif</span>
</h4>
<table class="data">
    <thead>
        <tr>
            <th>{{ !empty($filter['jenjang']) ? 'Kelas' : 'Jenjang' }}</th>
            <th>Siswa</th>
            <th>Target</th>
            <th>Realisasi</th>
            <th>Selisih</th>
            <th style="width:100px">Progres</th>
        </tr>
    </thead>
    <tbody>
        @php $ttlTarget = 0; $ttlReal = 0; $no = 0; @endphp
        @forelse($rekapSetoran as $label => $row)
            @php
                $pct      = $row['target'] > 0 ? min(100, round($row['realisasi'] / $row['target'] * 100)) : 100;
                $sel      = $row['selisih'];
                $barCls   = $pct >= 100 ? 'bar-green' : ($pct >= 75 ? 'bar-blue' : ($pct >= 50 ? 'bar-warn' : 'bar-red'));
                $ttlTarget += $row['target'];
                $ttlReal   += $row['realisasi'];
                $no++;
            @endphp
            <tr class="{{ $no % 2 === 0 ? 'alt' : '' }}">
                <td><strong>{{ $label }}</strong></td>
                <td class="c">{{ $row['jumlah_siswa'] }}</td>
                <td class="r">{{ number_format($row['target'], 0, ',', '.') }}</td>
                <td class="r"><strong>{{ number_format($row['realisasi'], 0, ',', '.') }}</strong></td>
                <td class="r {{ $sel >= 0 ? 'success' : 'danger' }}">
                    <strong>{{ $sel >= 0 ? '+' : '' }}{{ number_format($sel, 0, ',', '.') }}</strong>
                </td>
                <td>
                    <table style="width:100%;"><tr>
                        <td style="width:78%; padding:0; border:none; vertical-align:middle;">
                            <div class="bar-wrap"><div class="bar-fill {{ $barCls }}" style="width:{{ $pct }}%;"></div></div>
                        </td>
                        <td style="width:22%; padding:0 0 0 3px; border:none; font-size:8px; {{ $pct>=100?'color:#1a7d45;font-weight:bold;':'' }}">{{ $pct }}%</td>
                    </tr></table>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="c muted">Belum ada data.</td></tr>
        @endforelse
    </tbody>
    @if(count($rekapSetoran) > 0)
    @php
        $ttlPct = $ttlTarget > 0 ? min(100, round($ttlReal / $ttlTarget * 100)) : 0;
        $ttlSel = $ttlReal - $ttlTarget;
        $ttlBarCls = $ttlPct >= 100 ? 'bar-green' : ($ttlPct >= 75 ? 'bar-blue' : ($ttlPct >= 50 ? 'bar-warn' : 'bar-red'));
    @endphp
    <tfoot>
        <tr>
            <td><strong>Total</strong></td>
            <td class="c">{{ array_sum(array_column($rekapSetoran, 'jumlah_siswa')) }}</td>
            <td class="r">{{ number_format($ttlTarget, 0, ',', '.') }}</td>
            <td class="r">{{ number_format($ttlReal, 0, ',', '.') }}</td>
            <td class="r {{ $ttlSel >= 0 ? 'success' : 'danger' }}">
                {{ $ttlSel >= 0 ? '+' : '' }}{{ number_format($ttlSel, 0, ',', '.') }}
            </td>
            <td>
                <table style="width:100%;"><tr>
                    <td style="width:78%; padding:0; border:none; vertical-align:middle;">
                        <div class="bar-wrap"><div class="bar-fill {{ $ttlBarCls }}" style="width:{{ $ttlPct }}%;"></div></div>
                    </td>
                    <td style="width:22%; padding:0 0 0 3px; border:none; font-size:8px;">{{ $ttlPct }}%</td>
                </tr></table>
            </td>
        </tr>
    </tfoot>
    @endif
</table>

{{-- ══ C. REKAP PER KELAS ══════════════════════════════════════════ --}}
<h4 class="stitle">
    Rekap per {{ !empty($filter['jenjang']) ? 'Kelas — '.$filter['jenjang'] : 'Jenjang' }} — Total 1 Tahun
</h4>
<table class="data">
    <thead>
        <tr>
            <th>{{ !empty($filter['jenjang']) ? 'Kelas' : 'Jenjang' }}</th>
            <th>Siswa</th>
            <th>Transaksi</th>
            <th>SPP</th>
            @if($isTK)<th>Mamin</th>@endif
            <th>Donatur</th>
            <th>Kredit Dipakai</th>
            <th>Total Diterima</th>
        </tr>
    </thead>
    <tbody>
        @php $no = 0; @endphp
        @forelse($rekapJenjang as $label => $row)
            @php $no++; @endphp
            <tr class="{{ $no % 2 === 0 ? 'alt' : '' }}">
                <td><strong>{{ $label }}</strong></td>
                <td class="c">{{ $row['jumlah_siswa'] }}</td>
                <td class="c">{{ $row['jumlah_transaksi'] }}</td>
                <td class="r">{{ number_format($row['total_spp'], 0, ',', '.') }}</td>
                @if($isTK)<td class="r">{{ number_format($row['total_mamin'], 0, ',', '.') }}</td>@endif
                <td class="r danger">{{ number_format($row['total_donator'], 0, ',', '.') }}</td>
                <td class="r muted">{{ number_format($row['kredit_digunakan'], 0, ',', '.') }}</td>
                <td class="r"><strong>{{ number_format($row['total_bayar'], 0, ',', '.') }}</strong></td>
            </tr>
        @empty
            <tr><td colspan="{{ $isTK ? 8 : 7 }}" class="c muted">Belum ada data.</td></tr>
        @endforelse
    </tbody>
    @if($rekapJenjang->isNotEmpty())
    <tfoot>
        <tr>
            <td>Total</td>
            <td class="c">{{ $rekapJenjang->sum('jumlah_siswa') }}</td>
            <td class="c">{{ $grandTotal['total_transaksi'] }}</td>
            <td class="r">{{ number_format($grandTotal['total_spp'], 0, ',', '.') }}</td>
            @if($isTK)<td class="r">{{ number_format($grandTotal['total_mamin'], 0, ',', '.') }}</td>@endif
            <td class="r danger">{{ number_format($grandTotal['total_donator'], 0, ',', '.') }}</td>
            <td class="r muted">{{ number_format($grandTotal['kredit_digunakan'], 0, ',', '.') }}</td>
            <td class="r">{{ number_format($grandTotal['total_bayar'], 0, ',', '.') }}</td>
        </tr>
    </tfoot>
    @endif
</table>

{{-- ══ D. DAFTAR SISWA MENUNGGAK ══════════════════════════════════ --}}
<div class="page-break"></div>

<h4 class="stitle">
    Daftar Siswa Menunggak — {{ $tahunPelajaran->nama }}
    <span class="stitle-sub">
        {{ $tunggakan['jumlah_siswa'] }} siswa &middot;
        Total: Rp {{ number_format($tunggakan['total'], 0, ',', '.') }}
    </span>
</h4>
<table class="data">
    <thead>
        <tr>
            <th style="width:24px">No</th>
            <th style="width:52px">ID Siswa</th>
            <th>Nama</th>
            @if(empty($filter['jenjang']))<th style="width:34px">Jenjang</th>@endif
            <th style="width:48px">Kelas</th>
            <th style="width:32px">Bulan</th>
            <th>Bulan Belum Dibayar</th>
            <th style="width:80px">Nominal</th>
        </tr>
    </thead>
    <tbody>
        @forelse($tunggakan['list'] as $i => $row)
            <tr class="{{ $i % 2 !== 0 ? 'alt' : '' }}">
                <td class="c muted">{{ $i + 1 }}</td>
                <td class="c muted">{{ $row['id_siswa'] }}</td>
                <td><strong>{{ $row['nama'] }}</strong></td>
                @if(empty($filter['jenjang']))<td class="c">{{ $row['jenjang'] }}</td>@endif
                <td class="c">{{ $row['kelas'] }}</td>
                <td class="c danger"><strong>{{ $row['jumlah_bulan'] }}</strong></td>
                <td>
                    @foreach($row['bulan_list'] as $bl)
                        <span class="bl">{{ $bl }}</span>
                    @endforeach
                </td>
                <td class="r danger"><strong>{{ number_format($row['nominal'], 0, ',', '.') }}</strong></td>
            </tr>
        @empty
            <tr>
                <td colspan="{{ empty($filter['jenjang']) ? 8 : 7 }}" class="c success" style="padding:8px;">
                    ✓ Semua siswa aktif sudah lunas untuk tahun pelajaran ini.
                </td>
            </tr>
        @endforelse
    </tbody>
    @if(!empty($tunggakan['list']))
    <tfoot>
        <tr>
            <td colspan="{{ empty($filter['jenjang']) ? 7 : 6 }}" class="r">Total Tunggakan</td>
            <td class="r danger">{{ number_format($tunggakan['total'], 0, ',', '.') }}</td>
        </tr>
    </tfoot>
    @endif
</table>

{{-- ══ TANDA TANGAN ═════════════════════════════════════════════════ --}}
<table class="ttd">
    <tr>
        <td>
            {{ $settingData['kota'] }}, {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}<br>
            {{ $settingData['ttd_kiri_jabatan'] }}
            @if(!empty($settingData['ttd_kiri_b64']))
                <br><img class="ttd-img" src="{{ $settingData['ttd_kiri_b64'] }}" alt="ttd">
            @endif
            <div class="nama">{{ $settingData['ttd_kiri_nama'] ?: '____________________' }}</div>
            @if(!empty($settingData['ttd_kiri_nip']))
                <div class="nip">NIP/NIK: {{ $settingData['ttd_kiri_nip'] }}</div>
            @endif
        </td>
        <td>
            &nbsp;<br>
            {{ $settingData['ttd_kanan_jabatan'] }}
            <div class="nama">{{ $settingData['ttd_kanan_nama'] ?: '____________________' }}</div>
        </td>
    </tr>
</table>

</body>
</html>