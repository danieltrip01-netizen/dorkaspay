{{-- resources/views/pembayaran/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Input Pembayaran')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('pembayaran.index') }}">Pembayaran</a></li>
    <li class="breadcrumb-item active">Input Baru</li>
@endsection

@push('styles')
<style>
    /* ── Tombol bulan ──────────────────────────────────────────── */
    .bulan-btn {
        font-size: .82rem;
        font-weight: 600;
        padding: .5rem .3rem;
        border-radius: var(--r-sm, .5rem);
        transition: all .15s;
        position: relative;
        line-height: 1.2;
    }
    .bulan-btn.belum {
        background: var(--surface);
        border: 1.5px solid var(--border);
        color: var(--ink-soft);
    }
    .bulan-btn.belum:hover {
        background: var(--blue-pale);
        border-color: var(--blue-light);
        color: var(--blue-dark);
    }
    /* Pastikan state :focus dan :active tidak meniru tampilan .selected */
    .bulan-btn.belum:focus,
    .bulan-btn.belum:active {
        background: var(--surface) !important;
        border-color: var(--border) !important;
        color: var(--ink-soft) !important;
        box-shadow: none !important;
        outline: none;
    }
    .bulan-btn.belum:focus:hover,
    .bulan-btn.belum:active:hover {
        background: var(--blue-pale) !important;
        border-color: var(--blue-light) !important;
        color: var(--blue-dark) !important;
    }
    .bulan-btn.selected {
        background: var(--navy);
        border: 1.5px solid var(--navy);
        color: #fff;
        box-shadow: 0 2px 8px rgba(12,30,62,.25);
    }
    .bulan-btn.selected::after {
        content: '✓';
        position: absolute;
        top: 2px; right: 5px;
        font-size: .6rem;
        color: rgba(255,255,255,.8);
    }
    .bulan-btn.dibayar {
        background: #dcfce7 !important;
        border: 1.5px solid #86efac !important;
        color: #15803d !important;
        cursor: not-allowed !important;
        pointer-events: none;
    }
    .bulan-btn.dibayar::after {
        content: '✓';
        position: absolute;
        top: 2px; right: 5px;
        font-size: .6rem;
        color: #16a34a;
    }
    .bulan-btn.tidak-aktif {
        background: var(--bg) !important;
        border: 1.5px solid var(--border) !important;
        color: var(--ink-faint) !important;
        cursor: not-allowed !important;
        pointer-events: none;
    }


</style>
@endpush

@section('content')
<div class="row justify-content-center">
<div class="col-xl-9">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color: var(--navy); font-family:'Sora',sans-serif;">
            Input Pembayaran
        </h4>
        <p class="mb-0" style="color:var(--ink-muted);font-size:.85rem;">Catat pembayaran SPP siswa</p>
    </div>
    <a href="{{ route('pembayaran.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

{{-- Error global --}}
@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show mb-3">
    <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
    <div>
        <strong>Terdapat kesalahan:</strong>
        <ul class="mb-0 mt-1 ps-3">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('lanjut_success'))
<div class="alert alert-success alert-dismissible fade show mb-3 d-flex align-items-center gap-2"
     style="font-size:.875rem;">
    <i class="bi bi-check-circle-fill text-success flex-shrink-0"></i>
    <div class="flex-grow-1">{!! session('lanjut_success') !!}</div>
    <a href="{{ route('pembayaran.index') }}" class="btn btn-sm btn-outline-success flex-shrink-0">
        <i class="bi bi-list-ul me-1"></i>Lihat Semua
    </a>
    <button type="button" class="btn-close ms-1" data-bs-dismiss="alert"></button>
</div>
@endif

<form method="POST" action="{{ route('pembayaran.store') }}" id="formPembayaran">
@csrf

{{-- Hidden inputs bulan terpilih (diisi oleh JS) --}}
<div id="hiddenBulanInputs"></div>
{{-- Mode simpan: 'show' (default) atau 'continue' (simpan & lanjut) --}}
<input type="hidden" name="after_save" id="afterSaveMode" value="show">

<div class="row g-3">

    {{-- ══ KIRI ══════════════════════════════════════════════════════════ --}}
    <div class="col-md-7">

        {{-- Pilih Siswa --}}
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0 fw-bold" style="color:var(--navy);">
                    <i class="bi bi-person me-2" style="color:var(--blue);"></i>Pilih Siswa
                </h6>
            </div>
            <div class="card-body">

                {{-- Warning jika tidak ada tahun pelajaran aktif --}}
                @if(!$tahunPelajaran)
                <div class="rounded-3 mb-3 py-2 px-3"
                     style="background:#fff7ed;border:1px solid #fed7aa;font-size:.82rem;color:#92400e;">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Tidak ada tahun pelajaran aktif. Aktifkan tahun pelajaran terlebih dahulu sebelum mencatat pembayaran.
                    <a href="{{ route('tahun-pelajaran.index') }}" class="fw-600 ms-1">Ke Tahun Pelajaran →</a>
                </div>
                @endif

                <div class="mb-3">
                    <label class="form-label">
                        Siswa <span class="text-danger">*</span>
                    </label>
                    {{-- Autocomplete siswa — tekan "/" untuk fokus --}}
                    <div class="position-relative" id="siswaSearchWrapper">
                        <div class="input-group @error('siswa_id') is-invalid @enderror">
                            <span class="input-group-text" style="background:var(--bg);">
                                <i class="bi bi-search" id="iconSearch" style="color:var(--ink-muted);"></i>
                            </span>
                            <input type="text" id="siswaSearchInput"
                                   class="form-control @error('siswa_id') is-invalid @enderror"
                                   placeholder="Ketik nama siswa… (tekan / untuk fokus)"
                                   autocomplete="off" spellcheck="false"
                                   {{ !$tahunPelajaran ? 'disabled' : '' }}>
                            <button type="button" id="btnClearSiswa"
                                    class="btn btn-outline-secondary d-none"
                                    tabindex="-1" title="Hapus pilihan">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                        {{-- Nilai aktual yang dikirim ke server --}}
                        <input type="hidden" name="siswa_id" id="siswaSelect"
                               value="{{ old('siswa_id', $siswa?->id) }}">
                        {{-- Dropdown hasil pencarian --}}
                        <div id="siswaDropdown"
                             class="position-absolute w-100 d-none"
                             style="top:calc(100% + 4px);z-index:1050;
                                    background:#fff;border:1px solid var(--border);
                                    border-radius:var(--r-md,.6rem);
                                    box-shadow:0 8px 24px rgba(0,0,0,.12);
                                    display:flex;flex-direction:column;overflow:hidden;
                                    max-height:320px;">
                            <div id="siswaDropdownList" style="overflow-y:auto;flex:1;min-height:0;"></div>
                            <div id="siswaDropdownPager" style="flex-shrink:0;"></div>
                        </div>
                    </div>
                    {{-- Chip nama siswa terpilih --}}
                    <div id="selectedSiswaChip" class="mt-2 d-none">
                        <span style="display:inline-flex;align-items:center;gap:.4rem;
                                     background:var(--blue-pale);border:1px solid var(--blue-light);
                                     border-radius:999px;padding:.2rem .75rem;font-size:.82rem;
                                     color:var(--blue-dark);font-weight:600;">
                            <i class="bi bi-person-check-fill"></i>
                            <span id="selectedSiswaName"></span>
                        </span>
                    </div>
                    @error('siswa_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    @if($tahunPelajaran && $daftarSiswa->isEmpty())
                    <div class="form-text" style="color:var(--yellow);">
                        <i class="bi bi-info-circle me-1"></i>
                        Belum ada siswa yang terdaftar di kelas untuk T.A. {{ $tahunPelajaran->nama }}.
                    </div>
                    @endif
                </div>

                {{-- Info siswa --}}
                <div id="infoSiswa" class="rounded-3 p-3 d-none"
                     style="background:var(--bg);border:1px solid var(--border);">
                    <div class="row g-2" style="font-size:.85rem;">
                        <div class="col-6">
                            <div style="color:var(--ink-muted);">Kelas</div>
                            <strong id="infoJenjang" style="color:var(--ink);">—</strong>
                        </div>
                        <div class="col-6">
                            <div style="color:var(--ink-muted);">SPP / bulan</div>
                            <strong id="infoNominal" style="color:var(--navy);">—</strong>
                        </div>
                        <div class="col-6">
                            <div style="color:var(--ink-muted);">Donatur / bulan</div>
                            <strong id="infoDonator" style="color:var(--red);">—</strong>
                        </div>
                        <div class="col-6" id="rowInfoMamin" style="display:none;">
                            <div style="color:var(--ink-muted);">Mamin / bulan</div>
                            <strong id="infoMamin" style="color:#0369a1;">—</strong>
                        </div>
                        <div class="col-6">
                            <div style="color:var(--ink-muted);">Saldo Kredit</div>
                            <strong id="infoKredit" style="color:var(--green);">—</strong>
                        </div>
                    </div>
                    <div class="mt-2 pt-2 border-top d-flex justify-content-between"
                         style="font-size:.85rem;">
                        <span style="color:var(--ink-muted);">Tagihan / bulan:</span>
                        <strong id="infoTagihan" style="color:var(--green);">—</strong>
                    </div>
                </div>

                <div id="loadingSiswa" class="text-center py-2 d-none">
                    <div class="spinner-border spinner-border-sm me-2" style="color:var(--navy);"></div>
                    <span style="color:var(--ink-muted);font-size:.85rem;">Memuat data siswa...</span>
                </div>

                <div class="mt-3">
                    <label class="form-label">Tanggal Bayar <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_bayar"
                           class="form-control @error('tanggal_bayar') is-invalid @enderror"
                           value="{{ old('tanggal_bayar', request('tanggal_bayar', date('Y-m-d'))) }}" required>
                    @error('tanggal_bayar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Pilih Bulan --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold" style="color:var(--navy);">
                    <i class="bi bi-calendar3 me-2" style="color:var(--blue);"></i>Pilih Bulan
                </h6>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary"
                            id="btnSelectAll" disabled>Pilih Semua</button>
                    <button type="button" class="btn btn-sm btn-outline-danger"
                            id="btnClearAll" disabled>Hapus Pilihan</button>
                </div>
            </div>
            <div class="card-body">

                @error('bulan_bayar')
                <div class="alert alert-danger py-2 mb-3" style="font-size:.85rem;">
                    <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                </div>
                @enderror

                <div id="msgBulan" class="text-center py-3">
                    <i class="bi bi-arrow-up-circle d-block mb-2"
                       style="font-size:2rem;color:var(--ink-faint);"></i>
                    <span style="color:var(--ink-muted);font-size:.85rem;">Pilih siswa terlebih dahulu</span>
                </div>

                <div id="gridBulan" class="row g-2 d-none">
                    @php
                        $bulanList = [
                            '07' => 'Juli',     '08' => 'Agustus',  '09' => 'September',
                            '10' => 'Oktober',  '11' => 'November', '12' => 'Desember',
                            '01' => 'Januari',  '02' => 'Februari', '03' => 'Maret',
                            '04' => 'April',    '05' => 'Mei',      '06' => 'Juni',
                        ];
                    @endphp
                    @foreach($bulanList as $bln => $nama)
                    <div class="col-3">
                        <button type="button"
                                class="btn bulan-btn w-100 tidak-aktif"
                                data-bulan="{{ $bln }}"
                                disabled>
                            {{ substr($nama, 0, 3) }}
                        </button>
                    </div>
                    @endforeach
                </div>

                <div id="legendBulan" class="d-none mt-3 pt-2 border-top">
                    <div class="d-flex gap-3 flex-wrap" style="font-size:.75rem;color:var(--ink-muted);">
                        <span>
                            <span style="display:inline-block;width:12px;height:12px;
                                         background:#dcfce7;border:1px solid #86efac;border-radius:2px;"></span>
                            Sudah dibayar
                        </span>
                        <span>
                            <span style="display:inline-block;width:12px;height:12px;
                                         background:var(--surface);border:1.5px solid var(--border);border-radius:2px;"></span>
                            Belum
                        </span>
                        <span>
                            <span style="display:inline-block;width:12px;height:12px;
                                         background:var(--navy);border-radius:2px;"></span>
                            Dipilih
                        </span>
                        <span>
                            <span style="display:inline-block;width:12px;height:12px;
                                         background:var(--bg);border:1px solid var(--border);border-radius:2px;"></span>
                            Tidak aktif
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ══ KANAN: Ringkasan ══════════════════════════════════════════════════ --}}
    <div class="col-md-5">
        <div class="card">
            <div class="card-header"
                 style="background: var(--navy); border-radius: var(--r-xl) var(--r-xl) 0 0 !important;">
                <h6 class="mb-0 fw-bold" style="color:#fff;">
                    <i class="bi bi-receipt me-2"></i>Ringkasan Pembayaran
                </h6>
            </div>
            <div class="card-body">

                <table class="table table-sm mb-0" style="font-size:.865rem;">
                    <tr>
                        <td class="border-0 pb-2" style="color:var(--ink-muted);">Bulan Dipilih</td>
                        <td class="fw-bold text-end border-0 pb-2" style="color:var(--ink);">
                            <span id="jumlahBulan">0</span> bulan
                        </td>
                    </tr>
                    <tr>
                        <td class="pb-2" style="color:var(--ink-muted);">
                            SPP <small id="labelSPP" style="color:var(--ink-faint);">(Rp 0/bln)</small>
                        </td>
                        <td class="text-end pb-2" style="color:var(--ink-soft);">
                            <span id="subSPP">Rp 0</span>
                        </td>
                    </tr>
                    {{-- Donatur: hidden input untuk submit + teks untuk tampilan --}}
                    <tr>
                        <td class="pb-2" style="color:var(--ink-muted);">
                            Donatur <small style="color:var(--ink-faint);">(pengurang)</small>
                        </td>
                        <td class="text-end pb-2">
                            <input type="hidden" name="nominal_donator" id="inputDonator" value="0">
                            <span id="subDonatur" style="color:var(--red);">−Rp 0</span>
                        </td>
                    </tr>
                    <tr id="rowSumMamin" class="d-none">
                        <td class="pb-2" style="color:var(--ink-muted);">
                            Mamin <small id="labelMamin" style="color:var(--ink-faint);">(Rp 0/bln)</small>
                        </td>
                        <td class="fw-600 text-end pb-2" style="color:#0369a1;">
                            <span id="subMamin">Rp 0</span>
                        </td>
                    </tr>
                    <tr id="rowSumKredit" class="d-none">
                        <td class="pb-2" style="color:var(--yellow);">Kredit Digunakan</td>
                        <td class="fw-600 text-end pb-2" style="color:var(--yellow);">
                            <span id="subKredit">−Rp 0</span>
                        </td>
                    </tr>
                    <tr style="border-top: 2px solid var(--border);">
                        <td class="fw-bold pt-2" style="color:var(--ink);">TOTAL</td>
                        <td class="fw-bold text-end pt-2" style="color:var(--green);font-size:1.1rem;">
                            <span id="grandTotal">Rp 0</span>
                        </td>
                    </tr>
                </table>

                {{-- Rumus helper --}}
                <div class="rounded-3 p-2 mt-2"
                     style="background:#f0fdf4;border:1px solid #bbf7d0;
                            font-size:.72rem;color:#166534;">
                    <i class="bi bi-info-circle me-1"></i>
                    @if(($siswa->jenjang ?? $jenjang) === 'TK')
                        Rumus: (SPP − Donatur + Mamin) × jumlah bulan − Kredit
                    @else
                        Rumus: (SPP − Donatur) × jumlah bulan − Kredit
                    @endif
                </div>

                <div class="mt-3">
                    <label class="form-label">Keterangan <small style="color:var(--ink-faint);font-weight:400;">(Opsional)</small></label>
                    <textarea name="keterangan" class="form-control form-control-sm" rows="2"
                              placeholder="Catatan pembayaran...">{{ old('keterangan') }}</textarea>
                </div>

                <button type="button" class="btn btn-success w-100 mt-3"
                        id="btnSubmitLanjut" disabled>
                    <i class="bi bi-arrow-right-circle me-1"></i>Simpan &amp; Lanjut
                </button>

                <div class="text-center mt-2" style="font-size:.82rem;color:var(--ink-muted);"
                     id="infoHelper">
                    Pilih siswa dan bulan untuk melanjutkan
                </div>

            </div>
        </div>
    </div>

</div>
</form>

{{-- ── Modal Konfirmasi Pembayaran ─────────────────────────────────────────── --}}
<div class="modal fade" id="modalKonfirmasi" tabindex="-1" aria-labelledby="modalKonfirmasiLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:var(--r-xl,1rem);border:none;overflow:hidden;">

            <div class="modal-header" style="background:var(--navy);border:none;">
                <h6 class="modal-title fw-bold mb-0" id="modalKonfirmasiLabel" style="color:#fff;">
                    <i class="bi bi-receipt-cutoff me-2"></i>Konfirmasi Pembayaran
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body px-4 py-3">

                {{-- Siswa --}}
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div style="width:36px;height:36px;border-radius:50%;
                                background:var(--blue-pale);border:1.5px solid var(--blue-light);
                                display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-person-fill" style="color:var(--blue);font-size:1rem;"></i>
                    </div>
                    <div>
                        <div style="font-size:.75rem;color:var(--ink-muted);">Siswa</div>
                        <strong id="konfSiswa" style="color:var(--navy);font-size:.95rem;">—</strong>
                    </div>
                </div>

                {{-- Bulan terpilih --}}
                <div class="mb-3">
                    <div style="font-size:.75rem;color:var(--ink-muted);margin-bottom:.4rem;">
                        <i class="bi bi-calendar3 me-1"></i>Bulan yang dibayar
                    </div>
                    <div id="konfBulanList" class="d-flex flex-wrap gap-1"></div>
                </div>

                {{-- Total --}}
                <div class="rounded-3 px-3 py-2"
                     style="background:var(--bg);border:1.5px solid var(--border);">
                    <div class="d-flex justify-content-between align-items-center">
                        <span style="font-size:.85rem;color:var(--ink-muted);">Total Pembayaran</span>
                        <strong id="konfTotal" style="font-size:1.1rem;color:var(--green);">Rp 0</strong>
                    </div>
                    <div class="d-flex justify-content-between mt-1">
                        <span style="font-size:.8rem;color:var(--ink-muted);">Tanggal Bayar</span>
                        <span id="konfTanggal" style="font-size:.8rem;color:var(--ink-soft);font-weight:600;">—</span>
                    </div>
                </div>

            </div>

            <div class="modal-footer border-0 px-4 pb-4 pt-2 gap-2">
                <button type="button" class="btn btn-outline-secondary flex-fill"
                        data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Batal
                </button>
                <button type="button" class="btn btn-success flex-fill fw-bold"
                        id="btnKonfirmasiSimpan">
                    <i class="bi bi-check-circle me-1"></i>Ya, Simpan
                </button>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// ─── Data siswa dari server (untuk autocomplete) ──────────────────────────────
@php
    $daftarSiswaJs = $daftarSiswa->map(fn($s) => [
        'id'      => $s->id,
        'nama'    => $s->nama,
        'jenjang' => $s->jenjang,
    ])->values();
@endphp
const DAFTAR_SISWA = @json($daftarSiswaJs);

// ─── Autocomplete ─────────────────────────────────────────────────────────────
(function () {
    const searchInput = document.getElementById('siswaSearchInput');
    const hiddenInput = document.getElementById('siswaSelect');
    const dropdown     = document.getElementById('siswaDropdown');
    const dropdownList = document.getElementById('siswaDropdownList');
    const dropdownPager= document.getElementById('siswaDropdownPager');
    const chip        = document.getElementById('selectedSiswaChip');
    const chipName    = document.getElementById('selectedSiswaName');
    const btnClear    = document.getElementById('btnClearSiswa');
    const iconSearch  = document.getElementById('iconSearch');

    let activeIdx = -1;
    let filteredList = [];

    // Jika ada nilai preselect (old/query string), tampilkan chip langsung
    const preId = hiddenInput.value;
    if (preId) {
        const pre = DAFTAR_SISWA.find(s => String(s.id) === String(preId));
        if (pre) applySelection(pre, false);
    }

    // Buka / fokus search dengan shortcut "/" saat tidak ada input aktif
    document.addEventListener('keydown', function (e) {
        if (e.key === '/' && !['INPUT','TEXTAREA','SELECT'].includes(document.activeElement.tagName)) {
            e.preventDefault();
            searchInput.focus();
            searchInput.select();
        }
        // Escape menutup dropdown
        if (e.key === 'Escape') closeDropdown();
    });

    const PAGE_SIZE = 10;
    let currentPage = 0; // halaman aktif (0-based)
    let currentQ    = '';

    searchInput.addEventListener('keydown', function (e) {
        const items = dropdownList.querySelectorAll('.ac-item');
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            activeIdx = Math.min(activeIdx + 1, items.length - 1);
            highlightItem(items);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            activeIdx = Math.max(activeIdx - 1, 0);
            highlightItem(items);
        } else if (e.key === 'Enter') {
            e.preventDefault();
            if (activeIdx >= 0 && items[activeIdx]) items[activeIdx].click();
        } else if (e.key === 'Escape') {
            closeDropdown();
        }
    });

    searchInput.addEventListener('input', function () {
        currentQ    = this.value.trim().toLowerCase();
        currentPage = 0;
        activeIdx   = -1;
        filteredList = currentQ
            ? DAFTAR_SISWA.filter(s => s.nama.toLowerCase().includes(currentQ))
            : DAFTAR_SISWA.slice();
        renderDropdown();
    });

    searchInput.addEventListener('focus', function () {
        currentQ    = this.value.trim().toLowerCase();
        currentPage = 0;
        activeIdx   = -1;
        filteredList = currentQ
            ? DAFTAR_SISWA.filter(s => s.nama.toLowerCase().includes(currentQ))
            : DAFTAR_SISWA.slice();
        renderDropdown();
    });

    btnClear.addEventListener('click', function () {
        clearSelection();
        searchInput.focus();
    });

    document.addEventListener('click', function (e) {
        if (!document.getElementById('siswaSearchWrapper').contains(e.target)) closeDropdown();
    });

    function renderDropdown() {
        const total      = filteredList.length;
        const totalPages = Math.ceil(total / PAGE_SIZE) || 1;
        currentPage      = Math.min(currentPage, totalPages - 1);

        const start    = currentPage * PAGE_SIZE;
        const end      = Math.min(start + PAGE_SIZE, total);
        const pageData = filteredList.slice(start, end);

        if (!total) {
            dropdownList.innerHTML = `<div class="px-3 py-2" style="font-size:.85rem;color:var(--ink-muted);">
                                        <i class="bi bi-inbox me-1"></i>Tidak ditemukan</div>`;
            dropdownPager.innerHTML = '';
            dropdown.classList.remove('d-none');
            return;
        }

        const escapedQ = currentQ ? currentQ.replace(/[.*+?^${}()|[\]\\]/g,'\\$&') : '';

        dropdownList.innerHTML = pageData.map(s => {
            const highlight = currentQ
                ? s.nama.replace(new RegExp(`(${escapedQ})`, 'gi'),
                    '<mark style="background:#fde68a;padding:0;border-radius:2px;">$1</mark>')
                : s.nama;
            return `<div class="ac-item px-3 py-2 d-flex align-items-center gap-2"
                         data-id="${s.id}" data-nama="${s.nama}"
                         style="cursor:pointer;font-size:.875rem;transition:background .1s;"
                         onmouseenter="this.style.background='var(--blue-pale)'"
                         onmouseleave="this.style.background=''">
                        <span>${highlight}</span>
                     </div>`;
        }).join('');

        // Footer pagination — selalu tampil
        const prevDisabled = currentPage === 0;
        const nextDisabled = currentPage >= totalPages - 1;
        dropdownPager.innerHTML = `
            <div class="d-flex align-items-center justify-content-between px-3 py-1"
                 style="border-top:1px solid var(--border);font-size:.78rem;color:var(--ink-muted);">
                <span>${start + 1}–${end} dari ${total}</span>
                <div class="d-flex gap-1">
                    <button type="button" id="acPrev"
                            style="background:none;border:1px solid var(--border);
                                   border-radius:var(--r-sm,.4rem);padding:.15rem .5rem;
                                   cursor:${prevDisabled ? 'default' : 'pointer'};
                                   color:var(--ink-soft);line-height:1;
                                   opacity:${prevDisabled ? '.35' : '1'};
                                   transition:background .1s;"
                            ${prevDisabled ? 'disabled' : ''}
                            onmouseenter="if(!this.disabled)this.style.background='var(--blue-pale)'"
                            onmouseleave="this.style.background=''">&#8249;</button>
                    <button type="button" id="acNext"
                            style="background:none;border:1px solid var(--border);
                                   border-radius:var(--r-sm,.4rem);padding:.15rem .5rem;
                                   cursor:${nextDisabled ? 'default' : 'pointer'};
                                   color:var(--ink-soft);line-height:1;
                                   opacity:${nextDisabled ? '.35' : '1'};
                                   transition:background .1s;"
                            ${nextDisabled ? 'disabled' : ''}
                            onmouseenter="if(!this.disabled)this.style.background='var(--blue-pale)'"
                            onmouseleave="this.style.background=''">&#8250;</button>
                </div>
            </div>`;

        dropdown.classList.remove('d-none');

        // Click handler item
        dropdownList.querySelectorAll('.ac-item').forEach(el => {
            el.addEventListener('click', function () {
                applySelection({ id: this.dataset.id, nama: this.dataset.nama });
            });
        });

        // Pagination buttons — mousedown agar tidak blur input
        const btnPrev = document.getElementById('acPrev');
        const btnNext = document.getElementById('acNext');
        if (btnPrev) {
            btnPrev.addEventListener('mousedown', function (e) {
                e.preventDefault();
                if (currentPage > 0) { currentPage--; activeIdx = -1; renderDropdown(); }
            });
        }
        if (btnNext) {
            btnNext.addEventListener('mousedown', function (e) {
                e.preventDefault();
                if (currentPage < totalPages - 1) { currentPage++; activeIdx = -1; renderDropdown(); }
            });
        }
    }

    function highlightItem(items) {
        items.forEach((el, i) => {
            el.style.background = i === activeIdx ? 'var(--blue-pale)' : '';
        });
        if (items[activeIdx]) items[activeIdx].scrollIntoView({ block: 'nearest' });
    }

    function applySelection(siswa, triggerChange = true) {
        hiddenInput.value     = siswa.id;
        searchInput.value     = '';
        chipName.textContent  = siswa.nama;
        chip.classList.remove('d-none');
        btnClear.classList.remove('d-none');
        iconSearch.className  = 'bi bi-person-check-fill';
        iconSearch.style.color = 'var(--blue)';
        closeDropdown();
        if (triggerChange) hiddenInput.dispatchEvent(new Event('change'));
    }

    function clearSelection() {
        hiddenInput.value = '';
        searchInput.value = '';
        chip.classList.add('d-none');
        btnClear.classList.add('d-none');
        iconSearch.className   = 'bi bi-search';
        iconSearch.style.color = 'var(--ink-muted)';
        hiddenInput.dispatchEvent(new Event('change'));
    }

    function closeDropdown() {
        dropdown.classList.add('d-none');
        activeIdx = -1;
    }
})();

