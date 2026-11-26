<?php

 //Kontrak View (Strict Passive View)
 //View tidak mengenal entitas domain, tidak melakukan loop, dan tidak menghitung agregat.

interface KontrakView { //Interface kontrak yang wajib diimplementasikan oleh semua class View
    public function renderDaftar(string $tableRowsHtml, int $totalData): string; //Kontrak method untuk merender halaman utama tabel data beserta total jumlah baris
    public function renderForm(string $title, string $action, array $formData = []): string; //Kontrak method untuk merender halaman form tambah/ubah dengan judul, aksi, dan data prefill
}
?>