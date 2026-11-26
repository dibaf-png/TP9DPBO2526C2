<?php

class BackgroundCheck { //Class untuk data background check
    private ?int $id; //Properti private untuk menyimpan ID unik verifikasi background (ini boleh null ketika tambah data) 
    private int $idKandidat; //Properti private untuk menyimpan ID kandidat
    private string $namaKandidat; //Properti private untuk menyiman nama kandidat
    private string $posisiKandidat; //Properti private untuk menyimpan posisi dilamar kandidat
    private string $jenisVerifikasi; //Properti private yang menyimpan jenis atau kategori verifikasi (Riwayak Kerja, SKCK, Ijazah Pendidikan, dan Referensi Atasan)
    private string $instansiKontak; //Properti private yang menyimpan nama instansi atau kontak narasumber
    private string $tanggalPengecekan; //Properti private untuk menyimpan tanggal pengecekan 
    private string $hasilVerifikasi; //Properti private untuk menyimpan hasil verifikasi (Terverifikasi, Bermasalah, dan Dalam Proses)

    public function __construct(?int $id, int $idKandidat, string $namaKandidat, string $posisiKandidat, string $jenisVerifikasi, string $instansiKontak, string $tanggalPengecekan, string $hasilVerifikasi) { //Konstruktor digunakan untuk inisialisasi data objek
        $this->id = $id; //Mengisi atribut id verifikasi dengan nilai dari parameter
        $this->idKandidat = $idKandidat; //Mengisi atribut id kandidat dengan nilai dari parameter
        $this->namaKandidat = $namaKandidat; //Mengisi atribut nama kandidat dengan nilai dari parameter
        $this->posisiKandidat = $posisiKandidat; //Mengisi atribut posisi dilamar dengan nilai dari parameter
        $this->jenisVerifikasi = $jenisVerifikasi; //Mengisi atribut jenis verifikasi dengan nilai dari parameter
        $this->instansiKontak = $instansiKontak; //Mengisi atribut nama instansi dengan nilai dari parameter
        $this->tanggalPengecekan = $tanggalPengecekan; //Mengisi atribut tanggal pengecekan dengan nilai dari parameter
        $this->hasilVerifikasi = $hasilVerifikasi; //Mengisi atribut hasil verifikasi dengan nilai dari parameter
    }

    public function getId(): ?int { //Getter untuk mengambil ID verifikasi
        return $this->id; //Mengembalikan nilai atribut id verifikasi
    }

    public function getIdKandidat(): int { //Getter untuk mengambil ID kandidat
        return $this->idKandidat; //Mengembalikan nilai atribut id kandidat
    }

    public function getNamaKandidat(): string { //Getter untuk mengambil nama kandidat
        return $this->namaKandidat; //Mengembalikan nilai atribut nama kandidat
    }

    public function getPosisiKandidat(): string { //Getter untuk mengambil posisi dilamar
        return $this->posisiKandidat; //Mengembalikan nilai atribut posisi dilamar kandidat
    }

    public function getJenisVerifikasi(): string { //Getter untuk mengambil jenis atau kategori verifikasi
        return $this->jenisVerifikasi; //Mengembalikan nilai atribut jenis verifikasi
    }

    public function getInstansiKontak(): string { //Getter untuk mengambil nama instansi
        return $this->instansiKontak; //Mengembalikan nilai atribut nama instansi
    }

    public function getTanggalPengecekan(): string { //Getter untuk mengambil tanggal pengecekan
        return $this->tanggalPengecekan; //Mengembalikan nilai atribut tanggal pengecekan
    }

    public function getHasilVerifikasi(): string { //Getter untuk mengambil hasil verifikasi
        return $this->hasilVerifikasi; //Mengembalikan nilai atribut hasil verifikasi
    }
}
?>