// ─── State ────────────────────────────────────────────────────────────────────
let siswaData     = null;
let bulanDibayar  = [];
let bulanBelum    = [];
let bulanTerpilih = [];
let saldoKredit   = 0;
let tahunAjaran   = {{ $tahunAjaran }};

// Base URL untuk endpoint data siswa (dipakai JS di bawah)
const SISWA_DATA_URL = (siswaId) => `{{ url('/siswa') }}/${siswaId}/data`;

// ─── Pilih Siswa (dipicu autocomplete via dispatchEvent) ──────────────────────
document.getElementById('siswaSelect').addEventListener('change', async function () {
    const siswaId = this.value;
    if (!siswaId) { resetForm(); return; }

    document.getElementById('loadingSiswa').classList.remove('d-none');
    document.getElementById('infoSiswa').classList.add('d-none');
    document.getElementById('gridBulan').classList.add('d-none');
    document.getElementById('msgBulan').classList.add('d-none');
    document.getElementById('legendBulan').classList.add('d-none');

    try {
        const res = await fetch(SISWA_DATA_URL(siswaId), {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            }
        });

        if (!res.ok) {
            const msg = res.status === 404 ? 'Data siswa tidak ditemukan.'
                      : res.status === 403 ? 'Akses tidak diizinkan.'
                      : `Gagal mengambil data siswa (HTTP ${res.status}).`;
            throw new Error(msg);
        }

        const json = await res.json();

        siswaData    = json.siswa;
        bulanDibayar = json.bulan_dibayar ?? [];
        bulanBelum   = json.bulan_belum   ?? [];
        saldoKredit  = json.saldo_kredit  ?? 0;

        const isTK          = siswaData.jenjang === 'TK';
        const spp           = parseFloat(siswaData.nominal_pembayaran) || 0;
        const donor         = parseFloat(siswaData.nominal_donator)    || 0;
        const mamin         = parseFloat(siswaData.nominal_mamin)      || 0;
        const tagihanPerBln = spp - donor + (isTK ? mamin : 0);

        document.getElementById('infoJenjang').textContent    = `Kelas ${siswaData.kelas}`;
        document.getElementById('infoNominal').textContent    = 'Rp ' + fmt(spp);
        document.getElementById('infoDonator').textContent    = 'Rp ' + fmt(donor);
        document.getElementById('infoMamin').textContent      = 'Rp ' + fmt(mamin);
        document.getElementById('infoTagihan').textContent    = 'Rp ' + fmt(tagihanPerBln) + '/bln';
        document.getElementById('infoKredit').textContent     = 'Rp ' + fmt(saldoKredit);
        document.getElementById('rowInfoMamin').style.display = isTK ? '' : 'none';
        document.getElementById('rowSumMamin').classList.toggle('d-none', !isTK);

        // Set nilai donatur ke hidden input (tidak perlu trigger updateRingkasan dari sini)
        document.getElementById('inputDonator').value = donor;

        updateGridBulan();

        document.getElementById('infoSiswa').classList.remove('d-none');
        document.getElementById('gridBulan').classList.remove('d-none');
        document.getElementById('legendBulan').classList.remove('d-none');
        document.getElementById('btnSelectAll').disabled = bulanBelum.length === 0;
        document.getElementById('btnClearAll').disabled  = false;
        document.getElementById('msgBulan').classList.add('d-none');

    } catch (err) {
        document.getElementById('msgBulan').innerHTML =
            `<i class="bi bi-exclamation-triangle me-1" style="color:var(--red);"></i>
             <span style="color:var(--red);">${err.message}</span>`;
        document.getElementById('msgBulan').classList.remove('d-none');
    } finally {
        document.getElementById('loadingSiswa').classList.add('d-none');
    }

    updateRingkasan();
});

