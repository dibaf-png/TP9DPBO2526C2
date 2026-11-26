<?php 
require_once __DIR__ . '/DB.php'; //Impor class induk DB sebagai penyedia koneksi dan eksekutor query PDO
require_once __DIR__ . '/KontrakModelBgCheck.php'; //Impor interface KontrakModelBgCheck sebagai kontrak method wajib
require_once __DIR__ . '/BackgroundCheck.php'; //Impor class entity BackgroundCheck untuk membungkus baris data

class TabelBackgroundCheck extends DB implements KontrakModelBgCheck { //Model pengelola query tabel background_check (mewarisi DB & mematuhi kontrak)

    public function __construct(string $host = "localhost", string $db_name = "db_mvp_", string $username = "root", string $password = "") { //Konstruktor dengan nilai konfigurasi database default
        parent::__construct($host, $db_name, $username, $password); //Panggil konstruktor class DB untuk membuka koneksi PDO saat instansiasi
    }

    private function mapRowToBgCheck(array $row): BackgroundCheck { //Konversi satu baris array asosiatif dari database menjadi objek BackgroundCheck
        return new BackgroundCheck( //Instansiasi objek entity BackgroundCheck dari kolom-kolom baris tabel
            (int)$row['id'], //Casting kolom id ke integer sebagai primary key verifikasi
            (int)$row['id_kandidat'], //Casting kolom id_kandidat ke integer sebagai foreign key kandidat
            $row['namaKandidat'] ?? '-', //Ambil alias namaKandidat hasil INNER JOIN (beri nilai '-' jika null)
            $row['posisiKandidat'] ?? '-', //Ambil alias posisiKandidat hasil INNER JOIN (beri nilai '-' jika null)
            $row['jenisVerifikasi'], //Ambil nilai enum kategori verifikasi (Riwayat Kerja, SKCK, dll)
            $row['instansiKontak'], //Ambil string nama instansi atau kontak narasumber verifikasi
            $row['tanggalPengecekan'], //Ambil tanggal dilakukannya pengecekan (format YYYY-MM-DD)
            $row['hasilVerifikasi'] //Ambil nilai enum status hasil verifikasi (Terverifikasi, Proses, Bermasalah)
        ); 
    } 

    public function getAllBgCheck(): array { //Ambil seluruh riwayat background check lengkap dengan nama & posisi kandidat
         //Menggabungkan tabel background_check (b) & kandidat (k), urutkan dari tanggal & ID terbaru
        $query = "SELECT b.*, k.nama AS namaKandidat, k.posisi AS posisiKandidat
                  FROM background_check b
                  INNER JOIN kandidat k ON b.id_kandidat = k.id
                  ORDER BY b.tanggalPengecekan DESC, b.id DESC"; //Gabungkan tabel background_check (b) & kandidat (k), urutkan dari tanggal & ID terbaru
        $this->executeQuery($query); //Jalankan query SELECT melalui method warisan class DB
        $rows = $this->getAllResult(); //Ambil seluruh baris hasil query dalam bentuk array multidimensi

        $list = []; //Inisialisasi array penampung daftar objek BackgroundCheck
        foreach ($rows as $row) { //Loop setiap baris array asosiatif hasil query
            $list[] = $this->mapRowToBgCheck($row); //Ubah baris array menjadi objek BackgroundCheck lalu tambahkan ke $list
        }
        return $list; //Kembalikan array berisi objek-objek BackgroundCheck ke Presenter
    } 

    public function getBgCheckById(int $id): ?BackgroundCheck { //Cari satu data background check spesifik berdasarkan primary key id
        //Query JOIN dengan filter WHERE b.id = :id dan batasi 1 baris hasil
        $query = "SELECT b.*, k.nama AS namaKandidat, k.posisi AS posisiKandidat
                  FROM background_check b
                  INNER JOIN kandidat k ON b.id_kandidat = k.id
                  WHERE b.id = :id LIMIT 1";
        $this->executeQuery($query, [':id' => $id]); //Eksekusi query dengan mengisi placeholder :id menggunakan nilai $id
        $rows = $this->getAllResult(); //Ambil hasil pencarian dari statement PDO

        if (empty($rows)) { //Periksa apakah array hasil kosong (ID tidak ditemukan di tabel)
            return null; //Kembalikan null jika data verifikasi tidak ditemukan
        } 
        return $this->mapRowToBgCheck($rows[0]); //Ubah baris pertama ($rows[0]) menjadi objek BackgroundCheck dan kembalikan
    } 

