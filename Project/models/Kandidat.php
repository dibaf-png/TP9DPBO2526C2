<?php
class Kandidat { //Class ini untuk data kandidat
    private ?int $id; //Properti private untuk menyimpan id kandidat (boleh null ketika tambah data)
    private string $nama; //Properti private untuk menyimpan nama kandidat
    private string $posisi; //Properti private untuk menyimpan posisi yang dilamar
    private string $domisili; //Properti private untuk menyimpan domisili atau tempat tinggal
    private int $skorTes; //Properti untuk menyimpan skor atau nilai tes
    private int $pengalamanTahun; //Properti private untuk menyimpan lama pengalaman kerja

    public function __construct(?int $id, string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun) { //Konstruktor untuk inisialisasi data objek
        $this->id = $id; //Mengisi atribut id dengan nilai dari parameter
        $this->nama = $nama; //Mengisi atribut nama dengan nilai dari parameter
        $this->posisi = $posisi; //Mengisi atribut posisi dilamar dengan nilai dari parameter
        $this->domisili = $domisili; //Mengisi atribut domisili dengan nilai dari parameter
        $this->skorTes = $skorTes; //Mengisi atribut skor tes dengan nilai dari parameter
        $this->pengalamanTahun = $pengalamanTahun; //Mengisi atribut pengalaman kerja dengan nilai dari parameter
    }

    public function getId(): ?int{ //Getter untuk mengambil ID
        return $this->id; //Mengembalikan nilai atribut id
    }

    public function getNama(): string { //Getter untuk mengambil nama
        return $this->nama; //Mengembalikan nilai atribut nama
    }
    public function getPosisi(): string { //Getter untuk mengambil posisi dilamar
        return $this->posisi; //Mengembalikan nilai atribut posisi dilmar
    }

    public function getDomisili(): string { //Getter untuk mengambil domisili
        return $this->domisili; //Mengembalikan nilai atribut domisili
    }

    public function getSkorTes(): int{ //Getter untuk mengambil skor tes
        return $this->skorTes; //Mengembalikan nilai atribut skor tes
    }

    public function getPengalamanTahun(): int { //Getter untuk mengambil lama pengalaman
        return $this->pengalamanTahun; //Mengembalikan nilai atribut lama pengalaman
    }

    public function setNama(string $nama): void { //Setter untuk mengubah nama
        $this->nama = $nama; //Mengubah nilai atribut nama
    }

    public function setPosisi(string $posisi): void { //Setter untuk mengubah posisi dilamar
        $this->posisi = $posisi; //Mengubah nilai atribut posisi dilamar
    }

    public function setDomisili(string $domisili): void{ //Setter untuk mengubah domisili
        $this->domisili = $domisili; //Mengubah nilai atribut domisili
    }

    public function setSkorTes(int $skorTes): void{ //Setter untuk mengubah skor tes
        $this->skorTes = $skorTes; //Mengubah nilai atribut skor tes
    }

    public function setPengalamanTahun(int $pengalamanTahun): void{ //Setter untuk mengubah lama pengalaman 
        $this->pengalamanTahun = $pengalamanTahun; // Mengubah nilai atribut lama pengalaman
    }
}
?>