// ─── Render state tombol bulan ────────────────────────────────────────────────
function updateGridBulan() {
    bulanTerpilih = [];

    document.querySelectorAll('.bulan-btn').forEach(btn => {
        const bln    = btn.dataset.bulan;
        const tahun  = parseInt(bln) >= 7 ? tahunAjaran : tahunAjaran + 1;
        const periode = `${String(tahun).padStart(4,'0')}-${bln}`;
        btn.dataset.periode = periode;

        if (bulanDibayar.includes(periode)) {
            btn.className = 'btn bulan-btn w-100 dibayar';
            btn.disabled  = true;
            btn.title     = '✓ Sudah dibayar';
        } else if (bulanBelum.includes(periode)) {
            btn.className = 'btn bulan-btn w-100 belum';
            btn.disabled  = false;
            btn.title     = 'Klik untuk memilih';
        } else {
            btn.className = 'btn bulan-btn w-100 tidak-aktif';
            btn.disabled  = true;
            btn.title     = 'Di luar periode aktif';
        }
    });
}

// ─── Klik bulan (event delegation) ───────────────────────────────────────────
document.getElementById('gridBulan').addEventListener('click', function (e) {
    const btn = e.target.closest('.bulan-btn');
    if (!btn || btn.classList.contains('dibayar') || btn.classList.contains('tidak-aktif') || btn.disabled) return;

    const periode = btn.dataset.periode;
    if (!periode) return;

    if (btn.classList.contains('selected')) {
        // ── Deselect: hapus bulan ini DAN semua bulan setelahnya ───────────
        const allActiveBtns = Array.from(
            document.querySelectorAll('.bulan-btn:not(.dibayar):not(.tidak-aktif)')
        ).filter(b => b.dataset.periode);
        allActiveBtns.sort((a, b) => a.dataset.periode.localeCompare(b.dataset.periode));

        const clickedIdx = allActiveBtns.findIndex(b => b.dataset.periode === periode);

        // Batalkan pilihan dari bulan ini hingga terakhir
        for (let i = clickedIdx; i < allActiveBtns.length; i++) {
            const b = allActiveBtns[i];
            if (b.classList.contains('selected')) {
                b.classList.remove('selected');
                b.classList.add('belum');
                bulanTerpilih = bulanTerpilih.filter(p => p !== b.dataset.periode);
            }
        }
    } else {
        // ── Select: otomatis pilih bulan sebelumnya yang belum dipilih ─────
        const allActiveBtns = Array.from(
            document.querySelectorAll('.bulan-btn:not(.dibayar):not(.tidak-aktif)')
        ).filter(b => b.dataset.periode);
        allActiveBtns.sort((a, b) => a.dataset.periode.localeCompare(b.dataset.periode));

        const clickedIdx = allActiveBtns.findIndex(b => b.dataset.periode === periode);

        // Pilih semua bulan sebelumnya yang masih 'belum'
        for (let i = 0; i < clickedIdx; i++) {
            const b = allActiveBtns[i];
            if (b.classList.contains('belum')) {
                b.classList.remove('belum');
                b.classList.add('selected');
                bulanTerpilih.push(b.dataset.periode);
            }
        }

        btn.classList.remove('belum');
        btn.classList.add('selected');
        bulanTerpilih.push(periode);
    }

    updateHiddenInputs();
    updateRingkasan();
});

