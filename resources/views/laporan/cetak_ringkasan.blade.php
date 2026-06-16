{{-- resources/views/laporan/cetak_ringkasan.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Akhir Tahun — {{ $tahunLabel }}</title>
    <style>
        * {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 1.8cm 2cm 1.6cm 2cm;
            color: #1e293b;
            background: #fff;
            font-size: 9.5pt;
            line-height: 1.4;
        }

        /* ══ KOP ══════════════════════════════════════════════════════════════ */
        .kop { width: 100%; border-collapse: collapse; }
        .kop td { vertical-align: middle; padding: 0; border: none; }
        .kop .logo-cell { width: 68px; padding-right: 12px; }
        .logo-box {
            width: 60px; height: 60px; text-align: center;
            color: #fff; font-size: 24pt; font-weight: bold; padding-top: 10px;
        }
        .nama-yayasan {
            font-size: 8.5pt; color: #64748b; margin-bottom: 2px;
            text-transform: uppercase; letter-spacing: .3px;
        }
        .nama-sekolah {
            font-size: 15pt; font-weight: bold;
            text-transform: uppercase; letter-spacing: .5px; line-height: 1.15;
        }
        .alamat { font-size: 8.5pt; color: #475569; margin-top: 3px; }
        .kop-line-thick { height: 3px; margin-top: 8px; }
        .kop-line-thin  { height: 1px; margin-top: 2px; margin-bottom: 8px; }

        /* ══ JUDUL ════════════════════════════════════════════════════════════ */
        .judul { text-align: center; margin: 6px 0 4px; }
        .judul .utama {
            font-size: 13pt; font-weight: bold;
            text-transform: uppercase; letter-spacing: 1.5px;
        }
        .judul .sub-judul { font-size: 9.5pt; color: #475569; margin-top: 3px; }

        /* ══ META ════════════════════════════════════════════════════════════ */
        .meta-box {
            width: 100%; border-collapse: collapse;
            margin: 8px 0 10px;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
        }
        .meta-box td { font-size: 8pt; padding: 3px 6px; color: #475569; vertical-align: top; border: none; }
        .meta-label { font-weight: bold; color: #334155; width: 100px; white-space: nowrap; }
        .meta-sep   { width: 8px; }
        .meta-val   { color: #1e293b; }

        /* ══ SECTION TITLE ════════════════════════════════════════════════════ */
        .sec-title {
            font-size: 8.5pt; font-weight: bold;
            text-transform: uppercase; letter-spacing: .8px;
            padding-left: 7px; margin: 10px 0 5px;
        }

        /* ══ BADGE ════════════════════════════════════════════════════════════ */
        .bdg { padding: 1px 5px; font-size: 7.5pt; font-weight: bold; }
        .bdg-tk  { background:#fce7f3; color:#be185d; border:1px solid #f9a8d4; }
        .bdg-sd  { background:#dbeafe; color:#1d4ed8; border:1px solid #93c5fd; }
        .bdg-smp { background:#d1fae5; color:#065f46; border:1px solid #6ee7b7; }

        /* ══ TABEL UMUM ═══════════════════════════════════════════════════════ */
        table.data {
            width: 100%; border-collapse: collapse; margin-bottom: 6px;
        }
        table.data th {
            color: #fff; padding: 5px 6px; font-size: 8pt;
            font-weight: bold; text-align: left;
        }
        table.data th.r { text-align: right; }
        table.data th.c { text-align: center; }
        table.data td {
            padding: 4px 6px; font-size: 8.5pt;
            border-bottom: .5px solid #e2e8f0; color: #334155;
        }
        table.data td.r   { text-align: right; }
        table.data td.c   { text-align: center; }
        table.data td.bold { font-weight: bold; }
        table.data tbody tr:nth-child(even) td { background: #f8fafc; }
        table.data tfoot td {
            font-weight: bold; font-size: 8pt; padding: 4px 6px;
            background: #f1f5f9; border-top: 1px solid #cbd5e1; color: #1e293b;
        }
        table.data tfoot td.r { text-align: right; }

        /* ══ LAYOUT TABLE (pengganti display:table — DomPDF safe) ════════════ */
        table.layout { width: 100%; border-collapse: collapse; }
        table.layout td { vertical-align: top; border: none; padding: 0; }

        /* ══ TARGET CARD ══════════════════════════════════════════════════════ */
        .target-card {
            border: 1px solid #e2e8f0;
            border-top: 3px solid #1d4ed8;
            padding: 6px 8px;
            margin-bottom: 5px;
            background: #fff;
        }
        .target-card .head { overflow: hidden; margin-bottom: 4px; }
        .target-card .head .left  { float: left; }
        .target-card .head .right { float: right; font-size: 7.5pt; color: #64748b; }
        table.mini { width: 100%; font-size: 8pt; border-collapse: collapse; }
        table.mini td { padding: 2px 0; border: none; color: #334155; }
        table.mini td.val { text-align: right; }
        table.mini tr.line-top td {
            border-top: 1px solid #e2e8f0; padding-top: 3px; margin-top: 2px;
        }
        .fw-bold { font-weight: bold; }

        /* ══ PROGRESS ════════════════════════════════════════════════════════ */
        .progress-track {
            background: #e2e8f0; height: 5px; width: 100%; margin-top: 4px;
        }
        .progress-fill { height: 5px; }
        .pct-label { font-size: 7pt; text-align: right; margin-top: 1px; color: #6b7280; }

        /* ══ GRAND BAR ════════════════════════════════════════════════════════ */
        .grand-bar {
            background: #eff6ff; border: 1px solid #93c5fd;
            padding: 0; margin-bottom: 8px;
        }
        .grand-bar table { width: 100%; border-collapse: collapse; }
        .grand-bar table td {
            text-align: center; padding: 6px 8px; border: none;
            border-right: 1px solid #bfdbfe;
        }
        .grand-bar table td:last-child { border-right: none; }
        .grand-bar .lbl { font-size: 7.5pt; color: #475569; margin-bottom: 2px; }
        .grand-bar .val { font-size: 10.5pt; font-weight: bold; }

        /* ══ CHIP BULAN BELUM BAYAR ═══════════════════════════════════════════ */
        .chip {
            display: inline-block;
            background: #fee2e2; border: 1px solid #fecaca;
            color: #b91c1c; font-size: 7pt;
            padding: 0 4px; margin: 0 1px 1px 0;
        }

        /* ══ TANDA TANGAN ═════════════════════════════════════════════════════ */
        .ttd { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .ttd td {
            width: 50%; text-align: center; vertical-align: top;
            padding: 0 20px; font-size: 9.5pt; color: #334155; border: none;
        }
        .ttd .role  { font-size: 9.5pt; margin-bottom: 2px; }
        .ttd .spacer { height: 48px; }
        .ttd .garis {
            padding-top: 3px; font-size: 9.5pt;
            font-weight: bold; color: #1e293b;
        }
        .ttd .jabatan { font-size: 8pt; color: #64748b; margin-top: 1px; }

        /* ══ PAGE FOOTER ══════════════════════════════════════════════════════ */
        .pfooter {
            position: fixed; bottom: 0.5cm; left: 2cm; right: 2cm;
            border-top: .5px solid #e2e8f0; padding-top: 4px;
        }
        .pfooter table { width: 100%; border-collapse: collapse; }
        .pfooter td    { font-size: 7.5pt; color: #94a3b8; border: none; }
        .pfooter td.r  { text-align: right; }

        /* ══ MISC ═════════════════════════════════════════════════════════════ */
        .text-success { color: #059669; }
        .text-danger  { color: #dc2626; }
        .text-muted   { color: #6b7280; }
        .text-primary { color: #1d4ed8; }
        .page-break   { page-break-after: always; }

        @page { size: 935.43pt 609.45pt; margin: 1.8cm 2cm 1.6cm 2cm; }
    </style>
</head>
<body>

@php
    $sd          = $settingData;
    $namaInstansi= $sd['nama_instansi'] ?? 'Sekolah Kristen Dorkas';
    $kota        = $sd['kota'] ?? '';
    $logoB64     = $sd['logo_b64'] ?? null;
    $ttdKiri     = $sd['ttd_kiri_jabatan'] ?? '';
    $ttdKiriNama = $sd['ttd_kiri_nama']    ?? '';
    $ttdKiriNip  = $sd['ttd_kiri_nip']     ?? '';
    $ttdKiriB64  = $sd['ttd_kiri_b64']     ?? null;
    $ttdKanan    = $sd['ttd_kanan_jabatan'] ?? '';
    $ttdKananNama= $sd['ttd_kanan_nama']   ?? '';
    $ttdKananB64 = $sd['ttd_kanan_b64']    ?? null;

    $pal = ['primary'=>'#1d4ed8','border'=>'#93c5fd','header_bg'=>'#1e3a8a'];

    $jStyle = [
        'TK'  => ['color'=>'#be185d','bg'=>'#fce7f3','border'=>'#f9a8d4','top'=>'#ec4899'],
        'SD'  => ['color'=>'#1d4ed8','bg'=>'#dbeafe','border'=>'#93c5fd','top'=>'#3b82f6'],
        'SMP' => ['color'=>'#065f46','bg'=>'#d1fae5','border'=>'#6ee7b7','top'=>'#10b981'],
    ];
    $namaBulanId = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

    $target         = $ringkasan['target']         ?? [];
    $setoranRekap   = $ringkasan['setoran']        ?? collect();
    $targetPerKelas = $ringkasan['targetPerKelas'] ?? [];
    $belumLunas     = $ringkasan['belumLunas']     ?? collect();

    $grandTarget    = collect($target)->sum('target_spp_bersih');
    $grandRealisasi = collect($target)->sum('realisasi');
    $grandSelisih   = $grandTarget - $grandRealisasi;
    $pctGlobal      = $grandTarget > 0 ? min(100, round($grandRealisasi / $grandTarget * 100, 1)) : 0;

    $pctColor = fn($pct) => $pct >= 100 ? '#16a34a' : ($pct >= 60 ? '#f59e0b' : '#dc2626');

    $noDoc = 'RKP/' . (!empty($filter['jenjang']) ? $filter['jenjang'] : 'YYS') . '/' . date('Y') . '/' . date('md');
@endphp

{{-- ══ KOP ══════════════════════════════════════════════════════════════════ --}}
<table class="kop" cellpadding="0" cellspacing="0">
    <tr>
        <td class="logo-cell">
            @if ($logoB64)
                <img src="{{ $logoB64 }}" style="width:60px;height:60px;object-fit:contain" alt="logo">
            @else
                <div class="logo-box" style="background:{{ $pal['header_bg'] }}">&#10013;</div>
            @endif
        </td>
        <td>
            @if (!empty($sd['nama_yayasan']))
                <div class="nama-yayasan">{{ $sd['nama_yayasan'] }}</div>
            @endif
            <div class="nama-sekolah" style="color:{{ $pal['primary'] }}">{{ $namaInstansi }}</div>
            <div class="alamat">
                {{ $sd['alamat'] ?? '' }}
                @if (!empty($sd['telepon'])) &nbsp;|&nbsp; Telp: {{ $sd['telepon'] }} @endif
            </div>
        </td>
    </tr>
</table>
<div class="kop-line-thick" style="background:{{ $pal['primary'] }}"></div>
<div class="kop-line-thin"  style="background:{{ $pal['border'] }}"></div>

{{-- ══ JUDUL ══════════════════════════════════════════════════════════════ --}}
<div class="judul">
    <div class="utama" style="color:{{ $pal['primary'] }}">Laporan Akhir Tahun</div>
    <div class="sub-judul">Tahun Pelajaran: <strong>{{ $tahunLabel }}</strong></div>
</div>

{{-- ══ META ════════════════════════════════════════════════════════════════ --}}
<table class="meta-box" cellpadding="0" cellspacing="0">
    <tr>
        <td style="width:50%">
            <table cellpadding="0" cellspacing="0">
                <tr>
                    <td class="meta-label">No. Dokumen</td>
                    <td class="meta-sep">:</td>
                    <td class="meta-val" style="font-weight:bold;color:{{ $pal['primary'] }}">{{ $noDoc }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Dicetak</td>
                    <td class="meta-sep">:</td>
                    <td class="meta-val">{{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }}</td>
                </tr>
            </table>
        </td>
        <td style="width:50%;text-align:right">
            @if (!empty($filter['jenjang']))
                <span class="bdg bdg-{{ strtolower($filter['jenjang']) }}">{{ $filter['jenjang'] }}</span>
            @endif
        </td>
    </tr>
</table>

{{-- ═══ SECTION 1: TARGET PEMASUKAN ══════════════════════════════════════ --}}
<div class="sec-title" style="border-left:3px solid {{ $pal['primary'] }};color:{{ $pal['primary'] }}">
    1. Target Pemasukan
</div>

@if (empty($target))
    <p style="color:#9ca3af;font-size:8pt;padding:8px 0">Belum ada data siswa aktif.</p>
@else
    @php
        $jjAda    = collect(['TK','SD','SMP'])->filter(fn($jj) => isset($target[$jj]));
        $isSingle = $jjAda->count() === 1;
    @endphp

    @if ($isSingle)
        @php
            $jj  = $jjAda->first();
            $t   = $target[$jj];
            $js  = $jStyle[$jj];
            $pct = $t['target_spp_bersih'] > 0
                   ? min(100, round($t['realisasi'] / $t['target_spp_bersih'] * 100, 1)) : 0;
            $selisih = $t['target_spp_bersih'] - $t['realisasi'];
        @endphp
        <div class="target-card" style="border-top-color:{{ $js['top'] }}">
            <div class="head">
                <div class="left"><span class="bdg bdg-{{ strtolower($jj) }}">{{ $jj }}</span></div>
                <div class="right">{{ $t['jumlah_siswa'] }} siswa aktif</div>
            </div>
            <table class="layout">
                <tr>
                    <td width="55%" style="padding-right:14px;vertical-align:top">
                        <table class="mini">
                            <tr><td>SPP Penuh</td><td class="val">Rp {{ number_format($t['target_spp_penuh'],0,',','.') }}</td></tr>
                            <tr><td>Donatur</td><td class="val text-danger">&minus; Rp {{ number_format($t['target_donatur'],0,',','.') }}</td></tr>
                            @if ($jj === 'TK' || (empty($filter['jenjang']) && ($t['target_mamin']??0) > 0))
                            <tr><td>Mamin</td><td class="val text-primary">+ Rp {{ number_format($t['target_mamin'],0,',','.') }}</td></tr>
                            @endif
                            <tr class="line-top">
                                <td class="fw-bold">Target Bersih</td>
                                <td class="val fw-bold" style="color:{{ $js['color'] }}">Rp {{ number_format($t['target_spp_bersih'],0,',','.') }}</td>
                            </tr>
                            <tr><td>Realisasi</td><td class="val fw-bold text-success">Rp {{ number_format($t['realisasi'],0,',','.') }}</td></tr>
                            <tr>
                                <td>Selisih</td>
                                <td class="val fw-bold {{ $selisih<=0?'text-success':'text-danger' }}">
                                    {{ $selisih<=0?'+':'-' }} Rp {{ number_format(abs($selisih),0,',','.') }}
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td width="45%" style="padding-left:14px;vertical-align:middle;text-align:center;border-left:1px solid #e2e8f0">
                        <div style="font-size:22pt;font-weight:bold;color:{{ $pctColor($pct) }}">{{ $pct }}%</div>
                        <div class="progress-track"><div class="progress-fill" style="width:{{ $pct }}%;background:{{ $pctColor($pct) }}"></div></div>
                        <div class="pct-label" style="text-align:center;margin-top:4px">Pencapaian Target</div>
                    </td>
                </tr>
            </table>
        </div>
    @else
        <table class="layout">
            <tr>
                @foreach ($jjAda as $idx => $jj)
                    @php
                        $t   = $target[$jj];
                        $js  = $jStyle[$jj];
                        $pct = $t['target_spp_bersih'] > 0
                               ? min(100, round($t['realisasi'] / $t['target_spp_bersih'] * 100, 1)) : 0;
                        $selisih  = $t['target_spp_bersih'] - $t['realisasi'];
                        $colW     = $jjAda->count() === 2 ? '50%' : '33.33%';
                        $padLeft  = $idx > 0 ? 'padding-left:6px;' : '';
                        $padRight = $idx < $jjAda->count()-1 ? 'padding-right:6px;' : '';
                    @endphp
                    <td width="{{ $colW }}" style="{{ $padLeft }}{{ $padRight }}vertical-align:top">
                        <div class="target-card" style="border-top-color:{{ $js['top'] }}">
                            <div class="head">
                                <div class="left"><span class="bdg bdg-{{ strtolower($jj) }}">{{ $jj }}</span></div>
                                <div class="right">{{ $t['jumlah_siswa'] }} siswa aktif</div>
                            </div>
                            <table class="mini">
                                <tr><td>SPP Penuh</td><td class="val">Rp {{ number_format($t['target_spp_penuh'],0,',','.') }}</td></tr>
                                <tr><td>Donatur</td><td class="val text-danger">&minus; Rp {{ number_format($t['target_donatur'],0,',','.') }}</td></tr>
                                @if ($jj === 'TK' || (empty($filter['jenjang']) && ($t['target_mamin']??0) > 0))
                                <tr><td>Mamin</td><td class="val text-primary">+ Rp {{ number_format($t['target_mamin'],0,',','.') }}</td></tr>
                                @endif
                                <tr class="line-top">
                                    <td class="fw-bold">Target Bersih</td>
                                    <td class="val fw-bold" style="color:{{ $js['color'] }}">Rp {{ number_format($t['target_spp_bersih'],0,',','.') }}</td>
                                </tr>
                                <tr><td>Realisasi</td><td class="val fw-bold text-success">Rp {{ number_format($t['realisasi'],0,',','.') }}</td></tr>
                                <tr>
                                    <td>Selisih</td>
                                    <td class="val fw-bold {{ $selisih<=0?'text-success':'text-danger' }}">
                                        {{ $selisih<=0?'+':'-' }} Rp {{ number_format(abs($selisih),0,',','.') }}
                                    </td>
                                </tr>
                            </table>
                            <div class="progress-track"><div class="progress-fill" style="width:{{ $pct }}%;background:{{ $pctColor($pct) }}"></div></div>
                            <div class="pct-label">Pencapaian: {{ $pct }}%</div>
                        </div>
                    </td>
                @endforeach
            </tr>
        </table>
    @endif

    {{-- Grand Bar --}}
    <div class="grand-bar">
        <table cellpadding="0" cellspacing="0">
            <tr>
                <td width="33.33%">
                    <div class="lbl">Grand Target</div>
                    <div class="val" style="color:{{ $pal['primary'] }}">Rp {{ number_format($grandTarget,0,',','.') }}</div>
                </td>
                <td width="33.33%">
                    <div class="lbl">Total Realisasi</div>
                    <div class="val text-success">Rp {{ number_format($grandRealisasi,0,',','.') }}</div>
                </td>
                <td width="33.33%">
                    <div class="lbl">Sisa &mdash; {{ $pctGlobal }}% tercapai</div>
                    <div class="val {{ $grandSelisih<=0?'text-success':'text-danger' }}">
                        Rp {{ number_format(abs($grandSelisih),0,',','.') }}
                    </div>
                </td>
            </tr>
        </table>
    </div>
@endif

{{-- ═══ SECTION 2: REKAP SETORAN ══════════════════════════════════════════ --}}
<div class="sec-title" style="border-left:3px solid {{ $pal['primary'] }};color:{{ $pal['primary'] }}">
    2. Rekap Setoran ({{ $setoranRekap->count() }})
</div>

@if ($setoranRekap->isEmpty())
    <p style="color:#9ca3af;font-size:8pt;padding:8px 0">Belum ada setoran.</p>
@else
    @php
        $kolomKelas    = $kelasOptions;
        $grandPerKelas = array_fill_keys($kolomKelas, 0);
        $grandTotal    = 0;
    @endphp
    <table class="data" cellpadding="0" cellspacing="0">
        <thead>
            <tr style="background:{{ $pal['header_bg'] }}">
                <th style="width:60px">Tanggal</th>
                <th style="width:80px">Kode</th>
                @foreach ($kolomKelas as $kls)
                    <th class="r">{{ $kls }}</th>
                @endforeach
                <th class="r" style="width:80px">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($setoranRekap as $s)
                <tr>
                    <td class="c" style="color:#94a3b8">{{ $s['tanggal']->format('d/m/Y') }}</td>
                    <td>{{ $s['kode'] }}</td>
                    @foreach ($kolomKelas as $kls)
                        @php $nominalKls = $s['per_kelas'][$kls]['nominal'] ?? 0; $grandPerKelas[$kls] += $nominalKls; @endphp
                        <td class="r">{{ $nominalKls > 0 ? number_format($nominalKls,0,',','.') : '&mdash;' }}</td>
                    @endforeach
                    @php $grandTotal += $s['total_keseluruhan']; @endphp
                    <td class="r bold text-success">{{ number_format($s['total_keseluruhan'],0,',','.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2">GRAND TOTAL</td>
                @foreach ($kolomKelas as $kls)
                    <td class="r">{{ $grandPerKelas[$kls] > 0 ? number_format($grandPerKelas[$kls],0,',','.') : '&mdash;' }}</td>
                @endforeach
                <td class="r" style="color:{{ $pal['primary'] }}">{{ number_format($grandTotal,0,',','.') }}</td>
            </tr>
        </tfoot>
    </table>
@endif

{{-- ═══ SECTION 3 & 4 (halaman baru) ═════════════════════════════════════ --}}
<div class="page-break"></div>

{{-- ═══ SECTION 3: TARGET PER KELAS ══════════════════════════════════════ --}}
<div class="sec-title" style="border-left:3px solid {{ $pal['primary'] }};color:{{ $pal['primary'] }}">
    3. Target per Kelas
</div>

@if (empty($targetPerKelas))
    <p style="color:#9ca3af;font-size:8pt;padding:8px 0">Belum ada data.</p>
@else
    <table class="data" cellpadding="0" cellspacing="0">
        <thead>
            <tr style="background:{{ $pal['header_bg'] }}">
                @if (empty($filter['jenjang']))<th style="width:50px">Jenjang</th>@endif
                <th style="width:70px">Kelas</th>
                <th style="width:45px" class="c">Siswa</th>
                <th class="r">Target</th>
                <th class="r">Realisasi</th>
                <th class="r">Selisih</th>
                <th style="width:100px">Progress</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($targetPerKelas as $tk)
                @php
                    $pctK     = $tk['target'] > 0 ? min(100, round($tk['realisasi'] / $tk['target'] * 100, 1)) : 0;
                    $selisihK = $tk['target'] - $tk['realisasi'];
                    $jsK      = $jStyle[$tk['jenjang']] ?? ['color'=>'#64748b','bg'=>'#f1f5f9','border'=>'#e2e8f0','top'=>'#94a3b8'];
                @endphp
                <tr>
                    @if (empty($filter['jenjang']))
                        <td class="c"><span class="bdg bdg-{{ strtolower($tk['jenjang']) }}">{{ $tk['jenjang'] }}</span></td>
                    @endif
                    <td class="bold" style="border-left:3px solid {{ $jsK['top'] }}">Kelas {{ $tk['kelas'] }}</td>
                    <td class="c" style="color:#64748b">{{ $tk['jumlah_siswa'] }}</td>
                    <td class="r">Rp {{ number_format($tk['target'],0,',','.') }}</td>
                    <td class="r text-success bold">Rp {{ number_format($tk['realisasi'],0,',','.') }}</td>
                    <td class="r bold {{ $selisihK<=0?'text-success':'text-danger' }}">
                        {{ $selisihK<=0?'+':'-' }} Rp {{ number_format(abs($selisihK),0,',','.') }}
                    </td>
                    <td>
                        <div class="progress-track"><div class="progress-fill" style="width:{{ $pctK }}%;background:{{ $pctColor($pctK) }}"></div></div>
                        <div class="pct-label">{{ $pctK }}%</div>
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            @php $sumTarget = collect($targetPerKelas)->sum('target'); $sumReal = collect($targetPerKelas)->sum('realisasi'); $sumSel = $sumTarget - $sumReal; @endphp
            <tr>
                @if (empty($filter['jenjang']))<td></td>@endif
                <td>TOTAL</td>
                <td class="c">{{ collect($targetPerKelas)->sum('jumlah_siswa') }}</td>
                <td class="r">Rp {{ number_format($sumTarget,0,',','.') }}</td>
                <td class="r text-success">Rp {{ number_format($sumReal,0,',','.') }}</td>
                <td class="r {{ $sumSel<=0?'text-success':'text-danger' }}">{{ $sumSel<=0?'+':'-' }} Rp {{ number_format(abs($sumSel),0,',','.') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>
@endif

{{-- ═══ SECTION 4: SISWA BELUM LUNAS ══════════════════════════════════════ --}}
<div class="sec-title" style="border-left:3px solid #dc2626;color:#dc2626;margin-top:10px">
    4. Siswa Belum Lunas ({{ $belumLunas->count() }})
    @if ($belumLunas->isNotEmpty())
        &mdash; Total Tunggakan:
        <strong>Rp {{ number_format($belumLunas->sum('net_tagihan'),0,',','.') }}</strong>
    @endif
</div>

@if ($belumLunas->isEmpty())
    <p style="color:#9ca3af;font-size:8pt;padding:8px 0">Semua siswa sudah lunas.</p>
@else
    <table class="data" cellpadding="0" cellspacing="0">
        <thead>
            <tr style="background:#7f1d1d">
                <th style="width:22px" class="c">No</th>
                <th>Siswa</th>
                @if (empty($filter['jenjang']))<th style="width:50px" class="c">Jenjang</th>@endif
                <th style="width:55px" class="c">Kelas</th>
                <th>Bulan Belum Bayar</th>
                <th class="r" style="width:78px">Tagihan/Bln</th>
                <th class="r" style="width:82px">Tunggakan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($belumLunas as $idx => $bl)
                @php $jsB = $jStyle[$bl['jenjang']] ?? ['color'=>'#64748b','bg'=>'#f1f5f9','border'=>'#e2e8f0','top'=>'#94a3b8']; @endphp
                <tr>
                    <td class="c" style="color:#94a3b8">{{ $idx+1 }}</td>
                    <td class="bold">{{ $bl['nama'] }} <span style="color:#94a3b8;font-weight:normal">({{ $bl['id_siswa'] }})</span></td>
                    @if (empty($filter['jenjang']))<td class="c"><span class="bdg bdg-{{ strtolower($bl['jenjang']) }}">{{ $bl['jenjang'] }}</span></td>@endif
                    <td class="c" style="border-left:3px solid {{ $jsB['top'] }}">{{ $bl['kelas'] }}</td>
                    <td>
                        @foreach ($bl['bulan_belum'] as $bln)
                            @php [$tBln,$mBln] = explode('-',$bln); @endphp
                            <span class="chip">{{ $namaBulanId[(int)$mBln] }} {{ $tBln }}</span>
                        @endforeach
                    </td>
                    <td class="r" style="color:#64748b">Rp {{ number_format($bl['tagihan_per_bulan'],0,',','.') }}</td>
                    <td class="r bold text-danger">Rp {{ number_format($bl['sisa_tagihan'],0,',','.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background:#7f1d1d;color:#fff">
                <td colspan="{{ empty($filter['jenjang']) ? 6 : 5 }}" class="r" style="color:#fff">TOTAL TUNGGAKAN</td>
                <td class="r" style="color:#fca5a5;font-weight:bold">Rp {{ number_format($belumLunas->sum('sisa_tagihan'),0,',','.') }}</td>
            </tr>
        </tfoot>
    </table>
@endif

{{-- ══ TANDA TANGAN ════════════════════════════════════════════════════════ --}}
<table class="ttd" cellpadding="0" cellspacing="0">
    <tr>
        <td>
            <div class="role">Mengetahui,</div>
            <div class="role bold">{{ $ttdKiri }}</div>
            @if ($ttdKiriB64)
                <div style="height:8px"></div>
                <img src="{{ $ttdKiriB64 }}" style="height:40px;max-width:120px;object-fit:contain" alt="ttd">
                <div style="height:4px"></div>
            @else
                <div class="spacer"></div>
            @endif
            <div class="garis" style="border-top:1px solid {{ $pal['primary'] }};color:{{ $pal['primary'] }}">
                {{ $ttdKiriNama ?: '( _________________________________ )' }}
            </div>
            @if ($ttdKiriNip)<div class="jabatan">NIP. {{ $ttdKiriNip }}</div>@endif
        </td>
        <td>
            <div class="role">{{ $kota }}, {{ now()->isoFormat('D MMMM Y') }}</div>
            <div class="role bold">{{ $ttdKanan }}</div>
            @if ($ttdKananB64)
                <div style="height:8px"></div>
                <img src="{{ $ttdKananB64 }}" style="height:40px;max-width:120px;object-fit:contain" alt="ttd">
                <div style="height:4px"></div>
            @else
                <div class="spacer"></div>
            @endif
            <div class="garis" style="border-top:1px solid {{ $pal['primary'] }};color:{{ $pal['primary'] }}">
                {{ $ttdKananNama ?: '( _________________________________ )' }}
            </div>
        </td>
    </tr>
</table>

{{-- ══ PAGE FOOTER ══════════════════════════════════════════════════════════ --}}
<div class="pfooter">
    <table cellpadding="0" cellspacing="0">
        <tr>
            <td>
                <strong style="color:{{ $pal['primary'] }}">e-Scrido</strong>
                &mdash; {{ $namaInstansi }}
                &nbsp;&bull;&nbsp; Laporan Akhir Tahun {{ $tahunLabel }}
            </td>
            <td class="r">Dicetak: {{ now()->isoFormat('D MMMM Y, HH:mm') }}</td>
        </tr>
    </table>
</div>

</body>
</html>