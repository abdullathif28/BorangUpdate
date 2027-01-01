<?php

namespace App\Support;

/**
 * Indikator penilaian, sesuai dokumen "Tabel Indikator Borang Pelatihan".
 * Setiap indikator bernilai 10 poin, jadi nilai penuh satu sesi adalah 100.
 *
 * Kalimat boleh diubah. JANGAN mengubah urutan atau aspek indikator kalau sudah
 * ada nilai, karena nilai disimpan menurut urutannya (indikator ke-1 sampai ke-10).
 */
class IndikatorPenilaian
{
    public const ASPEK = ['afektif', 'kognitif', 'psikomotorik'];

    public static function jenis(string $jenis): array
    {
        return self::daftar()[$jenis] ?? abort(404);
    }

    /** Mengubah "1101000000" menjadi nilai tiap aspek. */
    public static function hitung(string $jenis, string $centang): array
    {
        $nilai = array_fill_keys(self::ASPEK, 0);
        foreach (self::jenis($jenis)['indikator'] as $i => [$aspek]) {
            $nilai[$aspek] += $centang[$i] === '1' ? 10 : 0;
        }

        return $nilai;
    }

    /**
     * Centang satu baris nilai. Nilai lama hanya menyimpan jumlah per aspek,
     * jadi centangnya diisi dari atas dan ditandai "lama".
     *
     * @return array{0: string, 1: bool} [centang, lama]
     */
    public static function centang(string $jenis, $baris): array
    {
        $jumlah = [];
        foreach (self::ASPEK as $a) {
            $jumlah[$a] = (int) $baris->$a;
        }

        $simpan = (string) ($baris->indikator ?? '');
        if (preg_match('/^[01]{10}$/', $simpan) && self::hitung($jenis, $simpan) === $jumlah) {
            return [$simpan, false];
        }

        $hasil = '';
        $sisa  = $jumlah;
        foreach (self::jenis($jenis)['indikator'] as [$aspek]) {
            $isi = $sisa[$aspek] >= 10;
            $sisa[$aspek] -= $isi ? 10 : 0;
            $hasil .= $isi ? '1' : '0';
        }

        return [$hasil, array_sum($jumlah) > 0];
    }