// ─── Pilih / Hapus Semua ─────────────────────────────────────────────────────
document.getElementById('btnSelectAll').addEventListener('click', function () {
    bulanTerpilih = [];
    // Pilih semua bulan yang bisa dipilih (belum + sudah selected), abaikan dibayar & tidak-aktif
    document.querySelectorAll('.bulan-btn:not(.dibayar):not(.tidak-aktif)').forEach(btn => {
        if (!btn.disabled) {
            btn.classList.remove('belum');
            btn.classList.add('selected');
            if (btn.dataset.periode) bulanTerpilih.push(btn.dataset.periode);
        }
    });
    updateHiddenInputs();
    updateRingkasan();
});

document.getElementById('btnClearAll').addEventListener('click', function () {
    bulanTerpilih = [];
    document.querySelectorAll('.bulan-btn.selected').forEach(btn => {
        btn.classList.replace('selected', 'belum');
    });
    updateHiddenInputs();
    updateRingkasan();
});

// ─── Hidden inputs bulan_bayar[] ─────────────────────────────────────────────
function updateHiddenInputs() {
    const container = document.getElementById('hiddenBulanInputs');
    container.innerHTML = '';
    bulanTerpilih.forEach(b => {
        const inp = document.createElement('input');
        inp.type  = 'hidden';
        inp.name  = 'bulan_bayar[]';
        inp.value = b;
        container.appendChild(inp);
    });
}

