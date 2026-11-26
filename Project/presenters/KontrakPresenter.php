<?php 
interface KontrakPresenter { //Interface kontrak yang wajib diimplementasikan oleh Presenter Kandidat
    public function tampilkanKandidat(): string; //Kontrak method untuk memproses daftar kandidat dan mengembalikan HTML tampilan tabel
    public function tampilkanFormKandidat(?int $id = null): string; //Kontrak method untuk menyiapkan tampilan form tambah (id=null) atau edit (id terisi)
    public function tambahKandidat(string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void; //Kontrak method untuk menerima input form baru dan meneruskannya ke Model
    public function ubahKandidat(int $id, string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void; //Kontrak method untuk meneruskan perubahan data kandidat berdasarkan ID ke Model
    public function hapusKandidat(int $id): void; //Kontrak method untuk meminta Model menghapus data kandidat berdasarkan ID
} 
?> 