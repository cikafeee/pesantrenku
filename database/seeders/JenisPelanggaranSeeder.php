<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class JenisPelanggaranSeeder extends Seeder
{
    public function run(): void
    {
        $table = Schema::hasTable('jenis_pelanggaran')
            ? 'jenis_pelanggaran'
            : 'jenis_pelanggarans';

        $poinColumn = Schema::hasColumn($table, 'poin') ? 'poin' : null;

        if (!$poinColumn && Schema::hasColumn($table, 'poin_negatif')) {
            $poinColumn = 'poin_negatif';
        }

        if (!$poinColumn && Schema::hasColumn($table, 'bobot_poin')) {
            $poinColumn = 'bobot_poin';
        }

        if (!$poinColumn) {
            throw new \Exception('Kolom poin tidak ditemukan. Pastikan ada kolom poin / poin_negatif / bobot_poin di tabel jenis_pelanggaran.');
        }

        $kategoriColumn = 'kategori_pelanggaran';

        $kodeKategoriMap = [
            'Kehadiran dan Kegiatan Belajar Mengajar' => 'A',
            'Seragam Kepesantrenan dan Pakaian' => 'B',
            'Kepribadian' => 'C',
            'Ibadah' => 'D',
            'Merokok' => 'E',
            'Bacaan, Gambar, dan Film Porno' => 'F',
            'Narkoba dan Minuman Keras' => 'G',
            'Senjata Tajam dan Senjata Api' => 'H',
            'Perkelahian dan Tawuran' => 'I',
            'Intimidasi, Ancaman, dan Penganiayaan' => 'J',
            'Kebersihan dan Kenyamanan Pesantren' => 'K',
            'Keluar Masuk Pesantren' => 'L',
            'Tahfizh' => 'M',
            'Bahasa' => 'N',
        ];

        $data = [
            // A. KEHADIRAN DAN KEGIATAN BELAJAR MENGAJAR
            ['kategori' => 'Kehadiran dan Kegiatan Belajar Mengajar', 'nama' => 'Terlambat datang di kelas - Kedatangan pukul 07.45 - 08.30', 'poin' => 2],
            ['kategori' => 'Kehadiran dan Kegiatan Belajar Mengajar', 'nama' => 'Terlambat datang di kelas - Kedatangan pukul 08.31 ke atas', 'poin' => 3],
            ['kategori' => 'Kehadiran dan Kegiatan Belajar Mengajar', 'nama' => 'Tidak masuk kelas tanpa keterangan dan atau membolos', 'poin' => 5],
            ['kategori' => 'Kehadiran dan Kegiatan Belajar Mengajar', 'nama' => 'Memalsukan informasi telepon, surat, SMS, WA, Line dan lainnya untuk keperluan izin dari pesantren', 'poin' => 5],
            ['kategori' => 'Kehadiran dan Kegiatan Belajar Mengajar', 'nama' => 'Izin keluar kelas dan tidak kembali lagi ke kelas tanpa keterangan', 'poin' => 3],
            ['kategori' => 'Kehadiran dan Kegiatan Belajar Mengajar', 'nama' => 'Meninggalkan kelas tanpa izin sebelum jam pulang kelas', 'poin' => 5],
            ['kategori' => 'Kehadiran dan Kegiatan Belajar Mengajar', 'nama' => 'Tidak mengerjakan tugas', 'poin' => 2],
            ['kategori' => 'Kehadiran dan Kegiatan Belajar Mengajar', 'nama' => 'Tidak membawa buku pelajaran sesuai jadwal', 'poin' => 1],
            ['kategori' => 'Kehadiran dan Kegiatan Belajar Mengajar', 'nama' => 'Tidak mengikuti kegiatan-kegiatan Kepesantrenan tanpa keterangan', 'poin' => 5],
            ['kategori' => 'Kehadiran dan Kegiatan Belajar Mengajar', 'nama' => 'Meninggalkan perlengkapan belajar di area sekolah', 'poin' => 2],
            ['kategori' => 'Kehadiran dan Kegiatan Belajar Mengajar', 'nama' => 'Membuat pakaian, seragam, dan sejenisnya tanpa seizin pesantren', 'poin' => 5],
            ['kategori' => 'Kehadiran dan Kegiatan Belajar Mengajar', 'nama' => 'Kunjungan orangtua atau dijenguk', 'poin' => 3],

            // B. SERAGAM KEPESANTRENAN & PAKAIAN
            ['kategori' => 'Seragam Kepesantrenan dan Pakaian', 'nama' => 'Tidak memakai seragam sekolah lengkap sesuai jadwal dan ketentuan sekolah', 'poin' => 2],
            ['kategori' => 'Seragam Kepesantrenan dan Pakaian', 'nama' => 'Tidak memakai peci ketika shalat', 'poin' => 1],
            ['kategori' => 'Seragam Kepesantrenan dan Pakaian', 'nama' => 'Tidak memakai sarung atau gamis sesuai ketentuan pesantren', 'poin' => 2],
            ['kategori' => 'Seragam Kepesantrenan dan Pakaian', 'nama' => 'Memakai kaos dan training ketika shalat', 'poin' => 2],
            ['kategori' => 'Seragam Kepesantrenan dan Pakaian', 'nama' => 'Memakai celana pendek, ketat dan celana jeans di area pesantren', 'poin' => 2],
            ['kategori' => 'Seragam Kepesantrenan dan Pakaian', 'nama' => 'Memakai topi di area pesantren', 'poin' => 1],

            // C. KEPRIBADIAN
            ['kategori' => 'Kepribadian', 'nama' => 'Santri mengenakan perhiasan gelang, cincin, kalung, anting', 'poin' => 5],
            ['kategori' => 'Kepribadian', 'nama' => 'Melukis, mewarnai, menggambar pada bagian tubuh bertato baik temporal maupun permanen', 'poin' => 10],
            ['kategori' => 'Kepribadian', 'nama' => 'Melukis, mewarnai, menggambar pada bagian tubuh memakai spidol atau alat tulis sejenisnya', 'poin' => 2],
            ['kategori' => 'Kepribadian', 'nama' => 'Mengecat rambut atau mewarnai rambut baik temporer maupun permanen', 'poin' => 10],
            ['kategori' => 'Kepribadian', 'nama' => 'Berbicara kotor dan kasar', 'poin' => 2],
            ['kategori' => 'Kepribadian', 'nama' => 'Tidak sopan kepada pimpinan pesantren, guru, pegawai, atau tamu pesantren', 'poin' => 10],
            ['kategori' => 'Kepribadian', 'nama' => 'Melakukan tindakan yang tidak sopan kepada pimpinan pesantren, guru, pegawai, atau tamu pesantren', 'poin' => 15],
            ['kategori' => 'Kepribadian', 'nama' => 'Melakukan pemerasan terhadap santri dan pihak lain', 'poin' => 10],
            ['kategori' => 'Kepribadian', 'nama' => 'Melakukan pencurian besar milik pesantren atau santri', 'poin' => 30],
            ['kategori' => 'Kepribadian', 'nama' => 'Melakukan pencurian sedang milik pesantren atau santri', 'poin' => 15],
            ['kategori' => 'Kepribadian', 'nama' => 'Melakukan pencurian kecil milik pesantren atau santri', 'poin' => 10],
            ['kategori' => 'Kepribadian', 'nama' => 'Melakukan perbuatan pencemaran nama baik pesantren, baik dilakukan di dalam maupun di luar pesantren', 'poin' => 10],
            ['kategori' => 'Kepribadian', 'nama' => 'Melakukan pemalsuan tanda tangan pimpinan pesantren', 'poin' => 10],
            ['kategori' => 'Kepribadian', 'nama' => 'Melakukan pemalsuan tanda tangan guru dan pegawai', 'poin' => 5],
            ['kategori' => 'Kepribadian', 'nama' => 'Melakukan pemalsuan tanda tangan orangtua atau wali santri', 'poin' => 5],
            ['kategori' => 'Kepribadian', 'nama' => 'Melakukan pemalsuan tanda tangan sesama santri', 'poin' => 5],
            ['kategori' => 'Kepribadian', 'nama' => 'Melakukan perjudian di lingkungan pesantren', 'poin' => 15],
            ['kategori' => 'Kepribadian', 'nama' => 'Melakukan permainan yang mendekati perjudian di lingkungan pesantren', 'poin' => 5],
            ['kategori' => 'Kepribadian', 'nama' => 'Melakukan perbuatan asusila', 'poin' => 100],
            ['kategori' => 'Kepribadian', 'nama' => 'Menggunakan buku catatan yang bergambar, simbol-simbol dan bertuliskan tidak Islami', 'poin' => 2],
            ['kategori' => 'Kepribadian', 'nama' => 'Berambut panjang dan bercukur yang tidak Islami', 'poin' => 5],
            ['kategori' => 'Kepribadian', 'nama' => 'Menulis dan mencoret-coret di tempat yang tidak lazim', 'poin' => 5],
            ['kategori' => 'Kepribadian', 'nama' => 'Mengghosob atau memakai barang orang lain tanpa izin', 'poin' => 2],
            ['kategori' => 'Kepribadian', 'nama' => 'Menfitnah orang lain', 'poin' => 10],
            ['kategori' => 'Kepribadian', 'nama' => 'Menjalin komunikasi dengan lawan jenis yang bukan mahram', 'poin' => 10],
            ['kategori' => 'Kepribadian', 'nama' => 'Jual beli sesama santri', 'poin' => 5],
            ['kategori' => 'Kepribadian', 'nama' => 'Nongkrong di pos security', 'poin' => 2],
            ['kategori' => 'Kepribadian', 'nama' => 'Berbohong', 'poin' => 3],
            ['kategori' => 'Kepribadian', 'nama' => 'Titip jajan ke security', 'poin' => 2],

            // D. IBADAH
            ['kategori' => 'Ibadah', 'nama' => 'Terlambat shalat jamaah atau masbuq', 'poin' => 2],
            ['kategori' => 'Ibadah', 'nama' => 'Tidak mengikuti kegiatan Alquran', 'poin' => 5],
            ['kategori' => 'Ibadah', 'nama' => 'Tidak shaum sunnah yang ditetapkan pesantren tanpa udzur syar’i', 'poin' => 5],
            ['kategori' => 'Ibadah', 'nama' => 'Bermua’malah yang tidak Islami', 'poin' => 2],
            ['kategori' => 'Ibadah', 'nama' => 'Tidak memakai sarung, baju koko/gamis, dan peci untuk shalat subuh, Magrib, dan isya’ sedangkan shalat dhuhur dan ashar boleh memakai celana', 'poin' => 2],
            ['kategori' => 'Ibadah', 'nama' => 'Tidak shalat fardhu berjamaah tepat waktu', 'poin' => 3],
            ['kategori' => 'Ibadah', 'nama' => 'Membuat keributan dalam ibadah, belajar, istirahat/tidur dan kegiatan', 'poin' => 2],
            ['kategori' => 'Ibadah', 'nama' => 'Tidak mengikuti kegiatan halaqah tanpa izin syar’i', 'poin' => 5],
            ['kategori' => 'Ibadah', 'nama' => 'Menyalahgunakan perizinan halaqah', 'poin' => 5],
            ['kategori' => 'Ibadah', 'nama' => 'Tidak shalat fardhu dengan sengaja', 'poin' => 10],
            ['kategori' => 'Ibadah', 'nama' => 'Tidak shaum Ramadhan tanpa udzur syar’i', 'poin' => 10],

            // E. MEROKOK
            ['kategori' => 'Merokok', 'nama' => 'Membawa rokok ke pesantren', 'poin' => 20],
            ['kategori' => 'Merokok', 'nama' => 'Merokok di dalam lingkungan pesantren', 'poin' => 30],
            ['kategori' => 'Merokok', 'nama' => 'Merokok di luar lingkungan pesantren dan teridentifikasi langsung sebagai santri Pesantren Madinatul Quran', 'poin' => 20],
            ['kategori' => 'Merokok', 'nama' => 'Merokok di luar lingkungan pesantren dan teridentifikasi tidak langsung sebagai santri Pesantren Madinatul Quran', 'poin' => 10],

            // F. BACAAN, GAMBAR, DAN FILM PORNO
            ['kategori' => 'Bacaan, Gambar, dan Film Porno', 'nama' => 'Membawa alat komunikasi ke pesantren atau HP', 'poin' => 15],
            ['kategori' => 'Bacaan, Gambar, dan Film Porno', 'nama' => 'Membawa alat elektronik laptop, camera, MP4, MP3 dan sejenisnya ke pesantren', 'poin' => 5],
            ['kategori' => 'Bacaan, Gambar, dan Film Porno', 'nama' => 'Membawa soft file, buku, majalah, tabloid, foto, film, gambar, surat kabar, kaset, DVD, VCD, digital electronic yang bersifat porno', 'poin' => 15],
            ['kategori' => 'Bacaan, Gambar, dan Film Porno', 'nama' => 'Memperjualbelikan atau meminjamkan soft file, buku, majalah, tabloid, foto, film, gambar, surat kabar, kaset, DVD, VCD, digital electronic yang bersifat porno', 'poin' => 15],
            ['kategori' => 'Bacaan, Gambar, dan Film Porno', 'nama' => 'Menonton atau melihat soft file, buku, majalah, tabloid, foto, film, gambar, surat kabar, kaset, DVD, VCD, digital electronic yang bersifat porno', 'poin' => 25],
            ['kategori' => 'Bacaan, Gambar, dan Film Porno', 'nama' => 'Melakukan tindakan perekaman foto, video dan media lainnya yang bersifat pornografi dan pornoaksi', 'poin' => 30],
            ['kategori' => 'Bacaan, Gambar, dan Film Porno', 'nama' => 'Meminjam HP ke security', 'poin' => 5],

            // G. NARKOBA DAN MINUMAN KERAS
            ['kategori' => 'Narkoba dan Minuman Keras', 'nama' => 'Membawa miras dan atau narkoba dalam lingkungan pesantren', 'poin' => 100],
            ['kategori' => 'Narkoba dan Minuman Keras', 'nama' => 'Membawa miras dan atau narkoba di saat kegiatan di dalam atau di luar pesantren', 'poin' => 100],
            ['kategori' => 'Narkoba dan Minuman Keras', 'nama' => 'Mengkonsumsi miras dan atau narkoba di dalam lingkungan pesantren', 'poin' => 100],
            ['kategori' => 'Narkoba dan Minuman Keras', 'nama' => 'Mengkonsumsi miras dan atau narkoba di saat kegiatan di dalam atau di luar pesantren', 'poin' => 100],
            ['kategori' => 'Narkoba dan Minuman Keras', 'nama' => 'Membawa dan mengkonsumsi miras dan atau narkoba dalam lingkungan pesantren', 'poin' => 100],
            ['kategori' => 'Narkoba dan Minuman Keras', 'nama' => 'Membawa dan mengkonsumsi miras dan atau narkoba di saat kegiatan di dalam atau di luar pesantren', 'poin' => 100],
            ['kategori' => 'Narkoba dan Minuman Keras', 'nama' => 'Memperjualbelikan atau mengedarkan miras dan atau narkoba baik di dalam kepesantrenan maupun di luar pesantren', 'poin' => 100],

            // H. SENJATA TAJAM DAN SENJATA API
            ['kategori' => 'Senjata Tajam dan Senjata Api', 'nama' => 'Membawa senjata tajam dan atau senjata api yang tidak berhubungan dengan alat pembelajaran ke dalam lingkungan pesantren', 'poin' => 15],
            ['kategori' => 'Senjata Tajam dan Senjata Api', 'nama' => 'Memperjualbelikan senjata tajam dan atau senjata api di lingkungan pesantren', 'poin' => 20],
            ['kategori' => 'Senjata Tajam dan Senjata Api', 'nama' => 'Menggunakan senjata tajam dan atau senjata api untuk mengancam', 'poin' => 25],
            ['kategori' => 'Senjata Tajam dan Senjata Api', 'nama' => 'Menggunakan senjata tajam dan atau senjata api untuk mengancam serta melukai orang lain', 'poin' => 100],

            // I. PERKELAHIAN DAN TAWURAN
            ['kategori' => 'Perkelahian dan Tawuran', 'nama' => 'Menjadi pemicu keributan dan atau perkelahian', 'poin' => 15],
            ['kategori' => 'Perkelahian dan Tawuran', 'nama' => 'Melakukan perkelahian fisik maupun non fisik antar santri/kelas/kelompok dalam pesantren yang dapat menimbulkan keresahan pesantren dan lingkungan pesantren', 'poin' => 20],
            ['kategori' => 'Perkelahian dan Tawuran', 'nama' => 'Melakukan perkelahian dan atau tawuran antar pesantren atau kelompok luar pesantren', 'poin' => 30],

            // J. INTIMIDASI, ANCAMAN, DAN PENGANIAYAAN
            ['kategori' => 'Intimidasi, Ancaman, dan Penganiayaan', 'nama' => 'Mengintimidasi atau mengancam sesama santri', 'poin' => 10],
            ['kategori' => 'Intimidasi, Ancaman, dan Penganiayaan', 'nama' => 'Bullying verbal', 'poin' => 5],
            ['kategori' => 'Intimidasi, Ancaman, dan Penganiayaan', 'nama' => 'Menganiaya atau mengeroyok sesama santri', 'poin' => 30],
            ['kategori' => 'Intimidasi, Ancaman, dan Penganiayaan', 'nama' => 'Mengintimidasi atau mengancam pimpinan pesantren, wali kelas, guru, dan pegawai lainnya', 'poin' => 30],
            ['kategori' => 'Intimidasi, Ancaman, dan Penganiayaan', 'nama' => 'Menggunakan fasilitas pesantren tanpa izin', 'poin' => 5],
            ['kategori' => 'Intimidasi, Ancaman, dan Penganiayaan', 'nama' => 'Berbuat tidak sopan kepada pimpinan pesantren, wali kelas, guru, musyrif dan pegawai lainnya', 'poin' => 15],

            // K. KEBERSIHAN DAN KENYAMANAN PESANTREN
            ['kategori' => 'Kebersihan dan Kenyamanan Pesantren', 'nama' => 'Merusak fasilitas milik kepesantrenan atau mengganti', 'poin' => 5],
            ['kategori' => 'Kebersihan dan Kenyamanan Pesantren', 'nama' => 'Tidak pakai sandal atau nyeker di halaman pesantren dan tempat-tempat tertentu', 'poin' => 2],
            ['kategori' => 'Kebersihan dan Kenyamanan Pesantren', 'nama' => 'Buang sampah sembarangan', 'poin' => 2],
            ['kategori' => 'Kebersihan dan Kenyamanan Pesantren', 'nama' => 'Tidak melaksanakan piket asrama', 'poin' => 2],
            ['kategori' => 'Kebersihan dan Kenyamanan Pesantren', 'nama' => 'Tidak melaksanakan piket rayon', 'poin' => 3],
            ['kategori' => 'Kebersihan dan Kenyamanan Pesantren', 'nama' => 'Tidak mengikuti kerja bakti mingguan', 'poin' => 3],
            ['kategori' => 'Kebersihan dan Kenyamanan Pesantren', 'nama' => 'Makan bukan pada tempatnya', 'poin' => 2],
            ['kategori' => 'Kebersihan dan Kenyamanan Pesantren', 'nama' => 'Meninggalkan piring bukan pada tempatnya', 'poin' => 2],
            ['kategori' => 'Kebersihan dan Kenyamanan Pesantren', 'nama' => 'Tidak meletakkan sendal atau sepatu pada tempatnya', 'poin' => 2],
            ['kategori' => 'Kebersihan dan Kenyamanan Pesantren', 'nama' => 'Tidak mengambil laundry tepat pada waktunya atau denda', 'poin' => 2],
            ['kategori' => 'Kebersihan dan Kenyamanan Pesantren', 'nama' => 'Tidak memakai sprey dan sarung bantal', 'poin' => 2],
            ['kategori' => 'Kebersihan dan Kenyamanan Pesantren', 'nama' => 'Pakaian pribadi yang tidak bernama', 'poin' => 2],
            ['kategori' => 'Kebersihan dan Kenyamanan Pesantren', 'nama' => 'Meletakkan pakaian bukan pada tempatnya di luar asrama', 'poin' => 2],

            // L. KELUAR MASUK PESANTREN
            ['kategori' => 'Keluar Masuk Pesantren', 'nama' => 'Terlambat datang ke pesantren dari waktu yang telah ditentukan dengan tanpa keterangan syar’i (dibotak)', 'poin' => 10],
            ['kategori' => 'Keluar Masuk Pesantren', 'nama' => 'Keluar area pesantren tanpa izin (dibotak)', 'poin' => 15],

            // M. TAHFIZH
            ['kategori' => 'Tahfizh', 'nama' => 'Terlambat datang ke Halaqah', 'poin' => 3],
            ['kategori' => 'Tahfizh', 'nama' => 'Tidak mengikuti Halaqah', 'poin' => 5],
            ['kategori' => 'Tahfizh', 'nama' => 'Tidak setoran', 'poin' => 3],
            // ['kategori' => 'Tahfizh', 'nama' => 'Tidak ikut Klinik Tahfizh bagi yang masuk klinik', 'poin' => 5],

            // N. BAHASA
            ['kategori' => 'Bahasa', 'nama' => 'Menggunakan bahasa tidak sesuai jadwal', 'poin' => 2],
            ['kategori' => 'Bahasa', 'nama' => 'Menggunakan bahasa Indonesia', 'poin' => 1],
            ['kategori' => 'Bahasa', 'nama' => 'Tidak membawa buku saat kegiatan bahasa', 'poin' => 2],
            ['kategori' => 'Bahasa', 'nama' => 'Telat mengikuti kegiatan bahasa', 'poin' => 1],
            ['kategori' => 'Bahasa', 'nama' => 'Tidak mengikuti kegiatan bahasa', 'poin' => 3],
            ['kategori' => 'Bahasa', 'nama' => 'Tidak menyetorkan buku catatan saat pengecekan', 'poin' => 3],
            ['kategori' => 'Bahasa', 'nama' => 'Tidak melaporkan I’dad ke Bagian Bahasa', 'poin' => 1],
            ['kategori' => 'Bahasa', 'nama' => 'Tidak meminta tanda tangan Muraqib', 'poin' => 2],
            ['kategori' => 'Bahasa', 'nama' => 'Menggunakan bahasa kotor/hewan/rusak/kasar', 'poin' => 3],
            ['kategori' => 'Bahasa', 'nama' => 'Menggunakan bahasa daerah', 'poin' => 2],
        ];

        foreach ($data as $item) {
            $kodeKategori = $kodeKategoriMap[$item['kategori']] ?? '-';

            $payload = [
                $poinColumn => $item['poin'],
                'kode_kategori' => $kodeKategori,
                'nama_kategori' => $item['kategori'],
                'kategori_pelanggaran' => $item['kategori'],
                'updated_at' => now(),
                'created_at' => now(),
            ];

            DB::table($table)->updateOrInsert(
                [
                    'nama_pelanggaran' => $item['nama'],
                ],
                $payload
            );
        }
    }
}