// ─── Update Ringkasan ─────────────────────────────────────────────────────────
// Event listener input dihapus karena donatur kini bukan input field
function updateRingkasan() {
    if (!siswaData) {
        document.getElementById('btnSubmitLanjut').disabled = true;
        return;
    }

    const jml   = bulanTerpilih.length;
    const isTK  = siswaData.jenjang === 'TK';
    const spp   = parseFloat(siswaData.nominal_pembayaran) || 0;
    const mamin = isTK ? (parseFloat(siswaData.nominal_mamin) || 0) : 0;
    const donor = parseFloat(document.getElementById('inputDonator').value) || 0;

    const tagiBruto  = (spp - donor + mamin) * jml;
    const kredit     = Math.min(saldoKredit, tagiBruto);
    const totalBayar = Math.max(0, tagiBruto - kredit);

    document.getElementById('jumlahBulan').textContent = jml;
    document.getElementById('labelSPP').textContent    = `(Rp ${fmt(spp)}/bln)`;
    document.getElementById('subSPP').textContent      = 'Rp ' + fmt(spp * jml);
    document.getElementById('subDonatur').textContent  = '−Rp ' + fmt(donor * jml);
    document.getElementById('labelMamin').textContent  = `(Rp ${fmt(mamin)}/bln)`;
    document.getElementById('subMamin').textContent    = 'Rp ' + fmt(mamin * jml);
    document.getElementById('grandTotal').textContent  = 'Rp ' + fmt(totalBayar);

    const rowKredit = document.getElementById('rowSumKredit');
    if (kredit > 0) {
        document.getElementById('subKredit').textContent = '−Rp ' + fmt(kredit);
        rowKredit.classList.remove('d-none');
    } else {
        rowKredit.classList.add('d-none');
    }

    const btnLanjut = document.getElementById('btnSubmitLanjut');
    const helper    = document.getElementById('infoHelper');

    if (jml === 0) {
        btnLanjut.disabled = true;
        helper.textContent = 'Pilih minimal 1 bulan untuk melanjutkan';
        helper.style.color = 'var(--yellow)';
    } else {
        btnLanjut.disabled = false;
        helper.textContent = `${jml} bulan dipilih — Bayar: Rp ${fmt(totalBayar)}`;
        helper.style.color = 'var(--green)';
        helper.style.fontWeight = '600';
    }
}

