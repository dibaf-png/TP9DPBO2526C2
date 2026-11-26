<?php

require_once __DIR__ . '/KontrakView.php'; //Impor interface KontrakView sebagai kontrak method wajib

class ViewBgCheck implements KontrakView { //Class View pasif untuk merender template HTML modul Background Check
    private string $skinPath; //Properti penyimpan jalur file template halaman utama daftar data
    private string $formPath; //Properti penyimpan jalur file template halaman form tambah/ubah

    public function __construct(string $skinPath = '', string $formPath = '') { //Konstruktor untuk menentukan lokasi file template HTML
        $this->skinPath = $skinPath ?: __DIR__ . '/../template/skin_bgcheck.html'; //Gunakan jalur kustom jika dikirim, atau default ke template/skin_bgcheck.html
        $this->formPath = $formPath ?: __DIR__ . '/../template/form_bgcheck.html'; //Gunakan jalur kustom jika dikirim, atau default ke template/form_bgcheck.html
    }

    public function renderDaftar(string $tableRowsHtml, int $totalData): string { //Merender halaman utama daftar background check
        $template = file_get_contents($this->skinPath); //Baca seluruh isi file HTML skin_bgcheck.html sebagai string

        $tokens = [ //Peta pasangan placeholder template dan nilai penggantinya
            '{{TABLE_ROWS}}' => $tableRowsHtml, //Ganti placeholder baris tabel dengan HTML <tr> hasil olahan Presenter
            '{{TOTAL_DATA}}' => (string)$totalData, //Ganti placeholder total data dengan jumlah baris pemeriksaan
        ];

        return str_replace(array_keys($tokens), array_values($tokens), $template); //Ganti semua placeholder di template dan kembalikan HTML utuh
    }

    public function renderForm(string $title, string $action, array $formData = []): string { //Merender halaman form tambah/edit background check
        $template = file_get_contents($this->formPath); //Baca seluruh isi file HTML form_bgcheck.html sebagai string

        $jenis = $formData['jenisVerifikasi'] ?? 'Riwayat Kerja'; //Ambil nilai jenis verifikasi lama saat edit (default 'Riwayat Kerja' saat tambah baru)
        $hasil = $formData['hasilVerifikasi'] ?? 'Dalam Proses'; //Ambil nilai hasil verifikasi lama saat edit (default 'Dalam Proses' saat tambah baru)

        $tokens = [ //Peta pasangan placeholder form dan nilai prefill yang aman dari XSS
            '{{FORM_TITLE}}'          => htmlspecialchars($title), //Isi judul dinamis form (Tambah / Ubah)
            '{{ACTION}}'              => htmlspecialchars($action), //Isi nilai input hidden action ('tambah' atau 'ubah')
            '{{ID}}'                  => htmlspecialchars((string)($formData['id'] ?? '')), //Isi ID data saat edit (kosong saat tambah baru)
            '{{KANDIDAT_OPTIONS}}'    => $formData['kandidatOptions'] ?? '', //Sisipkan tag <option> daftar kandidat dari Presenter
            '{{SEL_RIWAYAT_KERJA}}'   => ($jenis === 'Riwayat Kerja') ? 'selected' : '', //Tandai opsi 'Riwayat Kerja' terpilih jika nilainya cocok
            '{{SEL_IJAZAH}}'          => ($jenis === 'Ijazah Pendidikan') ? 'selected' : '', //Tandai opsi 'Ijazah Pendidikan' terpilih jika nilainya cocok
            '{{SEL_SKCK}}'            => ($jenis === 'SKCK') ? 'selected' : '', //Tandai opsi 'SKCK' terpilih jika nilainya cocok
            '{{SEL_REFERENSI}}'       => ($jenis === 'Referensi Atasan') ? 'selected' : '', //Tandai opsi 'Referensi Atasan' terpilih jika nilainya cocok
            '{{INSTANSI_KONTAK}}'     => htmlspecialchars($formData['instansiKontak'] ?? ''), //Isi kolom teks instansi/kontak dengan data lama jika ada
            '{{TANGGAL_PENGECEKAN}}'  => htmlspecialchars($formData['tanggalPengecekan'] ?? date('Y-m-d')), //Isi input tanggal dengan data lama atau tanggal hari ini
            '{{SEL_TERVERIFIKASI}}'   => ($hasil === 'Terverifikasi') ? 'selected' : '', //Tandai opsi 'Terverifikasi' terpilih jika status cocok
            '{{SEL_DALAM_PROSES}}'    => ($hasil === 'Dalam Proses') ? 'selected' : '', //Tandai opsi 'Dalam Proses' terpilih jika status cocok
            '{{SEL_BERMASALAH}}'      => ($hasil === 'Bermasalah') ? 'selected' : '', //Tandai opsi 'Bermasalah' terpilih jika status cocok
        ];

        return str_replace(array_keys($tokens), array_values($tokens), $template); //Ganti seluruh placeholder di template form dan kembalikan HTML siap tampil
    }
}
?>