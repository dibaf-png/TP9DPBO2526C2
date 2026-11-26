<?php

require_once __DIR__ . '/KontrakView.php'; //Impor interface KontrakView sebagai kontrak method wajib

class ViewKandidat implements KontrakView { //Class View pasif untuk merender template HTML modul Data Kandidat
    private string $skinPath; //Properti private menyimpan jalur file template halaman utama daftar kandidat
    private string $formPath; //Properti private menyimpan jalur file template halaman form tambah/ubah kandidat

    public function __construct(string $skinPath = '', string $formPath = '') { //Konstruktor untuk menentukan lokasi file template HTML
        $this->skinPath = $skinPath ?: __DIR__ . '/../template/skin.html'; //Gunakan jalur kustom jika dikirim, atau default ke template/skin.html
        $this->formPath = $formPath ?: __DIR__ . '/../template/form.html'; //Gunakan jalur kustom jika dikirim, atau default ke template/form.html
    }

    public function renderDaftar(string $tableRowsHtml, int $totalData): string { //Merender halaman utama daftar kandidat
        $template = file_get_contents($this->skinPath); //Baca seluruh isi file HTML skin.html sebagai string

        $tokens = [ //Peta pasangan placeholder template dan nilai penggantinya
            '{{TABLE_ROWS}}' => $tableRowsHtml, //Ganti placeholder baris tabel dengan HTML <tr> hasil olahan PresenterKandidat
            '{{TOTAL_DATA}}' => (string)$totalData, //Ganti placeholder total data dengan jumlah baris kandidat
        ];

        return str_replace(array_keys($tokens), array_values($tokens), $template); //Ganti semua placeholder di template dan kembalikan HTML utuh
    }

    public function renderForm(string $title, string $action, array $formData = []): string { //Merender halaman form tambah/edit kandidat
        $template = file_get_contents($this->formPath); //Baca seluruh isi file HTML form.html sebagai string

        $tokens = [ //Peta pasangan placeholder form dan nilai prefill yang aman dari XSS
            '{{FORM_TITLE}}'       => htmlspecialchars($title), //Isi judul dinamis form (Tambah / Ubah)
            '{{ACTION}}'           => htmlspecialchars($action), //Isi nilai input hidden action ('tambah' atau 'ubah')
            '{{ID}}'               => htmlspecialchars((string)($formData['id'] ?? '')), //Isi ID kandidat saat mode edit (kosong saat tambah baru)
            '{{NAMA}}'             => htmlspecialchars($formData['nama'] ?? ''), //Isi kolom nama lengkap dengan data lama jika ada
            '{{POSISI}}'           => htmlspecialchars($formData['posisi'] ?? ''), //Isi kolom posisi dilamar dengan data lama jika ada
            '{{DOMISILI}}'         => htmlspecialchars($formData['domisili'] ?? ''), //Isi kolom domisili dengan data lama jika ada
            '{{SKOR_TES}}'         => htmlspecialchars((string)($formData['skorTes'] ?? 0)), //Isi kolom skor tes dengan data lama atau default 0
            '{{PENGALAMAN_TAHUN}}' => htmlspecialchars((string)($formData['pengalamanTahun'] ?? 0)), //Isi kolom pengalaman kerja dengan data lama atau default 0
        ];

        return str_replace(array_keys($tokens), array_values($tokens), $template); //Ganti seluruh placeholder di template form dan kembalikan HTML siap tampil
    }
}
?>