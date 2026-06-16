<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Setoran;
use App\Models\Siswa;
use App\Models\SiswaKelas;
use App\Models\TahunPelajaran;
use App\Models\Setting;
use App\Exports\LaporanExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $user        = auth()->user();
        $userJenjang = $user->jenjang; // null = admin yayasan

        // ── Tahun Pelajaran ───────────────────────────────────────────────────
        $tahunAktif         = TahunPelajaran::aktif();
        $tahunPelajaranList = TahunPelajaran::orderByDesc('tanggal_mulai')->get();

        $defaultTahunId   = $tahunAktif?->id ?? '';
        $tahunPelajaranId = $request->get('tahun_pelajaran_id', $defaultTahunId);

        $filter = [
            'tahun_pelajaran_id' => $tahunPelajaranId,
            'jenjang'            => $userJenjang ?? $request->get('jenjang', ''),
            'bulan'              => $request->get('bulan', now()->format('Y-m')),
            'kelas'              => $request->get('kelas', ''),
            'tanggal_dari'       => $request->get('tanggal_dari', ''),
            'tanggal_sampai'     => $request->get('tanggal_sampai', ''),
        ];

        $pembayaran = $this->buildQuery($filter)->get();
        $rekap      = $this->hitungRekap($pembayaran);

        // ── perKelas ──────────────────────────────────────────────────────────
        $tahunId  = $filter['tahun_pelajaran_id'];
        $perKelas = $this->groupPembayaranPerKelas($pembayaran);

        // ── filterAktif ───────────────────────────────────────────────────────
        $filterAktif = [];
        if (!empty($filter['jenjang']))        $filterAktif[] = 'Jenjang: '       . $filter['jenjang'];
        if (!empty($filter['kelas']))          $filterAktif[] = 'Kelas: '         . $filter['kelas'];
        if (!empty($filter['bulan']))          $filterAktif[] = 'Tgl Transaksi: ' . Carbon::createFromFormat('Y-m', $filter['bulan'])->isoFormat('MMMM Y');
        if (!empty($filter['tanggal_dari']))   $filterAktif[] = 'Dari: '          . $filter['tanggal_dari'];
        if (!empty($filter['tanggal_sampai'])) $filterAktif[] = 'Sampai: '        . $filter['tanggal_sampai'];

        $jenjangOptions = $userJenjang ? [$userJenjang] : ['TK', 'SD', 'SMP'];

        $kelasByJenjang = [
            'TK'  => ['KB', 'OA', 'OB'],
            'SD'  => ['I', 'II', 'III', 'IV', 'V', 'VI'],
            'SMP' => ['VII', 'VIII', 'IX'],
        ];

        $activeJenjang = $filter['jenjang'];
        $kelasOptions  = $activeJenjang
            ? ($kelasByJenjang[$activeJenjang] ?? [])
            : array_merge(...array_values($kelasByJenjang));

        // ── DATA HALAMAN 2: Ringkasan & Target ────────────────────────────────
        $ringkasan = $this->buildRingkasan($filter, $tahunId);

        return view('laporan.index', compact(
            'pembayaran',
            'rekap',
            'perKelas',
            'filter',
            'filterAktif',
            'jenjangOptions',
            'kelasOptions',
            'tahunPelajaranList',
            'tahunAktif',
            'ringkasan',
        ));
    }

    public function exportPdf(Request $request)
    {
        $user   = auth()->user();
        $filter = $this->sanitizeFilter($request->all(), $user->jenjang);

        $pembayaran = $this->buildQuery($filter, withExtra: true)->get();
        $rekap      = $this->hitungRekap($pembayaran);
        $tahunLabel = $this->getTahunLabel($filter['tahun_pelajaran_id']);

        // ── perKelas ──────────────────────────────────────────────────────────
        $tahunId  = $filter['tahun_pelajaran_id'];
        $perKelas = $this->groupPembayaranPerKelas($pembayaran);

        // ── Setting: data instansi dari DB ────────────────────────────────────
        $settingData = $this->buildSettingData($filter['jenjang']);

        $namaFile = $this->buildNamaFile('laporan', $filter);

        $pdf = Pdf::loadView(
            'laporan.cetak',
            compact('pembayaran', 'rekap', 'filter', 'tahunLabel', 'perKelas', 'settingData')
        )
            ->setPaper([0, 0, 609.45, 935.43], 'portrait'); // F4 = 215mm × 330mm

        return $pdf->download($namaFile . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $user   = auth()->user();
        $filter = $this->sanitizeFilter($request->all(), $user->jenjang);

        $namaFile = $this->buildNamaFile('laporan', $filter);

        return Excel::download(
            new LaporanExport($filter),
            $namaFile . '.xlsx'
        );
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    /**
     * Kelompokkan koleksi pembayaran per nama kelas dan hitung jumlah siswa unik + total nominal.
     * Mengandalkan relasi siswa.siswaKelas yang sudah di-eager-load & dibatasi ke tahun_pelajaran_id aktif,
     * sehingga ->first() cukup (tanpa firstWhere) dan tidak memicu query tambahan.
     */
    private function groupPembayaranPerKelas($pembayaran)
    {
        return $pembayaran
            ->groupBy(
                fn($p) =>
                $p->siswa
                    ?->siswaKelas
                    ->first()
                    ?->kelas
                    ?->nama ?? '-'
            )
            ->map(fn($group) => [
                'jumlah_siswa' => $group->pluck('siswa_id')->unique()->count(),
                'total'        => $group->sum('total_bayar'),
            ])
            ->sortKeys();
    }

    private function sanitizeFilter(array $raw, ?string $userJenjang): array
    {
        $defaultTahunId = TahunPelajaran::aktif()?->id ?? '';

        return [
            'tahun_pelajaran_id' => $raw['tahun_pelajaran_id'] ?? $defaultTahunId,
            'jenjang'            => $userJenjang ?? ($raw['jenjang'] ?? ''),
            'bulan'              => $raw['bulan']          ?? '',
            'kelas'              => $raw['kelas']          ?? '',
            'tanggal_dari'       => $raw['tanggal_dari']   ?? '',
            'tanggal_sampai'     => $raw['tanggal_sampai'] ?? '',
        ];
    }

    /**
     * @param array $filter
     * @param bool  $withExtra  Eager-load 'user' & 'pembayaranBulan' (dibutuhkan untuk cetak PDF).
     *                          Halaman index tidak menampilkan relasi ini, jadi di-skip agar lebih cepat.
     */
    private function buildQuery(array $filter, bool $withExtra = false)
    {
        $tahunId = $filter['tahun_pelajaran_id'];

        $query = Pembayaran::with(array_merge(
            $withExtra ? ['user', 'pembayaranBulan'] : [],
            [
            'siswa' => fn($q) => $q->with([
                'siswaKelas' => fn($sq) => $sq
                    ->with('kelas')
                    ->when(
                        $tahunId,
                        fn($sq2) =>
                        $sq2->where('tahun_pelajaran_id', $tahunId)
                    ),
            ]),
        ]))
            ->when(
                !empty($tahunId),
                fn($q) =>
                $q->where('tahun_pelajaran_id', $tahunId)
            )
            ->when(
                !empty($filter['jenjang']),
                fn($q) =>
                $q->whereHas(
                    'siswa',
                    fn($sq) =>
                    $sq->where('jenjang', $filter['jenjang'])
                )
            )
            ->when(
                !empty($filter['kelas']),
                fn($q) =>
                $q->whereHas(
                    'siswa.siswaKelas',
                    fn($sq) =>
                    $sq->whereHas(
                        'kelas',
                        fn($kq) =>
                        $kq->where('nama', $filter['kelas'])
                    )
                        ->when(
                            !empty($tahunId),
                            fn($sq2) =>
                            $sq2->where('tahun_pelajaran_id', $tahunId)
                        )
                )
            )
            ->when(
                !empty($filter['tanggal_dari']),
                fn($q) =>
                $q->where('tanggal_bayar', '>=', $filter['tanggal_dari'])
            )
            ->when(
                !empty($filter['tanggal_sampai']),
                fn($q) =>
                $q->where('tanggal_bayar', '<=', $filter['tanggal_sampai'])
            );

        if (!empty($filter['bulan']) && empty($filter['tanggal_dari']) && empty($filter['tanggal_sampai'])) {
            [$tahunBulan, $blnBulan] = explode('-', $filter['bulan']);
            $query->whereYear('tanggal_bayar', $tahunBulan)
                ->whereMonth('tanggal_bayar', $blnBulan);
        }

        return $query->orderBy('tanggal_bayar');
    }

    private function hitungRekap($pembayaran): array
    {
        return [
            'total_nominal' => $pembayaran->sum(fn($p) => $p->nominal_per_bulan * $p->jumlah_bulan),
            'total_donator' => $pembayaran->sum('nominal_donator'),
            'total_mamin'   => $pembayaran->sum('nominal_mamin'),
            'total_semua'   => $pembayaran->sum('total_bayar'),
            'jumlah_record' => $pembayaran->count(),
        ];
    }

    private function getTahunLabel(?string $tahunPelajaranId): string
    {
        if (empty($tahunPelajaranId)) return 'Semua Tahun';
        $tahun = TahunPelajaran::find($tahunPelajaranId);
        return $tahun ? $tahun->nama : 'Semua Tahun';
    }

    /**
     * Bangun data ringkasan untuk halaman 2:
     *  - target pemasukan per jenjang/kelas
     *  - rekap setoran
     *  - target per kelas
     *  - siswa belum lunas
     */
    private function buildRingkasan(array $filter, ?string $tahunId): array
    {
        if (empty($tahunId)) {
            return [
                'target'         => [],
                'setoran'        => [],
                'targetPerKelas' => [],
                'belumLunas'     => collect(),
            ];
        }

        $jenjangFilter = $filter['jenjang'] ?? '';

        // ── 1. Semua siswa aktif di tahun ini (dengan siswaKelas, bulan yg dibayar) ──
        // Tidak difilter status='aktif' — siswa yang sudah nonaktif tapi masih punya
        // bulan aktif (tagihan) atau pernah membayar di tahun ajaran ini tetap harus
        // dihitung, agar target & realisasi tidak selisih dengan rekap di Excel.
        $siswaKelasQuery = SiswaKelas::with(['siswa', 'kelas'])
            ->where('tahun_pelajaran_id', $tahunId)
            ->when($jenjangFilter, fn($q) =>
                $q->whereHas('kelas', fn($kq) => $kq->where('jenjang', $jenjangFilter))
            );

        $semuaSiswaKelas = $siswaKelasQuery->get();

        // ── 2. Ambil tahun ajaran (integer, contoh 2024 untuk TA 2024/2025) ──
        $tahunPelajaran = TahunPelajaran::find($tahunId);
        $tahunAjaran    = $tahunPelajaran
            ? (int) explode('/', $tahunPelajaran->nama)[0]
            : (int) now()->format('Y');

        // Semua bulan aktif dalam 1 tahun ajaran (Jul–Jun): 12 bulan
        $urutanBulan = [7, 8, 9, 10, 11, 12, 1, 2, 3, 4, 5, 6];
        $bulanPeriode = [];
        foreach ($urutanBulan as $bln) {
            $thn = ($bln >= 7) ? $tahunAjaran : $tahunAjaran + 1;
            $bulanPeriode[] = sprintf('%04d-%02d', $thn, $bln);
        }

        // ── 3. Bulan yang sudah dibayar per siswa ────────────────────────────
        // Ambil semua PembayaranBulan untuk tahun ini sekaligus (1 query)
        $allPbByNiswa = \App\Models\PembayaranBulan::whereHas('pembayaran', fn($q) =>
                $q->where('tahun_pelajaran_id', $tahunId)
            )
            ->get()
            ->groupBy('siswa_id');

        // ── 4. TARGET PEMASUKAN ──────────────────────────────────────────────
        // Kelompokkan per jenjang
        $targetPerJenjang = [];
        foreach ($semuaSiswaKelas as $sk) {
            $jenjang = $sk->kelas?->jenjang ?? ($sk->siswa?->jenjang ?? 'N/A');

            // Bulan aktif siswa dalam tahun ajaran ini
            $bulanAktif = $sk->siswa?->getBulanAktif($tahunAjaran) ?? [];
            $jumlahBulan = count($bulanAktif);
            if ($jumlahBulan === 0) continue;

            if (!isset($targetPerJenjang[$jenjang])) {
                $targetPerJenjang[$jenjang] = [
                    'jumlah_siswa'       => 0,
                    'target_spp_penuh'   => 0.0, // nominal_spp × bulan (bruto)
                    'target_donatur'     => 0.0,
                    'target_mamin'       => 0.0,
                    'target_spp_bersih'  => 0.0, // (spp - donatur) × bulan
                    'realisasi'          => 0.0,
                ];
            }

            $targetPerJenjang[$jenjang]['jumlah_siswa']++;
            $targetPerJenjang[$jenjang]['target_spp_penuh']  += (float) $sk->nominal_spp * $jumlahBulan;
            $targetPerJenjang[$jenjang]['target_donatur']    += (float) $sk->nominal_donator * $jumlahBulan;
            $targetPerJenjang[$jenjang]['target_mamin']      += (float) $sk->nominal_mamin * $jumlahBulan;
            $targetPerJenjang[$jenjang]['target_spp_bersih'] += $sk->getTagihanPerBulan() * $jumlahBulan;
        }

        // Isi realisasi dari SEMUA pembayaran yang masuk (tanpa filter bulan/tanggal, per tahun penuh)
        // Tidak lagi menunggu status setor — transaksi langsung tampil di laporan begitu masuk.
        // Eager load siswa.siswaKelas.kelas agar tidak terjadi N+1 query saat hitung realisasi per kelas (langkah 6).
        $allPembayaran = Pembayaran::where('tahun_pelajaran_id', $tahunId)
            ->when($jenjangFilter, fn($q) =>
                $q->whereHas('siswa', fn($sq) => $sq->where('jenjang', $jenjangFilter))
            )
            ->with([
                'siswa' => fn($q) => $q->with([
                    'siswaKelas' => fn($sq) => $sq
                        ->where('tahun_pelajaran_id', $tahunId)
                        ->with('kelas'),
                ]),
            ])
            ->get();

        foreach ($allPembayaran as $p) {
            $jenjang = $p->siswa?->jenjang ?? 'N/A';
            if (isset($targetPerJenjang[$jenjang])) {
                // Diabaikan potongan kredit: realisasi = total_bayar + kredit_digunakan
                $targetPerJenjang[$jenjang]['realisasi'] += $p->tagihan_bruto;
            }
        }

        // ── 5. REKAP SETORAN ─────────────────────────────────────────────────
        $setoranData = Setoran::with(['pembayaran' => fn($q) =>
                $q->where('tahun_pelajaran_id', $tahunId)
                  ->when($jenjangFilter, fn($sq) =>
                      $sq->whereHas('siswa', fn($ssq) => $ssq->where('jenjang', $jenjangFilter))
                  )
                  ->with(['siswa' => fn($ssq) => $ssq->with([
                      'siswaKelas' => fn($skq) => $skq
                          ->where('tahun_pelajaran_id', $tahunId)
                          ->with('kelas'),
                  ])])
            ])
            ->where('tahun_pelajaran_id', $tahunId)
            ->when($jenjangFilter, fn($q) => $q->where('jenjang', $jenjangFilter))
            ->orderByDesc('tanggal_setoran')
            ->get();

        // Susun rekap setoran dikelompokkan nominal per kelas
        $setoranRekap = $setoranData->map(function ($setoran) {
            $perKelasSetoran = $setoran->pembayaran
                ->groupBy(fn($p) =>
                    $p->siswa?->siswaKelas->first()?->kelas?->nama ?? '-'
                )
                ->map(fn($grp) => [
                    'jumlah'   => $grp->count(),
                    'nominal'  => $grp->sum('total_bayar'),
                ])
                ->sortKeys();

            return [
                'id'               => $setoran->id,
                'kode'             => $setoran->kode_setoran,
                'tanggal'          => $setoran->tanggal_setoran,
                'jenjang'          => $setoran->jenjang,
                'total_keseluruhan'=> (float) $setoran->total_keseluruhan,
                'keterangan'       => $setoran->keterangan,
                'per_kelas'        => $perKelasSetoran,
            ];
        });

        // ── 6. TARGET PER KELAS ──────────────────────────────────────────────
        $targetPerKelas = [];
        foreach ($semuaSiswaKelas as $sk) {
            $namaKelas = $sk->kelas?->nama ?? '-';
            $jenjang   = $sk->kelas?->jenjang ?? ($sk->siswa?->jenjang ?? 'N/A');

            $bulanAktif  = $sk->siswa?->getBulanAktif($tahunAjaran) ?? [];
            $jumlahBulan = count($bulanAktif);
            if ($jumlahBulan === 0) continue;

            $key = $jenjang . '|' . $namaKelas;
            if (!isset($targetPerKelas[$key])) {
                $targetPerKelas[$key] = [
                    'kelas'         => $namaKelas,
                    'jenjang'       => $jenjang,
                    'jumlah_siswa'  => 0,
                    'target'        => 0.0,
                    'realisasi'     => 0.0,
                ];
            }
            $targetPerKelas[$key]['jumlah_siswa']++;
            $targetPerKelas[$key]['target'] += $sk->getTagihanPerBulan() * $jumlahBulan;
        }

        // Realisasi per kelas
        foreach ($allPembayaran as $p) {
            $namaKelas = $p->siswa?->siswaKelas->first()?->kelas?->nama ?? '-';
            $jenjang = $p->siswa?->jenjang ?? 'N/A';
            $key = $jenjang . '|' . $namaKelas;
            if (isset($targetPerKelas[$key])) {
                // Diabaikan potongan kredit: realisasi = total_bayar + kredit_digunakan
                $targetPerKelas[$key]['realisasi'] += $p->tagihan_bruto;
            }
        }

        // Sort: jenjang TK→SD→SMP, lalu nama kelas
        $jenjangOrder = ['TK' => 0, 'SD' => 1, 'SMP' => 2];
        usort($targetPerKelas, function ($a, $b) use ($jenjangOrder) {
            $ja = $jenjangOrder[$a['jenjang']] ?? 9;
            $jb = $jenjangOrder[$b['jenjang']] ?? 9;
            if ($ja !== $jb) return $ja <=> $jb;
            return strcmp($a['kelas'], $b['kelas']);
        });

        // ── 7. SISWA BELUM LUNAS ─────────────────────────────────────────────
        // Siswa dianggap belum lunas jika ada bulan aktif yang belum dibayar
        $belumLunas = collect();
        foreach ($semuaSiswaKelas as $sk) {
            $siswa = $sk->siswa;
            if (!$siswa) continue;

            $bulanAktif   = $siswa->getBulanAktif($tahunAjaran);
            $bulanDibayar = $allPbByNiswa->get($siswa->id, collect())->pluck('bulan')->toArray();
            $bulanBelum   = array_values(array_diff($bulanAktif, $bulanDibayar));

            if (count($bulanBelum) === 0) continue;

            $tagihanPerBulan = $sk->getTagihanPerBulan();
            $sisaBayar       = $tagihanPerBulan * count($bulanBelum);

            $belumLunas->push([
                'siswa_id'         => $siswa->id,
                'id_siswa'         => $siswa->id_siswa,
                'nama'             => $siswa->nama,
                'jenjang'          => $sk->kelas?->jenjang ?? $siswa->jenjang,
                'kelas'            => $sk->kelas?->nama ?? '-',
                'bulan_belum'      => $bulanBelum,
                'jumlah_bulan'     => count($bulanBelum),
                'tagihan_per_bulan'=> $tagihanPerBulan,
                'sisa_tagihan'     => $sisaBayar,
                'saldo_kredit'     => (float) $siswa->saldo_kredit,
                'net_tagihan'      => $sisaBayar, // kredit diabaikan, tunggakan = sisa_tagihan kotor
            ]);
        }

        // Sort: jenjang TK→SD→SMP, lalu nama kelas, lalu net_tagihan terbesar
        $jenjangOrderBelumLunas = ['TK' => 0, 'SD' => 1, 'SMP' => 2];
        $belumLunas = $belumLunas
            ->sortBy(function ($item) use ($jenjangOrderBelumLunas) {
                $jenjangIdx = $jenjangOrderBelumLunas[$item['jenjang']] ?? 9;
                return sprintf('%d|%s', $jenjangIdx, $item['kelas']);
            })
            ->values();

        return [
            'target'         => $targetPerJenjang,
            'setoran'        => $setoranRekap,
            'targetPerKelas' => $targetPerKelas,
            'belumLunas'     => $belumLunas,
            'tahunAjaran'    => $tahunAjaran,
            'tahunPelajaran' => $tahunPelajaran,
        ];
    }

    /**
     * Buat nama file download berdasarkan periode filter yang aktif.
     */
    private function buildNamaFile(string $prefix, array $filter): string
    {
        Carbon::setLocale('id');

        $parts = [$prefix];

        if (!empty($filter['jenjang'])) {
            $parts[] = strtolower($filter['jenjang']);
        }

        if (!empty($filter['kelas'])) {
            $parts[] = 'kelas-' . strtolower($filter['kelas']);
        }

        if (!empty($filter['bulan'])) {
            $parts[] = Carbon::createFromFormat('Y-m', $filter['bulan'])
                ->isoFormat('MMMM-YYYY');
        } elseif (!empty($filter['tanggal_dari']) || !empty($filter['tanggal_sampai'])) {
            if (!empty($filter['tanggal_dari']))   $parts[] = $filter['tanggal_dari'];
            if (!empty($filter['tanggal_sampai'])) $parts[] = 'sd_' . $filter['tanggal_sampai'];
        } else {
            $parts[] = str_replace('/', '-', $this->getTahunLabel($filter['tahun_pelajaran_id']));
        }

        $name = implode('_', $parts);

        return preg_replace('/[^\w\-]/', '_', $name);
    }

    /**
     * Bangun array $settingData untuk view cetak.
     */
    private function buildSettingData(string $jenjang): array
    {
        $all = Setting::allIndexed();

        $toBase64 = function (?string $path): ?string {
            if (!$path || !Storage::disk('public')->exists($path)) return null;
            $mime = Storage::disk('public')->mimeType($path);
            $data = base64_encode(Storage::disk('public')->get($path));
            return "data:{$mime};base64,{$data}";
        };

        if (empty($jenjang)) {
            $ref = $all['SD'] ?? $all['TK'] ?? $all['SMP'] ?? null;

            $namaYayasan = $ref?->nama_yayasan ?: 'Yayasan Pendidikan Kristen';
            $alamat      = collect([$ref?->alamat, $ref?->kota])->filter()->join(', ') ?: 'Lasem';
            $telepon     = $ref?->telepon ?: '';
            $kota        = $ref?->kota    ?: 'Lasem';

            return [
                'mode'              => 'yayasan',
                'nama_instansi'     => $namaYayasan,
                'nama_yayasan'      => $namaYayasan,
                'alamat'            => $alamat,
                'telepon'           => $telepon,
                'kota'              => $kota,
                'logo_b64'          => null,
                'ttd_kiri_jabatan'  => 'Ketua Yayasan',
                'ttd_kiri_nama'     => '',
                'ttd_kiri_nip'      => '',
                'ttd_kiri_b64'      => null,
                'ttd_kanan_jabatan' => 'Bendahara',
                'ttd_kanan_nama'    => '',
                'ttd_kanan_b64'     => null,
            ];
        }

        $s = $all[$jenjang] ?? Setting::forJenjang($jenjang);

        $namaYayasan = $s->nama_yayasan ?: 'Yayasan Pendidikan Kristen';
        $namaSekolah = $s->nama_sekolah ?: ($jenjang . ' Kristen Dorkas');
        $alamat      = collect([$s->alamat, $s->kota])->filter()->join(', ') ?: 'Lasem';
        $telepon     = $s->telepon ?: '';
        $kota        = $s->kota    ?: 'Lasem';

        return [
            'mode'              => 'jenjang',
            'nama_instansi'     => $namaSekolah,
            'nama_yayasan'      => $namaYayasan,
            'sub_instansi'      => 'Di bawah naungan ' . $namaYayasan,
            'alamat'            => $alamat,
            'telepon'           => $telepon,
            'kota'              => $kota,
            'logo_b64'          => $toBase64($s->logo),
            'ttd_kiri_jabatan'  => 'Kepala Sekolah',
            'ttd_kiri_nama'     => $s->nama_kepala_sekolah ?: '',
            'ttd_kiri_nip'      => $s->nip_kepala_sekolah  ?: '',
            'ttd_kiri_b64'      => $toBase64($s->tanda_tangan),
            'ttd_kanan_jabatan' => 'Tata Usaha',
            'ttd_kanan_nama'    => $s->nama_admin ?: '',
            'ttd_kanan_b64'     => null,
        ];
    }
}