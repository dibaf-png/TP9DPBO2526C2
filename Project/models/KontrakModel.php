<?php

interface KontrakModel { //Interface kontrak yang wajib diimplementasikan oleh Model Kandidat
    public function getAllKandidat(): array; //Kontrak method untuk mengambil seluruh data kandidat dalam bentuk array
    public function getKandidatById(int $id): ?Kandidat; //Kontrak method untuk mengambil satu data kandidat berdasarkan ID (atau null jika tidak ada)

    public function addKandidat(string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void; //Kontrak method untuk menambah data kandidat baru ke database
    public function updateKandidat(int $id, string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void; //Kontrak method untuk memperbarui data kandidat berdasarkan ID
    public function deleteKandidat(int $id): void; //Kontrak method untuk menghapus data kandidat berdasarkan ID

}
?> 