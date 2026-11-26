<?php 

interface KontrakPresenterBgCheck { //interface kontrak yang wajib diimplementasikan oleh Presenter BackgroundCheck
    public function tampilkanBgCheck(): string; //Kontrak method untuk memproses daftar riwayat background check dan mengembalikan HTML tampilan tabel
    public function tampilkanFormBgCheck(?int $id = null): string; //Kontrak method untuk menyiapkan tampilan form tambah (id=null) atau edit (id terisi) beserta opsi dropdown kandidat
    public function tambahBgCheck(int $idKandidat, string $jenisVerifikasi, string $instansiKontak, string $tanggalPengecekan, string $hasilVerifikasi): void; //Kontrak method untuk menerima input form background check baru dan meneruskannya ke Model
    public function ubahBgCheck(int $id, int $idKandidat, string $jenisVerifikasi, string $instansiKontak, string $tanggalPengecekan, string $hasilVerifikasi): void; //Kontrak method untuk meneruskan perubahan data background check berdasarkan ID ke Model
    public function hapusBgCheck(int $id): void; //Kontrak method untuk meminta Model menghapus data background check berdasarkan ID
} 

?> 