// ─── Reset ────────────────────────────────────────────────────────────────────
function resetForm() {
    siswaData = null; bulanDibayar = []; bulanBelum = [];
    bulanTerpilih = []; saldoKredit = 0;

    ['infoSiswa', 'gridBulan', 'legendBulan'].forEach(id => {
        document.getElementById(id).classList.add('d-none');
    });

    document.getElementById('msgBulan').classList.remove('d-none');
    document.getElementById('hiddenBulanInputs').innerHTML = '';
    document.getElementById('btnSelectAll').disabled    = true;
    document.getElementById('btnClearAll').disabled     = true;
    document.getElementById('btnSubmitLanjut').disabled = true;
    document.getElementById('inputDonator').value       = 0;
    document.getElementById('rowSumKredit').classList.add('d-none');

    updateRingkasan();
}

function fmt(n) {
    return new Intl.NumberFormat('id-ID').format(Math.round(parseFloat(n) || 0));
}

@if($siswa)
    document.addEventListener('DOMContentLoaded', () => {
        const hid = document.getElementById('siswaSelect');
        if (hid.value) hid.dispatchEvent(new Event('change'));
    });
@endif

@if(session('lanjut_success'))
    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('siswaSearchInput')?.focus();
    });
@endif

// ─── Konfirmasi sebelum submit ────────────────────────────────────────────────
const NAMA_BULAN = {
    '01':'Januari','02':'Februari','03':'Maret','04':'April',
    '05':'Mei','06':'Juni','07':'Juli','08':'Agustus',
    '09':'September','10':'Oktober','11':'November','12':'Desember'
};