    public function getDaftarKandidatOpsi(): array { //Ambil daftar ringkas kandidat untuk mengisi pilihan <select> di form
        $query = "SELECT id, nama, posisi FROM kandidat ORDER BY nama ASC"; //Ambil id, nama, dan posisi dari tabel kandidat diurutkan A-Z berdasarkan nama
        $this->executeQuery($query); //Jalankan query SELECT daftar kandidat
        return $this->getAllResult(); //Kembalikan langsung dalam bentuk array asosiatif untuk dirender jadi opsi dropdown
    }

    public function addBgCheck(int $idKandidat, string $jenisVerifikasi, string $instansiKontak, string $tanggalPengecekan, string $hasilVerifikasi): void { //Method untuk menyimpan baris data background check baru ke database

        //Query INSERT dengan 5 placeholder parameter PDO
        $query = "INSERT INTO background_check (id_kandidat, jenisVerifikasi, instansiKontak, tanggalPengecekan, hasilVerifikasi)
                  VALUES (:id_kandidat, :jenisVerifikasi, :instansiKontak, :tanggalPengecekan, :hasilVerifikasi)"; 
        $this->executeQuery($query, [ //Jalankan prepared statement dengan memasangkan setiap nilai input form ke placeholder-nya
            ':id_kandidat'       => $idKandidat, //Isi placeholder :id_kandidat dengan ID kandidat yang dipilih pada dropdown
            ':jenisVerifikasi'   => $jenisVerifikasi, //Isi placeholder :jenisVerifikasi dengan kategori verifikasi dari form
            ':instansiKontak'    => $instansiKontak, //Isi placeholder :instansiKontak dengan teks instansi/kontak dari form
            ':tanggalPengecekan' => $tanggalPengecekan, //Isi placeholder :tanggalPengecekan dengan tanggal pengecekan dari form
            ':hasilVerifikasi'   => $hasilVerifikasi //Isi placeholder :hasilVerifikasi dengan status verifikasi dari form
        ]); 
    } 

    public function updateBgCheck(int $id, int $idKandidat, string $jenisVerifikasi, string $instansiKontak, string $tanggalPengecekan, string $hasilVerifikasi): void { //Method untuk memperbarui kolom data background check yang sudah ada berdasarkan ID

        //Query UPDATE seluruh kolom nilai pada baris yang memiliki id sesuai target
        $query = "UPDATE background_check
                  SET id_kandidat = :id_kandidat, jenisVerifikasi = :jenisVerifikasi, instansiKontak = :instansiKontak,
                      tanggalPengecekan = :tanggalPengecekan, hasilVerifikasi = :hasilVerifikasi
                  WHERE id = :id";
        $this->executeQuery($query, [ //Menjalankan prepared statement dengan memasangkan nilai perubahan dari form edit ke placeholder
            ':id_kandidat'       => $idKandidat, //Isi placeholder :id_kandidat dengan ID kandidat hasil pilihan form edit
            ':jenisVerifikasi'   => $jenisVerifikasi, //Isi placeholder :jenisVerifikasi dengan kategori verifikasi hasil edit
            ':instansiKontak'    => $instansiKontak, //Isi placeholder :instansiKontak dengan teks instansi/kontak hasil edit
            ':tanggalPengecekan' => $tanggalPengecekan, //Isi placeholder :tanggalPengecekan dengan tanggal pengecekan hasil edit
            ':hasilVerifikasi'   => $hasilVerifikasi, //Isi placeholder :hasilVerifikasi dengan status hasil verifikasi edit
            ':id'                => $id //Isi placeholder :id pada klausa WHERE untuk menentukan baris mana yang diubah
        ]); 
    } 

    public function deleteBgCheck(int $id): void { //Method untuk menghapus satu baris data background check berdasarkan primary key id
        $query = "DELETE FROM background_check WHERE id = :id"; //Query DELETE dengan filter klausa WHERE id = :id
        $this->executeQuery($query, [':id' => $id]); //Jalankan query penghapusan dengan mengisi placeholder :id menggunakan target $id
    } 
} 
?> 