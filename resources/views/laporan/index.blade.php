{{-- resources/views/laporan/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Laporan Pembayaran')

@section('content')

    @php
        // Cari label tahun pelajaran yang sedang dipilih
        $tahunDipilih = $tahunPelajaranList->firstWhere('id', $filter['tahun_pelajaran_id']);
        $isDefaultTahun = $tahunAktif && (string) $filter['tahun_pelajaran_id'] === (string) $tahunAktif->id;

        $jStyle = [
            'TK'  => ['color' => '#db2777', 'bg' => '#fce7f3', 'border' => '#f9a8d4'],
            'SD'  => ['color' => '#1d4ed8', 'bg' => '#dbeafe', 'border' => '#93c5fd'],
            'SMP' => ['color' => '#059669', 'bg' => '#d1fae5', 'border' => '#6ee7b7'],
        ];

        // Format nama bulan Indonesia
        $namaBulanId = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-0" style="color: var(--primary)">Laporan Pembayaran</h4>
            <p class="text-muted small mb-0 d-flex align-items-center gap-2">
                @if ($tahunDipilih)
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                        <i class="bi bi-calendar-range me-1"></i>{{ $tahunDipilih->nama }}
                    </span>
                @endif
                @if (!empty($filterAktif))
                    @foreach ($filterAktif as $fa)
                        <span class="badge bg-light text-muted border">{{ $fa }}</span>
                    @endforeach
                @endif
            </p>
        </div>
        <div class="dropdown">
            <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-download me-1"></i>Download
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="{{ route('laporan.pdf', array_filter($filter)) }}" target="_blank">
                        <i class="bi bi-file-pdf text-danger me-2"></i>PDF Transaksi
                    </a>
                </li>
                <li>
                    <a class="dropdown-item {{ empty($filter['tahun_pelajaran_id']) ? 'disabled' : '' }}"
                        href="{{ route('laporan.pdf.ringkasan', array_filter($filter)) }}" target="_blank">
                        <i class="bi bi-file-pdf text-danger me-2"></i>PDF Ringkasan & Target
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="{{ route('laporan.excel', array_filter($filter)) }}">
                        <i class="bi bi-file-excel text-success me-2"></i>Excel Transaksi
                    </a>
                </li>
            </ul>
        </div>
    </div>

    {{-- ═══ TAB NAVIGATION ═══════════════════════════════════════════════════ --}}
    <ul class="nav nav-tabs mb-3" id="laporanTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-transaksi" data-bs-toggle="tab"
                data-bs-target="#panel-transaksi" type="button" role="tab">
                <i class="bi bi-list-ul me-1"></i>Transaksi
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-ringkasan" data-bs-toggle="tab"
                data-bs-target="#panel-ringkasan" type="button" role="tab">
                <i class="bi bi-bar-chart-line me-1"></i>Ringkasan & Target
                @if (!empty($filter['tahun_pelajaran_id']) && $ringkasan['belumLunas']->isNotEmpty())
                    <span class="badge rounded-pill bg-danger ms-1" style="font-size:.65rem">
                        {{ $ringkasan['belumLunas']->count() }}
                    </span>
                @endif
            </button>
        </li>
    </ul>

    {{-- ═══ TAB 1: TRANSAKSI (existing content) ══════════════════════════════ --}}
    <div class="tab-content" id="laporanTabContent">
    <div class="tab-pane fade show active" id="panel-transaksi" role="tabpanel">

        {{-- Filter --}}
        <div class="card mb-3">
            <div class="card-body py-3">
                <form method="GET" class="row g-2 align-items-end">

                    {{-- ── Tahun Pelajaran ─────────────────────────────────────────── --}}
                    <div class="col-6 col-md-2">
                        <label class="form-label small fw-600 mb-1">Tahun Pelajaran</label>
                        <select name="tahun_pelajaran_id" class="form-select form-select-sm">
                            <option value="">Semua Tahun</option>
                            @foreach ($tahunPelajaranList as $tp)
                                <option value="{{ $tp->id }}"
                                    {{ (string) ($filter['tahun_pelajaran_id'] ?? '') === (string) $tp->id ? 'selected' : '' }}>
                                    {{ $tp->nama }}{{ $tp->is_active ? ' ★' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- ── Jenjang ─────────────────────────────────────────────────── --}}
                    @if (count($jenjangOptions) > 1)
                        <div class="col-6 col-md-2">
                            <label class="form-label small fw-600 mb-1">Jenjang</label>
                            <select name="jenjang" class="form-select form-select-sm">
                                <option value="">Semua Jenjang</option>
                                @foreach ($jenjangOptions as $j)
                                    <option value="{{ $j }}"
                                        {{ ($filter['jenjang'] ?? '') === $j ? 'selected' : '' }}>
                                        {{ $j }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <input type="hidden" name="jenjang" value="{{ $filter['jenjang'] }}">
                    @endif

                    {{-- ── Bulan Transaksi ─────────────────────────────────────────── --}}
                    <div class="col-6 col-md-2">
                        <label class="form-label small fw-600 mb-1">Bulan</label>
                        <input type="month" name="bulan" value="{{ $filter['bulan'] ?? '' }}"
                            class="form-control form-control-sm" placeholder="Semua bulan">
                    </div>

                    {{-- ── Kelas ───────────────────────────────────────────────────── --}}
                    <div class="col-6 col-md-2">
                        <label class="form-label small fw-600 mb-1">Kelas</label>
                        <select name="kelas" id="selectKelas" class="form-select form-select-sm">
                            <option value="">Semua Kelas</option>
                            @foreach ($kelasOptions as $k)
                                <option value="{{ $k }}" {{ ($filter['kelas'] ?? '') === $k ? 'selected' : '' }}>
                                    Kelas {{ $k }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- ── Rentang Tanggal (opsional, override Bulan) ────────────────── --}}
                    <div class="col-6 col-md-2">
                        <label class="form-label small fw-600 mb-1">Dari Tanggal</label>
                        <input type="date" name="tanggal_dari" value="{{ $filter['tanggal_dari'] ?? '' }}"
                            class="form-control form-control-sm">
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="form-label small fw-600 mb-1">Sampai Tanggal</label>
                        <input type="date" name="tanggal_sampai" value="{{ $filter['tanggal_sampai'] ?? '' }}"
                            class="form-control form-control-sm">
                    </div>

                    {{-- ── Tombol ──────────────────────────────────────────────────── --}}
                    <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                        <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-x me-1"></i>Reset
                        </a>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-search me-1"></i>Tampilkan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Rekap Cards --}}
        @php
            $jumlahCardRekap = 3 + ((empty($filter['jenjang']) || $filter['jenjang'] === 'TK') ? 1 : 0);
            $colRekap = $jumlahCardRekap === 3 ? 'col-6 col-md-4' : 'col-6 col-md-3';
        @endphp
        <div class="row g-3 mb-3">
            <div class="{{ $colRekap }}">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body py-3">
                        <div class="text-muted small mb-1">Jumlah Transaksi</div>
                        <div class="fw-bold fs-4 text-primary">{{ $rekap['jumlah_record'] }}</div>
                    </div>
                </div>
            </div>
            <div class="{{ $colRekap }}">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body py-3">
                        <div class="text-muted small mb-1">Total SPP</div>
                        <div class="fw-bold text-success" style="font-size:1.05rem">
                            Rp {{ number_format($rekap['total_nominal'], 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
            @if (empty($filter['jenjang']) || $filter['jenjang'] === 'TK')
                <div class="{{ $colRekap }}">
                    <div class="card border-0 shadow-sm text-center h-100">
                        <div class="card-body py-3">
                            <div class="text-muted small mb-1">Total Mamin</div>
                            <div class="fw-bold text-info" style="font-size:1.05rem">
                                Rp {{ number_format($rekap['total_mamin'], 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <div class="{{ $colRekap }}">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body py-3">
                        <div class="text-muted small mb-1">Grand Total</div>
                        <div class="fw-bold" style="color:var(--primary);font-size:1.05rem">
                            Rp {{ number_format($rekap['total_semua'], 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Rekap per Jenjang (hanya untuk admin yayasan & filter semua jenjang) --}}
        @if (count($jenjangOptions) > 1 && empty($filter['jenjang']) && $pembayaran->isNotEmpty())
            @php
                $perJenjang = $pembayaran->groupBy(fn($p) => $p->siswa->jenjang ?? '-');
                $jenjangAda = collect(['TK', 'SD', 'SMP'])->filter(fn($j) => $perJenjang->has($j));
                $colJenjang = match ($jenjangAda->count()) {
                    1 => 'col-md-12',
                    2 => 'col-md-6',
                    default => 'col-md-4',
                };
            @endphp
            <div class="row g-3 mb-3">
                @foreach ($jenjangAda as $j)
                    @php
                        $grp = $perJenjang[$j];
                        $js = $jStyle[$j];
                    @endphp
                    <div class="{{ $colJenjang }}">
                        <div class="card border-0 shadow-sm" style="border-left:4px solid {{ $js['color'] }} !important">
                            <div class="card-body py-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge rounded-pill px-2"
                                        style="background:{{ $js['bg'] }};color:{{ $js['color'] }};border:1px solid {{ $js['border'] }}">
                                        {{ $j }}
                                    </span>
                                    <small class="text-muted">{{ $grp->pluck('siswa_id')->unique()->count() }} siswa</small>
                                </div>
                                <div class="fw-bold" style="color:{{ $js['color'] }}">
                                    Rp {{ number_format($grp->sum('total_bayar'), 0, ',', '.') }}
                                </div>
                                <div class="text-muted" style="font-size:.72rem">{{ $grp->count() }} transaksi</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Rekap Per Kelas --}}
        @if ($perKelas->isNotEmpty())
            <div class="card mb-3">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-table me-2" style="color:var(--primary)"></i>Rekap Per Kelas
                    </h6>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Kelas</th>
                                @if (count($jenjangOptions) > 1 && empty($filter['jenjang']))
                                    <th>Jenjang</th>
                                @endif
                                <th>Jumlah Siswa</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($perKelas as $kelas => $data)
                                <tr>
                                    <td><strong>Kelas {{ $kelas !== '-' ? $kelas : '(tanpa kelas)' }}</strong></td>
                                    @if (count($jenjangOptions) > 1 && empty($filter['jenjang']))
                                        <td>
                                            @php
                                                $jKelas =
                                                    $pembayaran
                                                        ->filter(fn($p) => ($p->siswa?->siswaKelas->first()?->kelas?->nama ?? '-') === $kelas)
                                                        ->groupBy(fn($p) => $p->siswa->jenjang ?? '-')
                                                        ->keys()
                                                        ->first() ?? '-';
                                                $js2 = $jStyle[$jKelas] ?? [
                                                    'color' => '#64748b',
                                                    'bg' => '#f1f5f9',
                                                    'border' => '#e2e8f0',
                                                ];
                                            @endphp
                                            <span class="badge rounded-pill px-2"
                                                style="background:{{ $js2['bg'] }};color:{{ $js2['color'] }};border:1px solid {{ $js2['border'] }}">
                                                {{ $jKelas }}
                                            </span>
                                        </td>
                                    @endif
                                    <td>{{ $data['jumlah_siswa'] }} siswa</td>
                                    <td class="text-end fw-600 text-success">
                                        Rp {{ number_format($data['total'], 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr style="background:#f8fafc">
                                <td colspan="{{ count($jenjangOptions) > 1 && empty($filter['jenjang']) ? 3 : 2 }}"
                                    class="text-end fw-bold text-muted small">TOTAL:</td>
                                <td class="text-end fw-bold text-primary">
                                    Rp {{ number_format($rekap['total_semua'], 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        @endif

        {{-- Detail Transaksi --}}
        <div class="card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-list-ul me-2" style="color:var(--primary)"></i>
                    Detail Transaksi
                    @if ($pembayaran->isNotEmpty())
                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle ms-1">
                            {{ $pembayaran->count() }}
                        </span>
                    @endif
                </h6>
                @if ($tahunDipilih)
                    <small class="text-muted">
                        <i class="bi bi-calendar-range me-1"></i>{{ $tahunDipilih->nama }}
                    </small>
                @endif
            </div>
            <div class="table-responsive">
                <table class="table mb-0" style="font-size:.82rem">
                    <thead>
                        <tr>
                            <th style="width:32px">No</th>
                            <th>Tanggal</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Jenjang</th>
                            <th>Bulan</th>
                            <th class="text-end">SPP</th>
                            <th class="text-end">Donatur</th>
                            @if (empty($filter['jenjang']) || $filter['jenjang'] === 'TK')
                                <th class="text-end">Mamin</th>
                            @endif
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pembayaran as $idx => $p)
                            @php
                                $jn = $p->siswa->jenjang ?? 'sd';
                                $js3 = $jStyle[$jn] ?? ['color' => '#64748b', 'bg' => '#f1f5f9', 'border' => '#e2e8f0'];
                            @endphp
                            <tr>
                                <td class="text-muted">{{ $idx + 1 }}</td>
                                <td class="text-muted">{{ $p->tanggal_bayar->format('d/m/Y') }}</td>
                                <td class="fw-600">
                                    <a href="{{ route('pembayaran.show', $p) }}" class="text-decoration-none"
                                        style="color:var(--primary)">
                                        {{ $p->siswa->nama ?? '-' }}
                                    </a>
                                </td>
                                <td>{{ $p->siswa?->siswaKelas->first()?->kelas?->nama ?? '-' }}</td>
                                <td>
                                    <span class="badge rounded-pill px-2"
                                        style="background:{{ $js3['bg'] }};color:{{ $js3['color'] }};border:1px solid {{ $js3['border'] }};font-size:.65rem">
                                        {{ $jn }}
                                    </span>
                                </td>
                                <td>{{ $p->bulan_label }}</td>
                                <td class="text-end">
                                    {{ number_format($p->nominal_per_bulan * $p->jumlah_bulan, 0, ',', '.') }}</td>
                                <td class="text-end text-danger">
                                    @if ($p->nominal_donator > 0)
                                        {{ number_format($p->nominal_donator, 0, ',', '.') }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                @if (empty($filter['jenjang']) || $filter['jenjang'] === 'TK')
                                    <td class="text-end text-info">
                                        @if ($p->nominal_mamin > 0)
                                            {{ number_format($p->nominal_mamin, 0, ',', '.') }}
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                @endif
                                <td class="text-end fw-600 text-success">
                                    {{ number_format($p->total_bayar, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2 opacity-30"></i>
                                    <div class="fw-600 mb-1">Tidak ada data</div>
                                    <div class="small">
                                        @if (!empty($filterAktif))
                                            Coba ubah atau reset filter di atas.
                                        @elseif($tahunAktif)
                                            Belum ada pembayaran untuk tahun pelajaran
                                            <strong>{{ $tahunAktif->nama }}</strong>.
                                        @else
                                            Belum ada pembayaran yang dicatat.
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    @if ($pembayaran->isNotEmpty())
                        <tfoot>
                            <tr class="fw-bold" style="background:#f0f4f8">
                                <td colspan="6" class="text-end text-muted small">TOTAL:</td>
                                <td class="text-end">
                                    {{ number_format($rekap['total_nominal'], 0, ',', '.') }}
                                </td>
                                <td class="text-end text-danger">
                                    {{ number_format($rekap['total_donator'], 0, ',', '.') }}
                                </td>
                                @if (empty($filter['jenjang']) || $filter['jenjang'] === 'TK')
                                    <td class="text-end text-info">
                                        {{ number_format($rekap['total_mamin'], 0, ',', '.') }}
                                    </td>
                                @endif
                                <td class="text-end text-success">
                                    {{ number_format($rekap['total_semua'], 0, ',', '.') }}
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>

    </div>{{-- /panel-transaksi --}}

    {{-- ═══ TAB 2: RINGKASAN & TARGET ════════════════════════════════════════ --}}
    <div class="tab-pane fade" id="panel-ringkasan" role="tabpanel">

        @if (empty($filter['tahun_pelajaran_id']))
            {{-- Peringatan: perlu pilih tahun pelajaran dulu --}}
            <div class="alert alert-warning d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <div>Pilih <strong>Tahun Pelajaran</strong> di atas untuk melihat Ringkasan & Target.</div>
            </div>
        @else

            @php
                $target        = $ringkasan['target']         ?? [];
                $setoranRekap  = $ringkasan['setoran']        ?? collect();
                $targetPerKelas = $ringkasan['targetPerKelas'] ?? [];
                $belumLunas    = $ringkasan['belumLunas']     ?? collect();

                $grandTarget     = collect($target)->sum('target_spp_bersih');
                $grandRealisasi  = collect($target)->sum('realisasi');
                $grandSelisih    = $grandTarget - $grandRealisasi;
                $pctGlobal       = $grandTarget > 0 ? min(100, round($grandRealisasi / $grandTarget * 100, 1)) : 0;
            @endphp

            {{-- Header tab: info tahun --}}
            <div class="mb-3">
                <p class="text-muted small mb-0">
                    Data ringkasan & target dihitung untuk tahun pelajaran
                    <strong>{{ $tahunDipilih?->nama ?? '-' }}</strong>
                    @if (!empty($filter['jenjang']))
                        &middot; Jenjang <strong>{{ $filter['jenjang'] }}</strong>
                    @endif
                    <span class="d-block d-md-inline">(mengikuti filter Tahun Pelajaran &amp; Jenjang pada tab Transaksi)</span>
                </p>
            </div>

            {{-- ── SECTION 1: TARGET PEMASUKAN ─────────────────────────────── --}}
            <div class="card mb-3">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-bullseye me-2 text-danger"></i>Target Pemasukan
                        @if ($tahunDipilih)
                            <span class="text-muted fw-normal small ms-1">— {{ $tahunDipilih->nama }}</span>
                        @endif
                    </h6>
                    {{-- Global progress --}}
                    <div class="d-flex align-items-center gap-2">
                        <div class="progress" style="width:120px;height:8px">
                            <div class="progress-bar {{ $pctGlobal >= 100 ? 'bg-success' : ($pctGlobal >= 60 ? 'bg-warning' : 'bg-danger') }}"
                                style="width:{{ $pctGlobal }}%"></div>
                        </div>
                        <small class="fw-600 {{ $pctGlobal >= 100 ? 'text-success' : 'text-muted' }}">{{ $pctGlobal }}%</small>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if (empty($target))
                        <div class="text-center py-4 text-muted small">
                            <i class="bi bi-inbox d-block fs-3 mb-1 opacity-30"></i>Belum ada data siswa aktif.
                        </div>
                    @else
                        {{-- Cards per jenjang --}}
                        @php
                            $jjAda = collect(['TK', 'SD', 'SMP'])->filter(fn($jj) => isset($target[$jj]));
                            $colTarget = match ($jjAda->count()) {
                                1 => 'col-md-12',
                                2 => 'col-md-6',
                                default => 'col-md-4',
                            };
                        @endphp
                        <div class="row g-0">
                            @foreach ($jjAda as $jj)
                                @php
                                    $t   = $target[$jj];
                                    $js  = $jStyle[$jj];
                                    $pct = $t['target_spp_bersih'] > 0
                                           ? min(100, round($t['realisasi'] / $t['target_spp_bersih'] * 100, 1))
                                           : 0;
                                    $selisih = $t['target_spp_bersih'] - $t['realisasi'];
                                @endphp
                                <div class="{{ $colTarget }} p-3 {{ !$loop->last ? 'border-end' : '' }}">
                                        <div class="d-flex align-items-center gap-2 mb-3">
                                            <span class="badge rounded-pill px-3 py-2"
                                                style="background:{{ $js['bg'] }};color:{{ $js['color'] }};border:1px solid {{ $js['border'] }};font-size:.75rem">
                                                {{ $jj }}
                                            </span>
                                            <small class="text-muted">{{ $t['jumlah_siswa'] }} siswa aktif</small>
                                        </div>

                                        {{-- Baris nominal --}}
                                        <table class="table table-sm mb-2" style="font-size:.78rem">
                                            <tbody>
                                                <tr>
                                                    <td class="text-muted ps-0">SPP Penuh</td>
                                                    <td class="text-end fw-600 pe-0">Rp {{ number_format($t['target_spp_penuh'], 0, ',', '.') }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted ps-0">Donatur</td>
                                                    <td class="text-end text-danger pe-0">− Rp {{ number_format($t['target_donatur'], 0, ',', '.') }}</td>
                                                </tr>
                                                @if ($jj === 'TK' || (empty($filter['jenjang']) && ($t['target_mamin'] ?? 0) > 0))
                                                    <tr>
                                                        <td class="text-muted ps-0">Mamin</td>
                                                        <td class="text-end text-info pe-0">+ Rp {{ number_format($t['target_mamin'], 0, ',', '.') }}</td>
                                                    </tr>
                                                @endif
                                                <tr class="border-top">
                                                    <td class="ps-0 fw-600">Target Bersih</td>
                                                    <td class="text-end fw-bold pe-0" style="color:{{ $js['color'] }}">
                                                        Rp {{ number_format($t['target_spp_bersih'], 0, ',', '.') }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="ps-0 text-muted">Realisasi</td>
                                                    <td class="text-end text-success fw-600 pe-0">
                                                        Rp {{ number_format($t['realisasi'], 0, ',', '.') }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="ps-0 text-muted">Selisih</td>
                                                    <td class="text-end pe-0 {{ $selisih <= 0 ? 'text-success' : 'text-danger' }} fw-600">
                                                        {{ $selisih <= 0 ? '+' : '−' }}
                                                        Rp {{ number_format(abs($selisih), 0, ',', '.') }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>

                                        {{-- Progress bar --}}
                                        <div class="progress mb-1" style="height:6px">
                                            <div class="progress-bar {{ $pct >= 100 ? 'bg-success' : ($pct >= 60 ? 'bg-warning' : 'bg-danger') }}"
                                                style="width:{{ $pct }}%"></div>
                                        </div>
                                        <div class="d-flex justify-content-between" style="font-size:.7rem">
                                            <span class="text-muted">Pencapaian</span>
                                            <span class="fw-600 {{ $pct >= 100 ? 'text-success' : 'text-muted' }}">{{ $pct }}%</span>
                                        </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Grand total bar --}}
                        <div class="border-top p-3 bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div class="d-flex gap-4 flex-wrap">
                                <div>
                                    <div class="text-muted" style="font-size:.72rem">Grand Target</div>
                                    <div class="fw-bold text-dark">Rp {{ number_format($grandTarget, 0, ',', '.') }}</div>
                                </div>
                                <div>
                                    <div class="text-muted" style="font-size:.72rem">Total Realisasi</div>
                                    <div class="fw-bold text-success">Rp {{ number_format($grandRealisasi, 0, ',', '.') }}</div>
                                </div>
                                <div>
                                    <div class="text-muted" style="font-size:.72rem">Sisa</div>
                                    <div class="fw-bold {{ $grandSelisih <= 0 ? 'text-success' : 'text-danger' }}">
                                        Rp {{ number_format(abs($grandSelisih), 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ── SECTION 2: REKAP SETORAN ──────────────────────────────────── --}}
            <div class="card mb-3">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-bank me-2 text-primary"></i>Rekap Setoran
                    </h6>
                    <small class="text-muted">{{ $setoranRekap->count() }} setoran</small>
                </div>
                @if ($setoranRekap->isEmpty())
                    <div class="card-body text-center py-4 text-muted small">
                        <i class="bi bi-inbox d-block fs-3 mb-1 opacity-30"></i>Belum ada setoran.
                    </div>
                @else
                    @php
                        $kolomKelas = $kelasOptions;
                        $grandPerKelas = array_fill_keys($kolomKelas, 0);
                        $grandTotal = 0;
                    @endphp
                    <div class="table-responsive">
                        <table class="table mb-0 text-center" style="font-size:.82rem">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kode</th>
                                    @foreach ($kolomKelas as $kls)
                                        <th>Kelas {{ $kls }}</th>
                                    @endforeach
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($setoranRekap as $s)
                                    <tr>
                                        <td class="text-muted">{{ $s['tanggal']->format('d/m/Y') }}</td>
                                        <td>
                                            <span class="font-monospace small">{{ $s['kode'] }}</span>
                                        </td>
                                        @foreach ($kolomKelas as $kls)
                                            @php
                                                $nominalKls = $s['per_kelas'][$kls]['nominal'] ?? 0;
                                                $grandPerKelas[$kls] += $nominalKls;
                                            @endphp
                                            <td>
                                                {{ $nominalKls > 0 ? number_format($nominalKls, 0, ',', '.') : '-' }}
                                            </td>
                                        @endforeach
                                        @php $grandTotal += $s['total_keseluruhan']; @endphp
                                        <td class="fw-bold text-success">
                                            {{ number_format($s['total_keseluruhan'], 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr style="background:#f8fafc">
                                    <td colspan="2" class="fw-bold text-muted small">GRAND TOTAL</td>
                                    @foreach ($kolomKelas as $kls)
                                        <td class="fw-bold">
                                            {{ $grandPerKelas[$kls] > 0 ? number_format($grandPerKelas[$kls], 0, ',', '.') : '-' }}
                                        </td>
                                    @endforeach
                                    <td class="fw-bold text-primary">
                                        {{ number_format($grandTotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </div>

            {{-- ── SECTION 3: TARGET PER KELAS ───────────────────────────────── --}}
            <div class="card mb-3">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-grid-3x3-gap me-2 text-warning"></i>Target per Kelas
                    </h6>
                </div>
                @if (empty($targetPerKelas))
                    <div class="card-body text-center py-4 text-muted small">
                        <i class="bi bi-inbox d-block fs-3 mb-1 opacity-30"></i>Belum ada data.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table mb-0" style="font-size:.82rem">
                            <thead>
                                <tr>
                                    @if (empty($filter['jenjang']))
                                        <th>Jenjang</th>
                                    @endif
                                    <th>Kelas</th>
                                    <th class="text-center">Siswa</th>
                                    <th class="text-end">Target</th>
                                    <th class="text-end">Realisasi</th>
                                    <th class="text-end">Selisih</th>
                                    <th style="width:120px">Progress</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($targetPerKelas as $tk)
                                    @php
                                        $pctK    = $tk['target'] > 0 ? min(100, round($tk['realisasi'] / $tk['target'] * 100, 1)) : 0;
                                        $selisihK = $tk['target'] - $tk['realisasi'];
                                        $jsK     = $jStyle[$tk['jenjang']] ?? ['color'=>'#64748b','bg'=>'#f1f5f9','border'=>'#e2e8f0'];
                                    @endphp
                                    <tr>
                                        @if (empty($filter['jenjang']))
                                            <td>
                                                <span class="badge rounded-pill px-2"
                                                    style="background:{{ $jsK['bg'] }};color:{{ $jsK['color'] }};border:1px solid {{ $jsK['border'] }};font-size:.65rem">
                                                    {{ $tk['jenjang'] }}
                                                </span>
                                            </td>
                                        @endif
                                        <td class="fw-600">Kelas {{ $tk['kelas'] }}</td>
                                        <td class="text-center text-muted">{{ $tk['jumlah_siswa'] }}</td>
                                        <td class="text-end">Rp {{ number_format($tk['target'], 0, ',', '.') }}</td>
                                        <td class="text-end text-success fw-600">Rp {{ number_format($tk['realisasi'], 0, ',', '.') }}</td>
                                        <td class="text-end {{ $selisihK <= 0 ? 'text-success' : 'text-danger' }} fw-600">
                                            {{ $selisihK <= 0 ? '+' : '−' }}
                                            Rp {{ number_format(abs($selisihK), 0, ',', '.') }}
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-1">
                                                <div class="progress flex-grow-1" style="height:6px">
                                                    <div class="progress-bar {{ $pctK >= 100 ? 'bg-success' : ($pctK >= 60 ? 'bg-warning' : 'bg-danger') }}"
                                                        style="width:{{ $pctK }}%"></div>
                                                </div>
                                                <small class="text-muted" style="min-width:32px;text-align:right">{{ $pctK }}%</small>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr style="background:#f8fafc" class="fw-bold">
                                    @if (empty($filter['jenjang']))
                                        <td></td>
                                    @endif
                                    <td class="text-muted small">TOTAL</td>
                                    <td class="text-center text-muted">{{ collect($targetPerKelas)->sum('jumlah_siswa') }}</td>
                                    <td class="text-end">Rp {{ number_format(collect($targetPerKelas)->sum('target'), 0, ',', '.') }}</td>
                                    <td class="text-end text-success">Rp {{ number_format(collect($targetPerKelas)->sum('realisasi'), 0, ',', '.') }}</td>
                                    <td class="text-end {{ (collect($targetPerKelas)->sum('target') - collect($targetPerKelas)->sum('realisasi')) <= 0 ? 'text-success' : 'text-danger' }}">
                                        @php $selTotal = collect($targetPerKelas)->sum('target') - collect($targetPerKelas)->sum('realisasi'); @endphp
                                        {{ $selTotal <= 0 ? '+' : '−' }} Rp {{ number_format(abs($selTotal), 0, ',', '.') }}
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </div>

            {{-- ── SECTION 4: SISWA BELUM LUNAS ──────────────────────────────── --}}
            <div class="card">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-person-exclamation me-2 text-danger"></i>
                        Siswa Belum Lunas
                        @if ($belumLunas->isNotEmpty())
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle ms-1">
                                {{ $belumLunas->count() }} siswa
                            </span>
                        @endif
                    </h6>
                    @if ($belumLunas->isNotEmpty())
                        <small class="text-muted">
                            Total tunggakan:
                            <strong class="text-danger">Rp {{ number_format($belumLunas->sum('net_tagihan'), 0, ',', '.') }}</strong>
                        </small>
                    @endif
                </div>

                @if ($belumLunas->isEmpty())
                    <div class="card-body text-center py-5 text-muted">
                        <i class="bi bi-check-circle-fill d-block fs-2 mb-2 text-success opacity-75"></i>
                        <div class="fw-600 text-success">Semua siswa sudah lunas!</div>
                        <div class="small">Tidak ada tunggakan untuk tahun pelajaran ini.</div>
                    </div>
                @else
                    {{-- Filter cepat per jenjang --}}
                    @if (empty($filter['jenjang']))
                        <div class="px-3 pt-3 pb-0 d-flex gap-2 flex-wrap">
                            <button class="btn btn-sm btn-outline-secondary active" data-bl-filter="semua">
                                Semua ({{ $belumLunas->count() }})
                            </button>
                            @foreach (['TK', 'SD', 'SMP'] as $jj)
                                @php $cnt = $belumLunas->where('jenjang', $jj)->count(); @endphp
                                @if ($cnt > 0)
                                    <button class="btn btn-sm btn-outline-secondary" data-bl-filter="{{ $jj }}">
                                        {{ $jj }} ({{ $cnt }})
                                    </button>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table mb-0" id="tblBelumLunas" style="font-size:.82rem">
                            <thead>
                                <tr>
                                    <th style="width:32px">No</th>
                                    <th>Siswa</th>
                                    @if (empty($filter['jenjang']))
                                        <th>Jenjang</th>
                                    @endif
                                    <th>Kelas</th>
                                    <th>Bulan Belum Bayar</th>
                                    <th class="text-end">Tagihan/Bln</th>
                                    <th class="text-end">Tunggakan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($belumLunas as $idx => $bl)
                                    @php
                                        $jsB = $jStyle[$bl['jenjang']] ?? ['color'=>'#64748b','bg'=>'#f1f5f9','border'=>'#e2e8f0'];
                                    @endphp
                                    <tr data-jenjang="{{ $bl['jenjang'] }}">
                                        <td class="text-muted">{{ $idx + 1 }}</td>
                                        <td>
                                            <a href="{{ route('siswa.show', $bl['siswa_id']) }}"
                                               class="text-decoration-none fw-600" style="color:var(--primary)">
                                                {{ $bl['nama'] }}
                                            </a>
                                            <div class="text-muted" style="font-size:.72rem">{{ $bl['id_siswa'] }}</div>
                                        </td>
                                        @if (empty($filter['jenjang']))
                                            <td>
                                                <span class="badge rounded-pill px-2"
                                                    style="background:{{ $jsB['bg'] }};color:{{ $jsB['color'] }};border:1px solid {{ $jsB['border'] }};font-size:.65rem">
                                                    {{ $bl['jenjang'] }}
                                                </span>
                                            </td>
                                        @endif
                                        <td>Kelas {{ $bl['kelas'] }}</td>
                                        <td>
                                            {{-- Chip per bulan --}}
                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach ($bl['bulan_belum'] as $bln)
                                                    @php
                                                        [$tBln, $mBln] = explode('-', $bln);
                                                        $labelBln = $namaBulanId[(int)$mBln] . ' ' . $tBln;
                                                    @endphp
                                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle"
                                                          style="font-size:.65rem">{{ $labelBln }}</span>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td class="text-end text-muted">Rp {{ number_format($bl['tagihan_per_bulan'], 0, ',', '.') }}</td>
                                        <td class="text-end text-danger fw-600">Rp {{ number_format($bl['sisa_tagihan'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr style="background:#f8fafc" class="fw-bold" id="blFooter">
                                    <td colspan="{{ empty($filter['jenjang']) ? 5 : 4 }}" class="text-end text-muted small">TOTAL:</td>
                                    <td class="text-end text-danger">Rp {{ number_format($belumLunas->sum('sisa_tagihan'), 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </div>

        @endif{{-- /empty tahun_pelajaran_id --}}

    </div>{{-- /panel-ringkasan --}}
    </div>{{-- /tab-content --}}

@endsection

@push('scripts')
    <script>
        // ── Jenjang ↔ Kelas sync ────────────────────────────────────────────────
        (function() {
            const kelasByJenjang = {
                'TK': ['A', 'B'],
                'SD': ['I', 'II', 'III', 'IV', 'V', 'VI'],
                'SMP': ['VII', 'VIII', 'IX'],
            };
            const allKelas = ['A', 'B', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX'];

            const selJenjang = document.querySelector('select[name="jenjang"]');
            const selKelas = document.getElementById('selectKelas');

            if (!selJenjang || !selKelas) return;

            function updateKelasOptions(jenjang, selectedKelas) {
                const options = jenjang ? (kelasByJenjang[jenjang] || []) : allKelas;
                const current = selectedKelas ?? selKelas.value;

                selKelas.innerHTML = '<option value="">Semua Kelas</option>';
                options.forEach(function(k) {
                    const opt = document.createElement('option');
                    opt.value = k;
                    opt.textContent = 'Kelas ' + k;
                    if (k === current) opt.selected = true;
                    selKelas.appendChild(opt);
                });

                if (current && !options.includes(current)) {
                    selKelas.value = '';
                }
            }

            updateKelasOptions(selJenjang.value, '{{ $filter['kelas'] ?? '' }}');
            selJenjang.addEventListener('change', function() {
                updateKelasOptions(this.value, null);
            });
        }());

        // ── Pertahankan tab aktif saat reload ───────────────────────────────────
        (function() {
            const STORAGE_KEY = 'laporan_active_tab';
            const tabLinks    = document.querySelectorAll('#laporanTabs [data-bs-toggle="tab"]');

            // Restore tab dari localStorage
            const saved = localStorage.getItem(STORAGE_KEY);
            if (saved) {
                const btn = document.querySelector('#laporanTabs [data-bs-target="' + saved + '"]');
                if (btn) {
                    const tab = new bootstrap.Tab(btn);
                    tab.show();
                }
            }

            // Simpan setiap ganti tab
            tabLinks.forEach(function(btn) {
                btn.addEventListener('shown.bs.tab', function(e) {
                    localStorage.setItem(STORAGE_KEY, e.target.getAttribute('data-bs-target'));
                });
            });
        }());

        // ── Filter jenjang pada tabel Belum Lunas ───────────────────────────────
        (function() {
            const filterBtns = document.querySelectorAll('[data-bl-filter]');
            const tblRows    = document.querySelectorAll('#tblBelumLunas tbody tr');

            if (!filterBtns.length) return;

            filterBtns.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const val = this.getAttribute('data-bl-filter');

                    filterBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    tblRows.forEach(function(row) {
                        const jenjang = row.getAttribute('data-jenjang');
                        row.style.display = (val === 'semua' || jenjang === val) ? '' : 'none';
                    });
                });
            });
        }());
    </script>
@endpush