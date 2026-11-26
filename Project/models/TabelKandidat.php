<?php 

require_once __DIR__ . '/DB.php'; //Impor class induk DB sebagai penyedia koneksi dan eksekutor query PDO
require_once __DIR__ . '/KontrakModel.php'; //Impor interface KontrakModel sebagai kontrak method wajib
require_once __DIR__ . '/Kandidat.php'; //Impor class entity Kandidat untuk membungkus baris data

class TabelKandidat extends DB implements KontrakModel{ //Model pengelola query tabel kandidat (mewarisi DB & mematuhi kontrak)

    public function __construct(string $host = "localhost", string $db_name = "db_mvp_", string $username = "root", string $password = "") { //Konstruktor dengan nilai konfigurasi database default
        parent::__construct($host, $db_name, $username, $password); //Panggil konstruktor class DB untuk membuka koneksi PDO saat instansiasi
    } 

    private function mapRowToKandidat(array $row): Kandidat{ //Konversi satu baris array asosiatif dari database menjadi objek Kandidat
        return new Kandidat( //Instansiasi objek entity Kandidat dari kolom-kolom baris tabel
            (int)$row['id'], //Casting kolom id ke integer sebagai primary key kandidat
            $row['nama'], //Ambil string nama lengkap kandidat
            $row['posisi'], //Ambil string posisi jabatan yang dilamar
            $row['domisili'], //Ambil string kota domisili kandidat
            (int)$row['skorTes'], //Casting kolom skorTes ke integer sebagai nilai hasil tes
            (int)$row['pengalamanTahun'] //Casting kolom pengalamanTahun ke integer sebagai lama pengalaman kerja
        ); 
    } 

    public function getAllKandidat(): array { //Ambil seluruh data kandidat diurutkan berdasarkan skor tes tertinggi
        $query = "SELECT * FROM kandidat ORDER BY skorTes DESC, id ASC"; //Query SELECT seluruh kolom kandidat, urut skorTes terbesar lalu ID terkecil
        $this->executeQuery($query); //Jalankan query SELECT melalui method warisan class DB
        $row = $this -> getAllResult(); //Ambil seluruh baris hasil query dalam bentuk array multidimensi

        $list = []; //Inisialisasi array penampung daftar objek Kandidat
        foreach ($row as $row) { //Loop setiap baris array asosiatif hasil query
            $list[] = $this -> mapRowToKandidat($row); //Ubah baris array menjadi objek Kandidat lalu tambahkan ke $list
        } 
        return $list; //Kembalikan array berisi objek-objek Kandidat ke Presenter
    } 

    public function getKandidatById(int $id): ?Kandidat{ //Cari satu data kandidat spesifik berdasarkan primary key id
        $query = "SELECT * FROM kandidat WHERE id = :id LIMIT 1"; //Query SELECT dengan filter WHERE id = :id dan batasi 1 baris hasil
        $this -> executeQuery($query, [':id' => $id]); //Eksekusi query dengan mengisi placeholder :id menggunakan nilai $id
        $row = $this -> getAllResult(); //Ambil hasil pencarian dari statement PDO

        if(empty($row)){ //Periksa apakah array hasil kosong (ID tidak ditemukan di tabel)
            return null; //Kembalikan null jika data kandidat tidak ditemukan
        } 
        return $this -> mapRowToKandidat($row[0]); //Ubah baris pertama ($row[0]) menjadi objek Kandidat dan kembalikan
    } 

    public function addKandidat(string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void { //Simpan baris data kandidat baru ke database

        //Query INSERT dengan 5 placeholder parameter PDO
        $query = "INSERT INTO kandidat(nama, posisi, domisili, skorTes, pengalamanTahun) VALUES (:nama, :posisi, :domisili, :skorTes, :pengalamanTahun)";
        $this->executeQuery($query,[ //Jalankan prepared statement dengan memasangkan setiap nilai input form ke placeholder-nya
            ':nama'            => $nama, //Isi placeholder :nama dengan nama lengkap kandidat dari form
            ':posisi'          => $posisi, //Isi placeholder :posisi dengan posisi jabatan dari form
            ':domisili'        => $domisili, //Isi placeholder :domisili dengan kota tempat tinggal dari form
            ':skorTes'         => $skorTes, //Isi placeholder :skorTes dengan angka nilai tes dari form
            ':pengalamanTahun' => $pengalamanTahun //Isi placeholder :pengalamanTahun dengan angka lama pengalaman dari form
        ]); 
    } 

    public function updateKandidat(int $id, string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void { //Perbarui kolom data kandidat yang sudah ada berdasarkan ID

        //Query UPDATE seluruh kolom nilai pada baris yang memiliki id sesuai target
        $query = "UPDATE kandidat SET nama = :nama, posisi = :posisi, domisili = :domisili, skorTes = :skorTes, pengalamanTahun = :pengalamanTahun WHERE id = :id"; 
        $this->executeQuery($query, [ //Jalankan prepared statement dengan memasangkan nilai perubahan dari form edit ke placeholder
            ':nama'            => $nama, //Isi placeholder :nama dengan nama kandidat hasil form edit
            ':posisi'          => $posisi, //Isi placeholder :posisi dengan posisi jabatan hasil form edit
            ':domisili'        => $domisili, //Isi placeholder :domisili dengan kota domisili hasil form edit
            ':skorTes'         => $skorTes, //Isi placeholder :skorTes dengan nilai skor tes hasil form edit
            ':pengalamanTahun' => $pengalamanTahun, //Isi placeholder :pengalamanTahun dengan lama pengalaman hasil form edit
            ':id' => $id //Isi placeholder :id pada klausa WHERE untuk menentukan baris mana yang diubah
        ]); 
    }

    public function deleteKandidat(int $id): void { //Method untuk menghapus satu baris data kandidat berdasarkan primary key id (otomatis menghapus background check terkait via CASCADE)
        $query = "DELETE FROM kandidat WHERE id = :id"; //Query DELETE dengan filter klausa WHERE id = :id
        $this->executeQuery($query, [ //Jalankan query penghapusan dengan mengisi placeholder :id menggunakan target $id
            ':id' => $id //Isi placeholder :id dengan ID kandidat yang akan dihapus
        ]); 
    } 

} 
?>