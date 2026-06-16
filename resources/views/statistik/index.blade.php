@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">📊 Statistik Tutup Buku Tahunan</h2>
        @if($userJenjang)
            <span class="badge bg-secondary fs-6">Jenjang: {{ $userJenjang }}</span>
        @endif
    </div>

    {{-- ── Filter ────────────────────────────────────────────────────── --}}
    <form method="GET" action="{{ route('statistik.index') }}" class="row g-2 align-items-end mb-4">
        <div class="col-auto">
            <label class="form-label mb-1">Tahun Pelajaran</label>
            <select name="tahun_pelajaran_id" class="form-select" onchange="this.form.submit()">
                @foreach($tahunPelajaranList as $tp)
                    <option value="{{ $tp->id }}" {{ (string) $filter['tahun_pelajaran_id'] === (string) $tp->id ? 'selected' : '' }}>
                        {{ $tp->nama }}{{ $tp->is_active ? ' (Aktif)' : '' }}
                    </option>
                @endforeach
            </select>
        </div>

        @if(!$userJenjang)
            <div class="col-auto">
                <label class="form-label mb-1">Jenjang</label>
                <select name="jenjang" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Jenjang</option>
                    @foreach($jenjangOptions as $j)
                        <option value="{{ $j }}" {{ $filter['jenjang'] === $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>
            </div>
        @else
            <input type="hidden" name="jenjang" value="{{ $userJenjang }}">
        @endif

        @if($tahunPelajaran)
        <div class="col-auto">
            <a class="btn btn-outline-secondary"
               href="{{ route('statistik.pdf', $filter) }}"
               target="_blank">
                🖨️ Cetak / PDF
            </a>
        </div>
        @endif
    </form>

    @if(!$tahunPelajaran)
        <div class="alert alert-warning">Belum ada Tahun Pelajaran yang dapat dipilih. Silakan tambahkan data Tahun Pelajaran terlebih dahulu.</div>
    @else

    {{-- ══ A. KARTU RINGKASAN ══════════════════════════════════════════ --}}
    @php
        $pendapatan = $grandTotal['total_spp'] - $grandTotal['total_donator'];
        if ($filter['jenjang'] === 'TK') $pendapatan += $grandTotal['total_mamin'];
        $isTK = $filter['jenjang'] === 'TK';
    @endphp
    <div class="row g-3 mb-4">
        {{-- 1. Total SPP --}}
        <div class="{{ $isTK ? 'col-6 col-md-3' : 'col-6 col-md-4' }}">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold" style="font-size:.72rem; letter-spacing:.04em;">Total SPP Terkumpul</div>
                    <div class="fs-5 fw-bold text-primary mt-1">
                        Rp {{ number_format($grandTotal['total_spp'], 0, ',', '.') }}
                    </div>
                    <div class="text-muted small mt-1">{{ $grandTotal['total_transaksi'] }} transaksi &middot; {{ $totalSiswaAktif }} siswa aktif</div>
                </div>
            </div>
        </div>

        {{-- 2. Total Mamin (hanya TK) --}}
        @if($isTK)
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold" style="font-size:.72rem; letter-spacing:.04em;">Total Mamin</div>
                    <div class="fs-5 fw-bold text-success mt-1">
                        Rp {{ number_format($grandTotal['total_mamin'], 0, ',', '.') }}
                    </div>
                    <div class="text-muted small mt-1">Uang makan &amp; minum</div>
                </div>
            </div>
        </div>
        @endif

        {{-- 3. Total Donatur --}}
        <div class="{{ $isTK ? 'col-6 col-md-3' : 'col-6 col-md-4' }}">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold" style="font-size:.72rem; letter-spacing:.04em;">Total Donatur</div>
                    <div class="fs-5 fw-bold text-warning mt-1">
                        Rp {{ number_format($grandTotal['total_donator'], 0, ',', '.') }}
                    </div>
                    <div class="text-muted small mt-1">Potongan dari donatur</div>
                </div>
            </div>
        </div>

        {{-- 4. Total Pendapatan --}}
        <div class="{{ $isTK ? 'col-6 col-md-3' : 'col-6 col-md-4' }}">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #1f3a5f;">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold" style="font-size:.72rem; letter-spacing:.04em;">Total Pendapatan</div>
                    <div class="fs-5 fw-bold mt-1" style="color:#1f3a5f;">
                        Rp {{ number_format($pendapatan, 0, ',', '.') }}
                    </div>
                    <div class="text-muted small mt-1">
                        SPP − Donatur{{ $isTK ? ' + Mamin' : '' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ══ B. TABEL REKAP SETORAN (TARGET vs REALISASI) ════════════════ --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-semibold">
                📋 Rekap Setoran — {{ !empty($filter['jenjang']) ? 'per Kelas ('.$filter['jenjang'].')' : 'per Jenjang' }}
            </span>
            <small class="text-muted">Target = Σ tagihan tiap siswa × bulan aktif</small>
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>{{ !empty($filter['jenjang']) ? 'Kelas' : 'Jenjang' }}</th>
                        <th class="text-center">Siswa</th>
                        <th class="text-end">Target</th>
                        <th class="text-end">Realisasi</th>
                        <th class="text-end">Selisih</th>
                        <th class="text-center" style="width:150px">Progres</th>
                    </tr>
                </thead>
                <tbody>
                    @php $ttlTarget = 0; $ttlRealisasi = 0; @endphp
                    @forelse($rekapSetoran as $label => $row)
                        @php
                            $pct          = $row['target'] > 0 ? min(100, round($row['realisasi'] / $row['target'] * 100)) : 100;
                            $selisih      = $row['selisih'];
                            $barClass     = $pct >= 100 ? 'bg-success' : ($pct >= 75 ? 'bg-primary' : ($pct >= 50 ? 'bg-warning' : 'bg-danger'));
                            $selisihClass = $selisih >= 0 ? 'text-success' : 'text-danger';
                            $ttlTarget    += $row['target'];
                            $ttlRealisasi += $row['realisasi'];
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $label }}</td>
                            <td class="text-center">{{ $row['jumlah_siswa'] }}</td>
                            <td class="text-end">{{ number_format($row['target'], 0, ',', '.') }}</td>
                            <td class="text-end fw-semibold">{{ number_format($row['realisasi'], 0, ',', '.') }}</td>
                            <td class="text-end fw-semibold {{ $selisihClass }}">
                                {{ $selisih >= 0 ? '+' : '' }}{{ number_format($selisih, 0, ',', '.') }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height:7px;">
                                        <div class="progress-bar {{ $barClass }}" style="width:{{ $pct }}%;"></div>
                                    </div>
                                    <small class="{{ $pct >= 100 ? 'text-success fw-semibold' : 'text-muted' }}" style="min-width:34px;">{{ $pct }}%</small>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-3">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
                @if(count($rekapSetoran) > 0)
                @php
                    $ttlPct     = $ttlTarget > 0 ? min(100, round($ttlRealisasi / $ttlTarget * 100)) : 0;
                    $ttlSelisih = $ttlRealisasi - $ttlTarget;
                @endphp
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td>Total</td>
                        <td class="text-center">{{ array_sum(array_column($rekapSetoran, 'jumlah_siswa')) }}</td>
                        <td class="text-end">{{ number_format($ttlTarget, 0, ',', '.') }}</td>
                        <td class="text-end">{{ number_format($ttlRealisasi, 0, ',', '.') }}</td>
                        <td class="text-end {{ $ttlSelisih >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ $ttlSelisih >= 0 ? '+' : '' }}{{ number_format($ttlSelisih, 0, ',', '.') }}
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height:7px;">
                                    <div class="progress-bar {{ $ttlPct >= 100 ? 'bg-success' : 'bg-primary' }}" style="width:{{ $ttlPct }}%;"></div>
                                </div>
                                <small style="min-width:34px;">{{ $ttlPct }}%</small>
                            </div>
                        </td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>

    {{-- ══ C. TABEL REKAP PER KELAS ════════════════════════════════════ --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-semibold">
            📊 Rekap per {{ !empty($filter['jenjang']) ? 'Kelas — ' . $filter['jenjang'] : 'Jenjang' }} — Total 1 Tahun
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>{{ !empty($filter['jenjang']) ? 'Kelas' : 'Jenjang' }}</th>
                        <th class="text-center">Siswa</th>
                        <th class="text-center">Transaksi</th>
                        <th class="text-end">SPP</th>
                        @if($isTK)<th class="text-end">Mamin</th>@endif
                        <th class="text-end">Donatur</th>
                        <th class="text-end">Kredit Dipakai</th>
                        <th class="text-end fw-semibold">Total Diterima</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekapJenjang as $label => $row)
                        <tr>
                            <td class="fw-semibold">{{ $label }}</td>
                            <td class="text-center">{{ $row['jumlah_siswa'] }}</td>
                            <td class="text-center">{{ $row['jumlah_transaksi'] }}</td>
                            <td class="text-end">{{ number_format($row['total_spp'], 0, ',', '.') }}</td>
                            @if($isTK)<td class="text-end">{{ number_format($row['total_mamin'], 0, ',', '.') }}</td>@endif
                            <td class="text-end text-warning fw-semibold">{{ number_format($row['total_donator'], 0, ',', '.') }}</td>
                            <td class="text-end text-secondary">{{ number_format($row['kredit_digunakan'], 0, ',', '.') }}</td>
                            <td class="text-end fw-bold text-primary">{{ number_format($row['total_bayar'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ $isTK ? 8 : 7 }}" class="text-center text-muted py-3">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
                @if($rekapJenjang->isNotEmpty())
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td>Total</td>
                        <td class="text-center">{{ $rekapJenjang->sum('jumlah_siswa') }}</td>
                        <td class="text-center">{{ $grandTotal['total_transaksi'] }}</td>
                        <td class="text-end">{{ number_format($grandTotal['total_spp'], 0, ',', '.') }}</td>
                        @if($isTK)<td class="text-end">{{ number_format($grandTotal['total_mamin'], 0, ',', '.') }}</td>@endif
                        <td class="text-end text-warning">{{ number_format($grandTotal['total_donator'], 0, ',', '.') }}</td>
                        <td class="text-end text-secondary">{{ number_format($grandTotal['kredit_digunakan'], 0, ',', '.') }}</td>
                        <td class="text-end text-primary">{{ number_format($grandTotal['total_bayar'], 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>

    {{-- ══ D. TABEL SISWA MENUNGGAK ════════════════════════════════════ --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-semibold">⚠️ Daftar Siswa Menunggak — {{ $tahunPelajaran->nama }}</span>
            @if($tunggakan['jumlah_siswa'] > 0)
                <span class="badge bg-danger rounded-pill">{{ $tunggakan['jumlah_siswa'] }} siswa</span>
            @else
                <span class="badge bg-success rounded-pill">Semua Lunas ✓</span>
            @endif
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width:40px">No</th>
                        <th style="width:80px">ID Siswa</th>
                        <th>Nama</th>
                        @if(!$filter['jenjang'])<th>Jenjang</th>@endif
                        <th>Kelas</th>
                        <th class="text-center">Jml Bulan</th>
                        <th>Bulan Belum Dibayar</th>
                        <th class="text-end">Nominal Tunggakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tunggakan['list'] as $i => $row)
                        <tr>
                            <td class="text-muted small">{{ $i + 1 }}</td>
                            <td class="small text-muted">{{ $row['id_siswa'] }}</td>
                            <td class="fw-semibold">{{ $row['nama'] }}</td>
                            @if(!$filter['jenjang'])<td><span class="badge bg-secondary">{{ $row['jenjang'] }}</span></td>@endif
                            <td>{{ $row['kelas'] }}</td>
                            <td class="text-center">
                                <span class="badge bg-danger rounded-pill">{{ $row['jumlah_bulan'] }}</span>
                            </td>
                            <td class="small">
                                @foreach($row['bulan_list'] as $bl)
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 me-1 mb-1">{{ $bl }}</span>
                                @endforeach
                            </td>
                            <td class="text-end fw-bold text-danger">{{ number_format($row['nominal'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $filter['jenjang'] ? 7 : 8 }}" class="text-center text-success py-4">
                                🎉 Semua siswa aktif sudah lunas untuk tahun pelajaran ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if(!empty($tunggakan['list']))
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="{{ $filter['jenjang'] ? 6 : 7 }}" class="text-end">Total Tunggakan</td>
                        <td class="text-end text-danger">{{ number_format($tunggakan['total'], 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>

    @endif
</div>
@endsection