    public static function daftar(): array
    {
        return [
            'materi' => [
                'judul'     => 'Observasi Materi',
                'sebutan'   => 'Materi',
                'item'      => \App\Models\MateriPelatihan::class,
                'nama'      => 'nama_materi',
                'nilai'     => \App\Models\Observasi_Proses::class,
                'kunci'     => 'materi_id',
                'total'     => 'rata_rata',
                'absensi'   => 'materi',
                'indikator' => [
                    ['afektif', 'Menunjukkan kedisiplinan dan kesiapan dalam mengikuti penyampaian materi', 'Melihat apakah peserta datang tepat waktu dan sudah siap belajar.'],
                    ['afektif', 'Menghargai pemateri dan peserta lain selama kegiatan berlangsung', 'Melihat apakah peserta mendengarkan pemateri dan menghargai teman.'],
                    ['afektif', 'Menunjukkan perhatian dan konsentrasi terhadap materi yang disampaikan', 'Melihat apakah peserta memperhatikan materi dan tidak sibuk sendiri.'],
                    ['afektif', 'Aktif dan antusias dalam mengikuti proses pembelajaran', 'Melihat apakah peserta aktif bertanya atau menjawab.'],
                    ['kognitif', 'Mampu mengingat dan menyebutkan kembali poin-poin penting materi', 'Memberikan pertanyaan singkat tentang materi yang akan atau sudah dibahas.'],
                    ['kognitif', 'Mampu menjelaskan pemahaman terhadap materi yang telah disampaikan', 'Meminta peserta menjelaskan kembali materi dengan kata-katanya sendiri.'],
                    ['psikomotorik', 'Mampu mencatat informasi penting selama penyampaian materi', 'Melihat apakah peserta mencatat hal-hal penting.'],
                    ['psikomotorik', 'Mampu mengikuti tahapan kegiatan pembelajaran hingga selesai', 'Mengamati apakah peserta mengikuti setiap rangkaian kegiatan pembelajaran dari awal hingga akhir sesuai arahan fasilitator.'],
                    ['psikomotorik', 'Mampu menyusun informasi materi secara sistematis', 'Memeriksa apakah catatan peserta rapi dan mudah dipahami.'],
                    ['psikomotorik', 'Mampu menyampaikan pertanyaan atau tanggapan yang relevan terhadap materi', 'Melihat apakah peserta mengajukan pertanyaan atau memberikan tanggapan yang sesuai.'],
                ],
            ],
            'pendalaman' => [
                'judul'     => 'Pendalaman Materi',
                'sebutan'   => 'Materi',
                'item'      => \App\Models\MateriPelatihan::class,
                'nama'      => 'nama_materi',
                'nilai'     => \App\Models\ObservasiPendalaman::class,
                'kunci'     => 'materi_id',
                'total'     => 'jumlah',
                'absensi'   => 'pendalaman',
                'indikator' => [
                    ['afektif', 'Menunjukkan kesungguhan dalam mengikuti proses pendalaman materi', 'Melihat apakah peserta mengikuti diskusi dengan serius.'],
                    ['afektif', 'Menghargai perbedaan pendapat selama diskusi berlangsung', 'Melihat apakah peserta mau mendengarkan pendapat yang berbeda.'],
                    ['afektif', 'Menunjukkan sikap terbuka terhadap kritik, saran, dan masukan', 'Melihat apakah peserta menerima kritik dan saran dengan baik.'],
                    ['afektif', 'Menunjukkan tanggung jawab dalam menjalankan tugas kelompok', 'Melihat apakah peserta menjalankan tugas yang diberikan dalam kelompok.'],
                    ['kognitif', 'Mampu menganalisis persoalan berdasarkan materi yang telah dipelajari', 'Memberikan contoh masalah dan meminta peserta membahas penyebabnya.'],
                    ['kognitif', 'Mampu merumuskan kesimpulan atau solusi berdasarkan hasil pendalaman materi', 'Meminta peserta menyampaikan kesimpulan atau solusi dari hasil diskusi.'],
                    ['psikomotorik', 'Mampu mengemukakan pendapat atau gagasan secara sistematis', 'Melihat apakah peserta berani menyampaikan pendapat.'],
                    ['psikomotorik', 'Mampu mengidentifikasi dan mengelompokkan permasalahan yang dibahas', 'Melihat apakah peserta dapat menemukan masalah utama dalam pembahasan.'],
                    ['psikomotorik', 'Mampu menyusun hasil diskusi dalam bentuk catatan atau laporan', 'Memeriksa hasil diskusi atau catatan kelompok.'],
                    ['psikomotorik', 'Mampu mempresentasikan hasil pendalaman materi dengan baik', 'Meminta peserta mempresentasikan hasil diskusi di depan kelompok.'],
                ],
            ],
            'imamah' => [
                'judul'     => 'Imamah dan Kajian',
                'sebutan'   => 'Kegiatan',
                'item'      => \App\Models\Imamah_kajian::class,
                'nama'      => 'nama_kajian',
                'nilai'     => \App\Models\Observasi_Imamah_kajian::class,
                'kunci'     => 'imamah_id',
                'total'     => 'jumlah',
                'absensi'   => 'imamah',
                'indikator' => [
                    ['afektif', 'Menunjukkan kekhusyukan dan kesungguhan selama mengikuti kegiatan keagamaan', 'Melihat apakah peserta mengikuti kajian atau ibadah dengan sungguh-sungguh.'],
                    ['afektif', 'Menunjukkan sikap hormat dan adab yang baik selama kajian atau ibadah berlangsung', 'Melihat apakah peserta menjaga sikap dan ketertiban selama kegiatan.'],
                    ['afektif', 'Menunjukkan kesadaran dan ketertarikan dalam menghayati nilai-nilai keislaman', 'Melihat apakah peserta menyimak dan menunjukkan ketertarikan pada kajian.'],
                    ['kognitif', 'Mampu membaca atau melafalkan ayat Al-Qur’an dengan baik dan benar', 'Meminta peserta membaca ayat Al-Qur’an yang sedang dipelajari.'],
                    ['kognitif', 'Mampu memahami makna atau kandungan ayat yang dikaji', 'Menanyakan arti atau isi ayat yang dibahas.'],
                    ['kognitif', 'Mampu mengidentifikasi pesan moral dan nilai-nilai keislaman dalam ayat yang dipelajari', 'Meminta peserta menyebutkan pesan atau pelajaran dari ayat tersebut.'],
                    ['kognitif', 'Mampu menghubungkan kandungan ayat dengan permasalahan atau kehidupan sehari-hari', 'Menanyakan contoh penerapan isi ayat dalam kehidupan sehari-hari.'],
                    ['psikomotorik', 'Mampu melaksanakan ibadah sesuai tuntunan yang dipelajari', 'Melihat peserta mempraktikkan ibadah jika ada sesi praktik.'],
                    ['psikomotorik', 'Mampu mengikuti rangkaian kegiatan ibadah atau keagamaan sesuai arahan', 'Melihat apakah peserta mengikuti urutan dan tata cara ibadah dengan benar.'],
                    ['psikomotorik', 'Mampu menyampaikan hasil refleksi atau penerapan nilai-nilai keislaman secara lisan maupun tulisan', 'Meminta peserta menceritakan pelajaran yang didapat dari kegiatan.'],
                ],
            ],
            'games' => [
                'judul'     => 'Games',
                'sebutan'   => 'Game',
                'item'      => \App\Models\games::class,
                'nama'      => 'nama_games',
                'nilai'     => \App\Models\Observasi_games::class,
                'kunci'     => 'games_id',
                'total'     => 'jumlah',
                'absensi'   => 'games',
                'indikator' => [
                    ['afektif', 'Menunjukkan antusiasme dan semangat dalam mengikuti permainan', 'Melihat apakah peserta bersemangat mengikuti permainan.'],
                    ['afektif', 'Menunjukkan sikap sportif dalam menerima kemenangan maupun kekalahan', 'Melihat apakah peserta menerima kemenangan dan kekalahan dengan baik.'],
                    ['afektif', 'Menunjukkan kerja sama dan kepedulian terhadap anggota kelompok', 'Melihat apakah peserta saling membantu dan bekerja sama.'],
                    ['afektif', 'Mematuhi aturan dan instruksi selama permainan berlangsung', 'Melihat apakah peserta mengikuti aturan permainan.'],
                    ['kognitif', 'Mampu memahami aturan dan mekanisme permainan', 'Meminta peserta menjelaskan aturan permainan sebelum dimulai.'],
                    ['kognitif', 'Mampu menyusun strategi untuk menyelesaikan tantangan permainan', 'Menanyakan strategi yang akan digunakan oleh peserta atau kelompok.'],
                    ['psikomotorik', 'Mampu melaksanakan instruksi permainan dengan tepat', 'Melihat apakah peserta menjalankan instruksi permainan dengan benar.'],
                    ['psikomotorik', 'Mampu menunjukkan ketangkasan dan koordinasi dalam menyelesaikan tantangan', 'Melihat ketangkasan peserta saat melakukan tantangan permainan.'],
                    ['psikomotorik', 'Mampu bekerja sama secara aktif dalam menyelesaikan permainan kelompok', 'Melihat apakah setiap anggota ikut membantu menyelesaikan tantangan.'],
                    ['psikomotorik', 'Mampu menyelesaikan tantangan permainan secara efektif sesuai waktu yang ditentukan', 'Melihat apakah peserta menyelesaikan tantangan sesuai waktu yang diberikan.'],
                ],
            ],
        ];
    }
}
