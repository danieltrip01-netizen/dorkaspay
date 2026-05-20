<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\URL;

class BuktiBayarController extends Controller
{
    public function cetak(Pembayaran $pembayaran)
    {
        $pembayaran->loadMissing(['siswa', 'pembayaranBulan']);

        $siswa = $pembayaran->siswa;

        // ── Ambil siswaKelas dari pembayaran (sudah ada siswa_kelas_id) ──
        // Relasi langsung dari pembayaran lebih akurat daripada kelasAktif,
        // karena struk harus mencerminkan kondisi SAAT pembayaran dilakukan.
        $siswaKelas = $pembayaran->siswaKelas()->with('kelas')->first();

        // Nama kelas: ambil dari relasi kelas, fallback ke keterangan lain
        // Coba nama_kelas dulu, fallback ke nama, lalu ke '-'
        $kelasModel = $siswaKelas?->kelas;
        $namaKelas  = $kelasModel?->nama_kelas
                   ?? $kelasModel?->nama
                   ?? $kelasModel?->kelas
                   ?? '-';

        // Tagihan bersih per bulan untuk info tambahan di struk
        $tagihanPerBulan = $siswaKelas ? $siswaKelas->getTagihanPerBulan() : 0.0;

        $setting     = Setting::forJenjang($siswa->jenjang);
        $namaSekolah = $setting->nama_sekolah ?? ($siswa->jenjang . ' Kristen Dorkas');
        $namaYayasan = $setting->nama_yayasan ?? '';

        // ── Logo: base64 agar DomPDF tidak butuh HTTP request ────────────
        $logoPath = match (strtoupper($siswa->jenjang)) {
            'TK'    => 'img/logo-tk.png',
            'SD'    => 'img/logo-sd.png',
            'SMP'   => 'img/logo-smp.png',
            default => null,
        };

        $logoBase64 = null;
        if ($logoPath) {
            $absPath = ($_SERVER['DOCUMENT_ROOT'] ?? public_path()) . '/' . $logoPath;
            if (file_exists($absPath)) {
                $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($absPath));
            }
        }

        // ── QR Code: SVG → base64 data URI (tidak butuh imagick) ─────────
        $qrUrl = URL::signedRoute('siswa.riwayat.publik', ['siswa' => $siswa->id]);
        $qrSvgRaw = QrCode::format('svg')
                        ->size(200)
                        ->margin(1)
                        ->errorCorrection('M')
                        ->generate($qrUrl);
        $qrBase64 = 'data:image/svg+xml;base64,' . base64_encode($qrSvgRaw);

        // ── Rincian bulan yang dibayar ────────────────────────────────────
        $namaBulan = [
            '01' => 'Januari',  '02' => 'Februari', '03' => 'Maret',
            '04' => 'April',    '05' => 'Mei',       '06' => 'Juni',
            '07' => 'Juli',     '08' => 'Agustus',   '09' => 'September',
            '10' => 'Oktober',  '11' => 'November',  '12' => 'Desember',
        ];

        $bulanList = $pembayaran->pembayaranBulan
            ->map(function ($pb) use ($namaBulan) {
                [$y, $m] = explode('-', $pb->bulan);
                return ($namaBulan[$m] ?? $m) . ' ' . $y;
            })
            ->implode(', ');

        // ── Generate PDF ──────────────────────────────────────────────────
        // 1/4 F4 = 107.5 × 165 mm ≈ 305 × 468 pt
        $pdf = Pdf::loadView('pembayaran.bukti-pdf', compact(
            'pembayaran', 'siswa', 'setting',
            'namaSekolah', 'namaYayasan', 'logoBase64',
            'qrBase64', 'bulanList',
            'namaKelas', 'tagihanPerBulan',
        ))->setPaper([0, 0, 305, 468], 'portrait');

        $namaFile = 'BUKTI-SPP-' . $pembayaran->kode_bayar . '-' .
                    str()->slug($siswa->nama) . '.pdf';

        return $pdf->stream($namaFile);
    }
}