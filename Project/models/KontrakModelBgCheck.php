<?php
interface KontrakModelBgCheck { //Interface kontrak yang wajib diimplementasikan oleh Model BackgroundCheck
    public function getAllBgCheck(): array; //Kontrak method untuk mengambil seluruh data background check dalam bentuk array
    public function getBgCheckById(int $id): ?BackgroundCheck; //Kontrak method untuk mengambil satu data background check berdasarkan ID (atau null jika tidak ada)
    public function getDaftarKandidatOpsi(): array; //Kontrak method untuk mengambil daftar opsi kandidat (untuk dropdown di form)

    public function addBgCheck(int $idKandidat, string $jenisVerifikasi, string $instansiKontak, string $tanggalPengecekan, string $hasilVerifikasi): void; //Kontrak method untuk menambah data background check baru ke database
    public function updateBgCheck(int $id, int $idKandidat, string $jenisVerifikasi, string $instansiKontak, string $tanggalPengecekan, string $hasilVerifikasi): void; //Kontrak method untuk memperbarui data background check berdasarkan ID
    public function deleteBgCheck(int $id): void; //Kontrak method untuk menghapus data background check berdasarkan ID
}
?>