function bukaModalKonfirmasi() {
    if (!siswaData || bulanTerpilih.length === 0) return;

    // Isi nama siswa
    document.getElementById('konfSiswa').textContent = siswaData.nama ?? '—';

    // Isi daftar bulan — urutkan kronologis lalu render sebagai badge
    const sorted = [...bulanTerpilih].sort();
    document.getElementById('konfBulanList').innerHTML = sorted.map(p => {
        const [tahun, bln] = p.split('-');
        return `<span style="display:inline-block;padding:.2rem .6rem;font-size:.78rem;font-weight:600;
                             border-radius:999px;background:var(--blue-pale);
                             border:1px solid var(--blue-light);color:var(--blue-dark);">
                    ${NAMA_BULAN[bln]} ${tahun}
                </span>`;
    }).join('');

    // Isi total — ambil dari grandTotal yang sudah dihitung updateRingkasan
    document.getElementById('konfTotal').textContent =
        document.getElementById('grandTotal').textContent;

    // Isi tanggal bayar
    const tgl = document.querySelector('input[name="tanggal_bayar"]').value;
    if (tgl) {
        const d = new Date(tgl);
        document.getElementById('konfTanggal').textContent =
            d.toLocaleDateString('id-ID', { day:'numeric', month:'long', year:'numeric' });
    }

    const modal = new bootstrap.Modal(document.getElementById('modalKonfirmasi'));
    document.getElementById('modalKonfirmasi').addEventListener('shown.bs.modal', function () {
        document.getElementById('btnKonfirmasiSimpan').focus();
    }, { once: true });
    modal.show();
}

document.getElementById('btnSubmitLanjut').addEventListener('click', bukaModalKonfirmasi);

document.getElementById('btnKonfirmasiSimpan').addEventListener('click', function () {
    document.getElementById('afterSaveMode').value = 'continue';
    bootstrap.Modal.getInstance(document.getElementById('modalKonfirmasi')).hide();
    document.getElementById('formPembayaran').submit();
});

// ─── Simpan dengan tombol Enter ───────────────────────────────────────────────
document.getElementById('formPembayaran').addEventListener('keydown', function (e) {
    if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA') {
        e.preventDefault();
        const btn = document.getElementById('btnSubmitLanjut');
        if (!btn.disabled) bukaModalKonfirmasi();
    }
});
</script>
@endpush